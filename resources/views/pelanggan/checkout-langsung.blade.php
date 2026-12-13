@extends('layouts.pelanggan.app')
@section('title', 'Checkout Langsung - ' . $product->nama_baju)

@section('content')
    @php
        $imgSrc = $product->gambar
            ? (str_starts_with($product->gambar, 'http')
                ? $product->gambar
                : asset('storage/' . $product->gambar))
            : 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=500&q=80';
    @endphp

    <div class="max-w-4xl mx-auto px-4 py-8"
        style="font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, sans-serif;">
        <div class="mb-4">
            <a href="{{ route('produk.detail', $product->id) }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-black bg-white border border-gray-200 px-4 py-2 rounded-xl shadow-xs transition">
                ← Kembali ke Detail Produk
            </a>
        </div>

        {{-- Satu Div Utama Full untuk Ringkasan Beli Sekarang --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-7 space-y-6">
            <h1 class="text-xl sm:text-2xl font-medium text-gray-900 tracking-tight">
                Yakin Mau beli ini?
            </h1>

            <form action="{{ route('checkout.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="qty" value="{{ $qty }}">
                <input type="hidden" name="total_harga" value="{{ $total }}">

                {{-- Foto di Kiri, Detail Produk + Alamat + Metode Pembayaran di Kanan --}}
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                    {{-- Kolom Kiri: Foto Produk (Ukuran Proporsional) --}}
                    <div class="md:col-span-5">
                        <div
                            class="w-full max-w-[260px] mx-auto md:max-w-none aspect-[3/4] rounded-2xl overflow-hidden bg-gray-100 border border-gray-100">
                            <img src="{{ $imgSrc }}" alt="{{ $product->nama_baju }}"
                                class="w-full h-full object-cover">
                        </div>
                    </div>

                    {{-- Kolom Kanan: Info Barang, Alamat Pengiriman & Metode Pembayaran --}}
                    <div class="md:col-span-7 space-y-5">
                        <div class="border-b border-gray-100 pb-4">
                            <p class="text-xs font-medium uppercase tracking-wider text-indigo-600">
                                {{ $product->kategori }}
                            </p>
                            <h2 class="text-lg font-medium text-gray-900 mt-0.5">
                                {{ $product->nama_baju }}
                            </h2>
                            <p class="text-sm font-normal text-gray-600 mt-1">
                                {{ $qty }} pcs × Rp {{ number_format($product->harga, 0, ',', '.') }}
                            </p>
                            <p class="text-base font-medium text-gray-900 mt-1.5">
                                Total: Rp {{ number_format($total, 0, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <label for="alamat_pengiriman" class="block text-sm font-medium text-gray-800 mb-1.5">
                                Alamat Pengiriman
                            </label>
                            <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="3" required
                                placeholder="Masukkan alamat lengkap pengiriman..."
                                class="w-full bg-gray-50/70 hover:bg-white text-gray-800 font-normal text-sm border border-gray-200 focus:border-zinc-900 focus:bg-white focus:ring-2 focus:ring-zinc-900/10 rounded-xl px-4 py-3 transition outline-none">{{ old('alamat_pengiriman', auth()->user()->alamat ?? '') }}</textarea>
                            @error('alamat_pengiriman')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-3">
                            <label class="block text-sm font-semibold text-gray-900">
                                Metode Pembayaran
                            </label>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                {{-- Opsi Non-Tunai / Midtrans Sandbox (QRIS, Bank VA, E-Wallet) --}}
                                <label
                                    class="relative flex items-start gap-3 p-4 rounded-xl border border-gray-200 hover:border-indigo-500 bg-white cursor-pointer transition has-[:checked]:border-indigo-600 has-[:checked]:ring-1 has-[:checked]:ring-indigo-600">
                                    <input type="radio" name="metode_pembayaran" value="Transfer"
                                        class="mt-1 text-indigo-600 focus:ring-indigo-500"
                                        {{ old('metode_pembayaran', 'Transfer') === 'Transfer' ? 'checked' : '' }}
                                        required>
                                    <div class="space-y-0.5">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-semibold text-gray-900">QRIS / Transfer Bank</span>
                                            <span
                                                class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                                Sandbox
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-500">
                                            Bayar non-tunai via Midtrans (QRIS, BCA, BNI, BRI, Mandiri, dll.)
                                        </p>
                                    </div>
                                </label>

                                {{-- Opsi COD --}}
                                <label
                                    class="relative flex items-start gap-3 p-4 rounded-xl border border-gray-200 hover:border-indigo-500 bg-white cursor-pointer transition has-[:checked]:border-indigo-600 has-[:checked]:ring-1 has-[:checked]:ring-indigo-600">
                                    <input type="radio" name="metode_pembayaran" value="COD"
                                        class="mt-1 text-indigo-600 focus:ring-indigo-500"
                                        {{ old('metode_pembayaran') === 'COD' ? 'checked' : '' }} required>
                                    <div class="space-y-0.5">
                                        <span class="block text-sm font-semibold text-gray-900">COD (Bayar di Tempat)</span>
                                        <p class="text-xs text-gray-500">
                                            Bayar tunai langsung saat pesanan tiba di alamat tujuan
                                        </p>
                                    </div>
                                </label>
                            </div>

                            @error('metode_pembayaran')
                                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Tombol Buat Pesanan Full di Bagian Bawah Satu Div --}}
                <button type="submit"
                    class="w-full py-3.5 px-4 rounded-xl bg-zinc-900 hover:bg-indigo-600 text-white font-medium text-sm transition cursor-pointer shadow-xs">
                    Buat Pesanan
                </button>
            </form>
        </div>
    </div>

    <script>
        function updateInfoMetode() {
            const select = document.getElementById('metode_pembayaran');
            const info = document.getElementById('infoMetode');
            if (!select || !info) return;

            if (select.value === 'COD') {
                info.textContent = 'Bayar tunai kepada kurir saat pesanan tiba di alamat tujuan.';
            } else {
                info.textContent = 'Pembayaran via transfer akan langsung tercatat lunas pada sistem.';
            }
        }

        document.addEventListener('DOMContentLoaded', updateInfoMetode);
    </script>
@endsection
