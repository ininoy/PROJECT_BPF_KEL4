<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class ShopController extends Controller
{
    public function __construct()
    {
        $this->configureMidtrans();
    }

    private function configureMidtrans(): void
    {
        Config::$serverKey = config('midtrans.server_key', env('MIDTRANS_SERVER_KEY'));
        Config::$isProduction = (bool) config('midtrans.is_production', env('MIDTRANS_IS_PRODUCTION', false));
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function showProduct($id)
    {
        $produk = Product::findOrFail($id);

        return view('pelanggan.detail-produk', [
            'produk' => $produk,
        ]);
    }

    public function addToCart(Request $request, $id)
    {
        $produk = Product::findOrFail($id);
        $qty = max(1, (int) $request->input('qty', 1));

        $cart = session()->get('cart', []);
        if (isset($cart[$produk->id])) {
            $cart[$produk->id]['qty'] += $qty;
        } else {
            $cart[$produk->id] = [
                'id' => $produk->id,
                'nama_baju' => $produk->nama_baju,
                'harga' => $produk->harga,
                'gambar' => $produk->gambar,
                'qty' => $qty,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function buyNow(Request $request, $id)
    {
        $request->merge(['product_id' => $id]);
        return $this->storeBuyNow($request);
    }

    public function storeBuyNow(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'nullable|integer|min:1',
            'ukuran' => 'nullable|string|max:50',
            'alamat_pengiriman' => 'nullable|string|max:500',
            'metode_pembayaran' => 'nullable|string|max:100',
        ]);

        $user = Auth::user();
        $produk = Product::findOrFail($validated['product_id']);
        $qty = (int) ($validated['qty'] ?? 1);
        $hargaSatuan = (int) $produk->harga;
        $totalHarga = $hargaSatuan * $qty;
        $metodePembayaran = $validated['metode_pembayaran'] ?? 'Transfer';
        $alamatPengiriman = $validated['alamat_pengiriman'] ?? ($user->alamat ?? '');

        $order = DB::transaction(function () use ($user, $produk, $qty, $hargaSatuan, $totalHarga, $metodePembayaran, $alamatPengiriman, $validated) {
            $kodePesanan = 'AZH-' . strtoupper(Str::random(8));

            $order = Order::create([
                'user_id' => $user->id,
                'kode_pesanan' => $kodePesanan,
                'total_harga' => $totalHarga,
                'status_pembayaran' => 'Belum Dibayar',
                'metode_pembayaran' => $metodePembayaran,
                'alamat_pengiriman' => $alamatPengiriman,
            ]);

            if (method_exists($order, 'items')) {
                $order->items()->create([
                    'product_id' => $produk->id,
                    'qty' => $qty,
                    'harga' => $hargaSatuan,
                    'ukuran' => $validated['ukuran'] ?? null,
                ]);
            }

            return $order;
        });

        return redirect()->route('pesanan.bayar', $order->id);
    }

    public function showPayment(Order $order)
    {
        $user = Auth::user();

        if ($user->role !== 'admin' && (int) $order->user_id !== (int) $user->id) {
            abort(403);
        }

        $orderItems = collect();
        if (method_exists($order, 'items')) {
            $order->load('items.product');
            $orderItems = $order->items;
        }

        $isPaid = in_array(strtolower((string) $order->status_pembayaran), [
            'sudah dibayar',
            'paid',
            'settlement',
            'lunas',
        ]);

        $snapToken = $order->snap_token ?? null;

        if (!$isPaid && empty($snapToken) && !empty(Config::$serverKey)) {
            $orderIdMidtrans = ($order->kode_pesanan ?? 'ORDER-' . $order->id) . '-' . time();

            $params = [
                'transaction_details' => [
                    'order_id' => $orderIdMidtrans,
                    'gross_amount' => (int) $order->total_harga,
                ],
                'customer_details' => [
                    'first_name' => $user->name ?? 'Pelanggan Azahra',
                    'email' => $user->email ?? 'pelanggan@azahra.local',
                    'billing_address' => [
                        'address' => $order->alamat_pengiriman ?? ($user->alamat ?? ''),
                    ],
                ],
            ];

            try {
                $snapToken = Snap::getSnapToken($params);

                if (array_key_exists('snap_token', $order->getAttributes())) {
                    $order->update(['snap_token' => $snapToken]);
                }
            } catch (\Throwable $e) {
                $snapToken = null;
            }
        }

        return view('pelanggan.bayar-pesanan', [
            'order' => $order,
            'orderItems' => $orderItems,
            'snapToken' => $snapToken,
        ]);
    }

    public function markAsPaid(Request $request, Order $order)
    {
        $user = Auth::user();

        if ($user->role !== 'admin' && (int) $order->user_id !== (int) $user->id) {
            abort(403);
        }

        $order->update([
            'status_pembayaran' => 'Sudah Dibayar',
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'status_pembayaran' => 'Sudah Dibayar',
            ]);
        }

        return back()->with('success', 'Pesanan berhasil ditandai Sudah Dibayar.');
    }

    public function midtransCallback(Request $request)
    {
        $transactionStatus = $request->input('transaction_status');
        $fraudStatus = $request->input('fraud_status');
        $rawOrderId = (string) $request->input('order_id', '');

        $isSuccess = false;
        if ($transactionStatus === 'settlement') {
            $isSuccess = true;
        } elseif ($transactionStatus === 'capture' && $fraudStatus !== 'challenge') {
            $isSuccess = true;
        }

        if ($isSuccess && $rawOrderId !== '') {
            $kodePrefix = explode('-', $rawOrderId);
            $kodePesanan = count($kodePrefix) >= 2
                ? $kodePrefix[0] . '-' . $kodePrefix[1]
                : $rawOrderId;

            $order = Order::where('kode_pesanan', $kodePesanan)->first();
            if ($order) {
                $order->update(['status_pembayaran' => 'Sudah Dibayar']);
            }
        }

        return response()->json(['message' => 'OK']);
    }
}