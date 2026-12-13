<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class ShopController extends Controller
{
    public function showProduct($id)
    {
        $product = Product::findOrFail($id);

        return view('pelanggan.produk-detail', compact('product'));
    }

    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'qty' => 'required|integer|min:1|max:' . $product->stok,
        ]);

        if ($product->stok < $request->qty) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        $cart = session()->get('cart', []);
        $cart[$id] = [
            'product_id' => $product->id,
            'nama_baju'  => $product->nama_baju,
            'harga'      => $product->harga,
            'gambar'     => $product->gambar,
            'qty'        => ($cart[$id]['qty'] ?? 0) + $request->qty,
        ];
        session()->put('cart', $cart);

        $product->decrement('stok', $request->qty);

        return redirect()->route('produk.detail', $id)
            ->with('success', $request->qty . ' pcs berhasil dimasukkan ke keranjang.');
    }

    public function buyNow(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'qty' => 'required|integer|min:1|max:' . $product->stok,
        ]);

        if ($product->stok < $request->qty) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
        }

        return view('pelanggan.checkout-langsung', [
            'product' => $product,
            'qty'     => $request->qty,
            'total'   => $product->harga * $request->qty,
        ]);
    }

    public function storeBuyNow(Request $request)
    {
        $validated = $request->validate([
            'product_id'        => 'required|exists:products,id',
            'qty'               => 'required|integer|min:1',
            'alamat_pengiriman' => 'required|string|max:1000',
            'metode_pembayaran' => 'required|in:Transfer,COD',
        ]);

        $order = null;

        DB::transaction(function () use ($validated, &$order) {
            $product = Product::lockForUpdate()->findOrFail($validated['product_id']);

            if ($product->stok < $validated['qty']) {
                abort(422, 'Stok produk tidak mencukupi.');
            }

            $product->decrement('stok', $validated['qty']);
            $totalHarga = $product->harga * $validated['qty'];

            $order = Order::create([
                'user_id'           => Auth::id(),
                'total_harga'       => $totalHarga,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status_pembayaran' => 'Belum Dibayar',
                'alamat_pengiriman' => $validated['alamat_pengiriman'],
            ]);
        });

        if ($validated['metode_pembayaran'] === 'COD') {
            return redirect()->route('pelanggan.index')
                ->with('success', 'Pesanan COD Anda sudah diproses.');
        }

        Config::$serverKey = (string) env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $midtransOrderId = 'ORDER-' . $order->id . '-' . time();

        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        $params = [
            'transaction_details' => [
                'order_id'     => $midtransOrderId,
                'gross_amount' => (int) $order->total_harga,
            ],
            'customer_details' => [
                'first_name' => $user?->name ?? $user?->nama ?? 'Pelanggan',
                'email'      => $user?->email ?? 'pelanggan@example.com',
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        return view('pelanggan.bayar-pesanan', compact('order', 'snapToken', 'midtransOrderId'));
    }
}