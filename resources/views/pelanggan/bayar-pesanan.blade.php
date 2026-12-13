@extends('layouts.pelanggan.app')
@section('title', 'Pembayaran Pesanan - AZAHRA.')

@section('content')
    <section class="pay-page max-w-5xl mx-auto px-4 sm:px-6 md:px-10 py-10">
        @php
            $statusBayar = $order->status_pembayaran ?? 'Menunggu Pembayaran';
            $isPaid = in_array(strtolower($statusBayar), ['sudah dibayar', 'paid', 'settlement', 'lunas']);
        @endphp

        {{-- Navigasi Kembali & Header Halaman --}}
        <div class="mb-6">
            <a href="{{ route('pelanggan.index') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-indigo-600 transition mb-2">
                <i class="bi bi-arrow-left text-indigo-600"></i>
                <span>Kembali ke Koleksi Busana</span>
            </a>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <span class="text-[11px] font-bold tracking-widest uppercase text-indigo-600">
                        CHECKOUT & PEMBAYARAN
                    </span>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-0.5">
                        Selesaikan Pembayaran
                    </h1>
                </div>

                <span
                    class="inline-flex items-center gap-1.5 self-start sm:self-auto px-3.5 py-1.5 rounded-full text-xs font-semibold {{ $isPaid ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                    <i class="bi {{ $isPaid ? 'bi-check-circle-fill text-emerald-600' : 'bi-clock-history text-amber-600' }}"></i>
                    <span>{{ $statusBayar }}</span>
                </span>
            </div>
        </div>

        {{-- Alert Session --}}
        @if (session('success'))
            <div
                class="pay-card mb-6 p-4 rounded-xl bg-emerald-50 text-emerald-700 text-xs sm:text-sm font-medium flex items-center gap-2.5">
                <i class="bi bi-check-circle-fill text-emerald-600 text-base shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div
                class="pay-card mb-6 p-4 rounded-xl bg-red-50 text-red-700 text-xs sm:text-sm font-medium flex items-center gap-2.5">
                <i class="bi bi-exclamation-circle-fill text-red-600 text-base shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Kolom Kiri (2/3): Card Informasi Pengiriman & Card Rincian Produk --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- Card Luar 1: Informasi Pengiriman --}}
                <div class="pay-card bg-white rounded-2xl p-5 sm:p-6 shadow-sm">
                    <div class="flex items-center justify-between pb-4 mb-4">
                        <h2 class="text-base font-bold text-gray-900 flex items-center gap-2">
                            <i class="bi bi-geo-alt text-indigo-600"></i>
                            <span>Informasi Pengiriman</span>
                        </h2>
                        <span class="text-xs font-semibold text-gray-400">
                            Order #{{ $order->kode_pesanan ?? $order->id }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="p-3.5 rounded-xl bg-gray-50">
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-400">
                                Nama Penerima
                            </p>
                            <p class="font-bold text-gray-900 mt-1">
                                {{ Auth::user()->name ?? 'Pelanggan Azahra' }}
                            </p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                {{ Auth::user()->email ?? '-' }}
                            </p>
                        </div>

                        <div class="p-3.5 rounded-xl bg-gray-50">
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-400">
                                Metode Pembayaran
                            </p>
                            <p class="font-bold text-gray-900 mt-1">
                                {{ $order->metode_pembayaran ?? 'Midtrans Payment Gateway' }}
                            </p>
                            <p class="text-xs text-indigo-600 mt-0.5">
                                QRIS, Virtual Account, E-Wallet, Kartu
                            </p>
                        </div>

                        <div class="sm:col-span-2 p-3.5 rounded-xl bg-gray-50">
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-gray-400">
                                Alamat Pengiriman
                            </p>
                            <p class="text-xs sm:text-sm text-gray-800 font-medium mt-1 leading-relaxed">
                                {{ $order->alamat_pengiriman ?? (Auth::user()->alamat ?? 'Alamat pengiriman belum diatur') }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Card Luar 2: Rincian Produk Pesanan --}}
                <div class="pay-card bg-white rounded-2xl p-5 sm:p-6 shadow-sm">
                    <div class="pb-4 mb-4">
                        <h2 class="text-base font-bold text-gray-900 flex items-center gap-2">
                            <i class="bi bi-bag-check text-indigo-600"></i>
                            <span>Rincian Produk Pesanan</span>
                        </h2>
                    </div>

                    <div>
                        @php
                            $daftarItem = $orderItems ?? ($order->items ?? ($order->orderItems ?? collect()));
                        @endphp

                        @forelse ($daftarItem as $detail)
                            @php
                                $produk = $detail->product ?? $detail;
                                $qty = (int) ($detail->qty ?? ($detail->jumlah ?? 1));
                                $hargaSatuan = (int) ($detail->harga ?? ($produk->harga ?? 0));
                                $rawImg = trim((string) ($produk->gambar ?? ''));
                                $cleanPath = preg_replace('#^(public/|storage/)#', '', ltrim($rawImg, '/'));
                                $imgSrc = $rawImg !== ''
                                    ? (str_starts_with($rawImg, 'http')
                                        ? $rawImg
                                        : asset('storage/' . $cleanPath))
                                    : 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=300&q=80';
                            @endphp

                            <div class="py-3.5 first:pt-0 last:pb-0 flex items-center gap-4">
                                <div class="w-16 h-20 rounded-xl bg-gray-100 overflow-hidden shrink-0">
                                    <img src="{{ $imgSrc }}" alt="{{ $produk->nama_baju ?? 'Busana Azahra' }}"
                                        class="w-full h-full object-cover">
                                </div>

                                <div class="flex-1 min-w-0">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-600">
                                        {{ $produk->kategori ?? 'Koleksi Azahra' }}
                                    </span>
                                    <h3 class="text-sm font-bold text-gray-900 truncate">
                                        {{ $produk->nama_baju ?? 'Busana Azahra' }}
                                    </h3>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ $qty }} x Rp {{ number_format($hargaSatuan, 0, ',', '.') }}
                                        @if (!empty($detail->ukuran))
                                            <span class="mx-1">•</span>
                                            Ukuran: <strong class="text-gray-700">{{ $detail->ukuran }}</strong>
                                        @endif
                                    </p>
                                </div>

                                <div class="text-right shrink-0">
                                    <p class="text-sm font-bold text-gray-900">
                                        Rp {{ number_format($hargaSatuan * $qty, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <div class="py-2 flex items-center justify-between text-sm">
                                <span class="text-gray-600">Total Tagihan Pesanan #{{ $order->id }}</span>
                                <span class="font-bold text-gray-900">
                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan (1/3): Card Ringkasan Tagihan --}}
            <div class="lg:col-span-1">
                <div class="pay-card bg-white rounded-2xl p-5 sm:p-6 shadow-sm sticky top-24">
                    <h2 class="text-base font-bold text-gray-900 pb-4 mb-4">
                        Ringkasan Tagihan
                    </h2>

                    <div class="space-y-3 text-xs sm:text-sm">
                        <div class="flex items-center justify-between text-gray-600">
                            <span>Subtotal Produk</span>
                            <span class="font-semibold text-gray-900">
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between text-gray-600">
                            <span>Biaya Layanan</span>
                            <span class="font-semibold text-emerald-600">Gratis</span>
                        </div>

                        <div class="pt-3 flex items-center justify-between">
                            <span class="font-bold text-gray-900">Total Bayar</span>
                            <span class="text-lg font-extrabold text-indigo-600">
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-6 space-y-2.5">
                        @if (!empty($snapToken) && !$isPaid)
                            <button type="button" id="pay-button"
                                class="w-full py-3 px-4 rounded-xl bg-zinc-900 hover:bg-indigo-600 text-white text-xs sm:text-sm font-bold tracking-wide transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                                <i class="bi bi-shield-lock text-white"></i>
                                <span>Bayar Sekarang</span>
                            </button>
                        @else
                            <a href="{{ route('pelanggan.index') }}"
                                class="w-full py-3 px-4 rounded-xl bg-zinc-900 hover:bg-indigo-600 text-white text-xs sm:text-sm font-bold tracking-wide transition shadow-sm flex items-center justify-center gap-2">
                                <i class="bi bi-check2-circle text-white"></i>
                                <span>Kembali ke Beranda</span>
                            </a>
                        @endif

                        <a href="{{ route('pelanggan.index') }}"
                            class="w-full py-2.5 px-4 rounded-xl bg-white hover:bg-indigo-50 text-gray-700 hover:text-indigo-600 text-xs font-semibold transition flex items-center justify-center gap-1.5">
                            <i class="bi bi-bag text-indigo-600"></i>
                            <span>Lanjut Belanja</span>
                        </a>
                    </div>

                    <div class="mt-5 pt-4 flex items-center gap-2 text-[11px] text-gray-400">
                        <i class="bi bi-lock-fill text-indigo-600 shrink-0"></i>
                        <span>Pembayaran aman & terenkripsi melalui Midtrans.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if (!empty($snapToken) && !$isPaid)
        <script src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key', env('MIDTRANS_CLIENT_KEY')) }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const payButton = document.getElementById('pay-button');
                if (!payButton || typeof window.snap === 'undefined') return;

                payButton.addEventListener('click', function() {
                    window.snap.pay(@json($snapToken), {
                        onSuccess: function(result) {
                            window.location.href = "{{ route('pelanggan.index') }}?status=success";
                        },
                        onPending: function(result) {
                            window.location.href = "{{ route('pelanggan.index') }}?status=pending";
                        },
                        onError: function(result) {
                            alert('Pembayaran gagal diproses. Silakan coba kembali.');
                        },
                        onClose: function() {
                            console.log('Popup pembayaran ditutup sebelum selesai.');
                        }
                    });
                });
            });
        </script>
    @endif
@endsection