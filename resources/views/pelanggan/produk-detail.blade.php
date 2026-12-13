@extends('layouts.pelanggan.app')
@section('title', $product->nama_baju)

@section('content')
    @php
        $imgSrc = $product->gambar
            ? (str_starts_with($product->gambar, 'http')
                ? $product->gambar
                : asset('storage/' . $product->gambar))
            : 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=500&q=80';

        $initialQty = $product->stok > 0 ? 1 : 0;
        $remainingStok = max(0, $product->stok - $initialQty);
    @endphp

    <div class="max-w-lg mx-auto px-4 py-6">
        @if (session('success'))
            <div class="mb-4 p-3 rounded-xl bg-green-100 text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-3 rounded-xl bg-red-100 text-red-800 text-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- 1. TOMBOL KEMBALI --}}
        <div class="mb-4">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('pelanggan.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-black bg-white border border-gray-200 px-4 py-2 rounded-xl shadow-xs transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
            {{-- 2. GAMBAR ETALASE BARANG (DIKECILKAN & DI TENGAH) --}}
            <div class="max-w-[240px] sm:max-w-[270px] mx-auto aspect-[3/4] bg-gray-100 rounded-xl overflow-hidden mb-5">
                <img src="{{ $imgSrc }}" alt="{{ $product->nama_baju }}" class="w-full h-full object-cover">
            </div>

            <div class="space-y-4">
                {{-- 3. KATEGORI BARANG (+ Nama & Harga) --}}
                <div class="text-center">
                    <span
                        class="inline-block text-xs font-semibold tracking-wider uppercase text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full mb-2">
                        {{ $product->kategori }}
                    </span>
                    <h1 class="text-xl font-bold text-gray-900">{{ $product->nama_baju }}</h1>
                    <p class="text-lg font-semibold text-gray-800 mt-1">
                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                    </p>
                </div>

                <hr class="border-gray-100">

                {{-- 4. JUMLAH STOK BARANG (OTOMATIS BERKURANG SAAT + / - DIKLIK) --}}
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-500">Jumlah Stok Tersedia</span>
                    <span id="stokBadge"
                        class="text-sm font-semibold {{ $product->stok > 0 ? 'text-green-700 bg-green-50' : 'text-red-700 bg-red-50' }} px-3 py-1 rounded-lg">
                        {{ $remainingStok }} pcs
                    </span>
                </div>

                {{-- 5. JUMLAH PEMBELIAN SATUAN (POSISI TENGAH) --}}
                <form method="POST" id="productActionForm" class="space-y-5">
                    @csrf
                    <div class="text-center">
                        <label for="qty" class="block text-sm font-medium text-gray-700 mb-2">
                            Jumlah Pembelian (Satuan)
                        </label>
                        <div
                            class="inline-flex items-center border border-gray-200 rounded-xl bg-white overflow-hidden select-none">
                            <button type="button" onclick="ubahQty(-1)" aria-label="Kurangi jumlah"
                                class="w-11 h-11 flex items-center justify-center text-gray-700 hover:bg-gray-100 active:bg-gray-200 text-base font-medium leading-none transition cursor-pointer">
                                −
                            </button>

                            <input type="number" id="qty" name="qty" value="{{ old('qty', 1) }}" min="1"
                                max="{{ $product->stok }}" required
                                class="w-16 h-11 p-0 border-x border-gray-200 bg-white text-center text-sm font-medium text-gray-900 leading-none tabular-nums focus:outline-none [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">

                            <button type="button" onclick="ubahQty(1)" aria-label="Tambah jumlah"
                                class="w-11 h-11 flex items-center justify-center text-gray-700 hover:bg-gray-100 active:bg-gray-200 text-base font-medium leading-none transition cursor-pointer">
                                +
                            </button>
                        </div>
                    </div>

                    {{-- 6. TOMBOL MASUKKAN KE KERANJANG & BELI --}}
                    @if ($product->stok > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <button type="submit" formaction="{{ route('cart.add', $product->id) }}"
                                class="w-full py-3 px-4 rounded-xl border border-neutral-900 text-neutral-900 hover:bg-gray-100 font-semibold text-sm flex items-center justify-center gap-2 transition cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                </svg>
                                Masukkan ke Keranjang
                            </button>

                            <button type="submit" formaction="{{ route('checkout.direct', $product->id) }}"
                                class="w-full py-3 px-4 rounded-xl bg-neutral-900 hover:bg-neutral-800 text-white font-semibold text-sm transition cursor-pointer">
                                Beli Sekarang
                            </button>
                        </div>
                    @else
                        <button type="button" disabled
                            class="w-full py-3 px-4 rounded-xl bg-gray-300 text-gray-500 font-semibold text-sm cursor-not-allowed">
                            Stok Habis
                        </button>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <script>
        const totalStokAwal = {{ (int) $product->stok }};

        function updateTampilanStok(qtyDipilih) {
            const badge = document.getElementById('stokBadge');
            if (!badge) return;

            const sisaStok = Math.max(0, totalStokAwal - qtyDipilih);
            badge.textContent = sisaStok + ' pcs';

            badge.classList.remove('text-green-700', 'bg-green-50', 'text-red-700', 'bg-red-50');
            if (sisaStok > 0) {
                badge.classList.add('text-green-700', 'bg-green-50');
            } else {
                badge.classList.add('text-red-700', 'bg-red-50');
            }
        }

        function ubahQty(delta) {
            const input = document.getElementById('qty');
            const min = parseInt(input.min) || 0;
            const max = parseInt(input.max) || 0;
            if (max <= 0) return;

            let current = parseInt(input.value) || min;
            let next = current + delta;

            if (next < min) next = min;
            if (next > max) next = max;

            input.value = next;
            updateTampilanStok(next);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const input = document.getElementById('qty');
            if (input) {
                updateTampilanStok(parseInt(input.value) || 0);
            }
        });
    </script>
@endsection
