<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Wishlist;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $hotItems = Product::where('is_hot', true)->latest()->take(8)->get();

        $query = Product::query();

        if ($kategori !== '') {
            $query->where('kategori', $kategori);
        }

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('nama_baju', 'like', '%' . $search . '%')
                         ->orWhere('kategori', 'like', '%' . $search . '%');
            });
        }

        $allProducts = $query->latest()->paginate(20)->withQueryString();

        return view('pelanggan.index', compact('hotItems', 'allProducts', 'search', 'kategori'));
    }

    // --- WISHLIST ---
    public function wishlist()
    {
        $wishlists = Wishlist::with('product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pelanggan.wishlist', compact('wishlists'));
    }

    public function toggleWishlist($id)
    {
        $userId = Auth::id();
        $existing = Wishlist::where('user_id', $userId)->where('product_id', $id)->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Produk dihapus dari Wishlist.');
        }

        Wishlist::create([
            'user_id'    => $userId,
            'product_id' => $id,
        ]);

        return back()->with('success', 'Produk ditambahkan ke Wishlist!');
    }

    // --- KERANJANG BELANJA ---
    public function cart()
    {
        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        return view('pelanggan.cart', compact('carts'));
    }

    public function addToCart($id)
    {
        $product = Product::findOrFail($id);

        if ($product->stok <= 0) {
            return back()->with('error', 'Stok baju habis!');
        }

        $kolomQty = Schema::hasColumn('carts', 'qty') ? 'qty' : 'jumlah';

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->first();

        if ($cart) {
            $qtySekarang = (int) ($cart->$kolomQty ?? 1);
            if ($qtySekarang + 1 > $product->stok) {
                return back()->with('error', 'Jumlah di keranjang sudah mencapai batas stok!');
            }
            $cart->increment($kolomQty);
        } else {
            Cart::create([
                'user_id'    => Auth::id(),
                'product_id' => $id,
                $kolomQty    => 1,
            ]);
        }

        return back()->with('success', 'Berhasil ditambahkan ke keranjang!');
    }

    public function removeFromCart($id)
    {
        Cart::where('user_id', Auth::id())->where('id', $id)->delete();
        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    // --- CHECKOUT ---
    public function checkout(Request $request)
    {
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();

        if ($carts->isEmpty()) {
            return back()->with('error', 'Keranjang belanja masih kosong.');
        }

        $totalHarga = 0;
        foreach ($carts as $item) {
            $qty = (int) ($item->qty ?? $item->jumlah ?? 1);
            $totalHarga += $item->product->harga * $qty;
        }

        Order::create([
            'user_id'           => Auth::id(),
            'total_harga'       => $totalHarga,
            'metode_pembayaran' => $request->metode_pembayaran ?? 'COD',
            'status_pembayaran' => 'Belum Dibayar',
            'alamat_pengiriman' => $request->alamat_pengiriman ?? Auth::user()->alamat ?? 'Alamat Pelanggan',
        ]);

        foreach ($carts as $item) {
            $qty = (int) ($item->qty ?? $item->jumlah ?? 1);
            $item->product->decrement('stok', $qty);
        }

        Cart::where('user_id', Auth::id())->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Pesanan berhasil dibuat! Silakan tunggu konfirmasi admin.');
    }
}