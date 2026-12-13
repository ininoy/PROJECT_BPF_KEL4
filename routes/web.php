<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\PesananController;

// Halaman Utama & Katalog Pelanggan
Route::get('/', [PelangganController::class, 'index'])->name('pelanggan.index');

// Autentikasi (Login, Register, Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Webhook Midtrans (tanpa middleware auth agar bisa diakses server Midtrans)
Route::post('/midtrans/callback', [ShopController::class, 'midtransCallback'])
    ->name('midtrans.callback');

// Fitur Pelanggan (Wajib Login)
Route::middleware('auth')->group(function () {
    // Detail Produk & Aksi dari Halaman Detail
    Route::get('/produk/{id}', [ShopController::class, 'showProduct'])->name('produk.detail');
    Route::post('/keranjang/tambah/{id}', [ShopController::class, 'addToCart'])->name('shop.cart.add');
    Route::post('/checkout/langsung/{id}', [ShopController::class, 'buyNow'])->name('checkout.direct');
    Route::post('/proses-beli-sekarang', [ShopController::class, 'storeBuyNow'])->name('checkout.store');
    Route::get('/pesanan/{order}/bayar', [ShopController::class, 'showPayment'])->name('pesanan.bayar');
    Route::post('/pesanan/{order}/tandai-lunas', [ShopController::class, 'markAsPaid'])->name('pesanan.tandai-lunas');

    // Wishlist
    Route::get('/wishlist', [PelangganController::class, 'wishlist'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{id}', [PelangganController::class, 'toggleWishlist'])->name('wishlist.toggle');

    // Keranjang & Checkout
    Route::get('/cart', [PelangganController::class, 'cart'])->name('cart.index');
    Route::post('/cart/add/{id}', [PelangganController::class, 'addToCart'])->name('cart.add');
    Route::delete('/cart/remove/{id}', [PelangganController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/checkout', [PelangganController::class, 'checkout'])->name('pelanggan.checkout');
});

// Fitur Admin (Wajib Login & Role Admin)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Kelola Pelanggan
    Route::get('/pelanggan', [AdminController::class, 'pelanggan'])->name('pelanggan.index');
    Route::delete('/pelanggan/{id}', [AdminController::class, 'hapusPelanggan'])->name('pelanggan.destroy');

    // Kelola Produk Busana
    Route::get('/produk', [AdminController::class, 'produk'])->name('produk.index');
    Route::get('/produk/create', [AdminController::class, 'createProduk'])->name('produk.create');
    Route::post('/produk', [AdminController::class, 'storeProduk'])->name('produk.store');
    Route::get('/produk/{id}/edit', [AdminController::class, 'editProduk'])->name('produk.edit');
    Route::put('/produk/{id}', [AdminController::class, 'updateProduk'])->name('produk.update');
    Route::delete('/produk/{id}', [AdminController::class, 'destroyProduk'])->name('produk.destroy');

    // Konfirmasi Pembayaran Pesanan (Tandai Sudah Bayar)
    Route::patch('/order/{id}/lunas', [AdminController::class, 'konfirmasiOrder'])->name('order.lunas');
});