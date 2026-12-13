@extends('layouts.pelanggan.app')
@section('title', request('kategori') ?? 'Koleksi Busana Terbaru')

@section('content')

    @if (session('success') || session('error'))
        @php
            $isSuccess = session()->has('success');
            $pesanNotif = session('success') ?? session('error');
        @endphp

        <div id="notifPillModal" data-durasi="3"
            class="fixed top-[68px] inset-x-0 z-50 flex justify-center px-4 pointer-events-none opacity-100 transition-opacity duration-200">
            <div
                class="pointer-events-auto inline-flex items-center gap-3 bg-white border border-gray-200 rounded-full pl-3.5 pr-2 py-2 shadow-md max-w-md w-full sm:w-auto">
                <span
                    class="w-6 h-6 rounded-full flex items-center justify-center shrink-0 {{ $isSuccess ? 'bg-emerald-50 text-emerald-600 border border-emerald-200' : 'bg-red-50 text-red-600 border border-red-200' }}">
                    @if ($isSuccess)
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.4"
                            stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.4"
                            stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                    @endif
                </span>

                <p class="text-xs sm:text-sm font-medium text-gray-900 truncate">
                    {{ $pesanNotif }}
                </p>

                <div class="flex items-center gap-1.5 shrink-0 ml-1">
                    <span id="notifCountdown"
                        class="inline-flex items-center justify-center min-w-[2.25rem] h-6 px-2 rounded-full bg-gray-100 border border-gray-200 text-[11px] font-semibold text-gray-700 tabular-nums">
                        3s
                    </span>

                    <button type="button" id="notifCloseBtn" aria-label="Tutup notifikasi"
                        class="w-6 h-6 rounded-full flex items-center justify-center text-gray-500 hover:text-gray-900 hover:bg-gray-100 border border-transparent hover:border-gray-200 transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-3.5 h-3.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <script>
            (function() {
                const modal = document.getElementById('notifPillModal');
                const badge = document.getElementById('notifCountdown');
                const closeBtn = document.getElementById('notifCloseBtn');
                if (!modal || !badge) return;

                const durasiAwal = Math.max(1, parseInt(modal.dataset.durasi, 10) || 3);
                let sisaDetik = durasiAwal;
                let sudahDitutup = false;
                let intervalId = null;
                let timeoutHapusId = null;

                badge.textContent = `${sisaDetik}s`;

                function tutupNotifPill() {
                    if (sudahDitutup) return;
                    sudahDitutup = true;

                    if (intervalId) {
                        clearInterval(intervalId);
                        intervalId = null;
                    }

                    modal.classList.remove('opacity-100');
                    modal.classList.add('opacity-0');
                    modal.classList.add('pointer-events-none');

                    timeoutHapusId = setTimeout(() => {
                        if (modal && modal.parentNode) {
                            modal.remove();
                        }
                    }, 200);
                }

                if (closeBtn) {
                    closeBtn.addEventListener('click', tutupNotifPill);
                }

                intervalId = setInterval(() => {
                    sisaDetik -= 1;
                    if (sisaDetik <= 0) {
                        badge.textContent = '0s';
                        tutupNotifPill();
                    } else {
                        badge.textContent = `${sisaDetik}s`;
                    }
                }, 1000);

                window.addEventListener('beforeunload', () => {
                    if (intervalId) clearInterval(intervalId);
                    if (timeoutHapusId) clearTimeout(timeoutHapusId);
                });
            })();
        </script>
    @endif

    @if (!request('kategori'))
        <section class="relative w-full min-h-[320px] flex items-center overflow-hidden bg-zinc-900">
            <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-10 py-14 w-full">
                <div class="max-w-xl space-y-4">
                    <span
                        class="inline-block text-xs font-bold tracking-widest uppercase text-indigo-300 bg-indigo-950/70 px-3 py-1 rounded">
                        NEW COLLECTION 2026
                    </span>
                    <h1 class="text-4xl md:text-5xl font-extrabold text-white leading-tight">
                        Project Kelompok Azahra
                    </h1>
                    <p class="text-gray-200 text-sm md:text-base leading-relaxed">
                        Temukan koleksi busana anak, busana wanita dewasa, dan hijab terbaik dengan gaya modern, anggun, dan
                        elegan.
                    </p>
                    <div class="pt-2">
                        @auth
                            <a href="#katalog"
                                class="inline-block bg-white text-zinc-900 px-7 py-3 text-xs font-bold tracking-widest uppercase hover:bg-indigo-600 hover:text-white transition rounded shadow">
                                SHOP NOW
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="inline-block bg-white text-zinc-900 px-7 py-3 text-xs font-bold tracking-widest uppercase hover:bg-indigo-600 hover:text-white transition rounded shadow">
                                SHOP NOW
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </section>

        <section class="max-w-7xl mx-auto px-6 py-10">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-2xl font-bold flex items-center gap-2">
                    🔥 Hot Items
                </h2>
            </div>

            <div class="hot-slider-wrapper relative border shadow-sm">
                <div class="hot-slider-track" id="hotSliderTrack">

                    @foreach ($hotItems as $item)
                        @continue(empty(trim((string) $item->gambar)))

                        @php
                            $rawGambar = trim((string) $item->gambar);
                            $cleanPath = preg_replace('#^(public/|storage/)#', '', ltrim($rawGambar, '/'));

                            $hotImg =
                                str_starts_with($rawGambar, 'http://') || str_starts_with($rawGambar, 'https://')
                                    ? $rawGambar
                                    : asset('storage/' . $cleanPath);

                            $hotUrl = auth()->check() ? route('produk.detail', $item->id) : route('login');
                        @endphp
                        <div class="hot-card-item cursor-pointer" onclick="window.location.href='{{ $hotUrl }}'">
                            <!-- Tombol X (muncul saat di-hover) -->
                            <button type="button" class="hot-close-btn" title="Tutup preview"
                                onclick="event.stopPropagation();">
                                <i class="bi bi-x-lg"></i>
                            </button>

                            <!-- Gambar utama Hot Item -->
                            <img src="{{ $hotImg }}" alt="{{ $item->nama_baju }}" class="w-full h-full object-cover">

                            <!-- Nama produk default + Harga muncul saat hover -->
                            <div class="hot-card-overlay">
                                <h3 class="font-bold text-white text-2xl leading-snug">{{ $item->nama_baju }}</h3>
                                <p class="hot-card-price text-indigo-300 font-semibold text-lg">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @endforeach

                </div>

                <!-- Tombol Bulat Kembali ke Hot Item Sebelumnya -->
                <button type="button" id="prevHotBtn" title="Produk Sebelumnya"
                    class="absolute left-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/90 text-gray-800 shadow-md flex items-center justify-center hover:bg-indigo-600 hover:text-white transition duration-200 cursor-pointer">
                    <i class="bi bi-chevron-left text-lg"></i>
                </button>

                <!-- Tombol Bulat Skip ke Hot Item Selanjutnya -->
                <button type="button" id="nextHotBtn" title="Produk Selanjutnya"
                    class="absolute right-4 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/90 text-gray-800 shadow-md flex items-center justify-center hover:bg-indigo-600 hover:text-white transition duration-200 cursor-pointer">
                    <i class="bi bi-chevron-right text-lg"></i>
                </button>
            </div>
        </section>
    @endif

    @php
        $filteredProducts = request('kategori') ? $allProducts->where('kategori', request('kategori')) : $allProducts;
    @endphp

    <section id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 {{ request('kategori') ? 'py-12' : 'pb-16' }}">
        <h2 class="text-xl md:text-2xl font-bold mb-6 text-gray-900">
            {{ request('kategori') ? 'Koleksi ' . request('kategori') : 'Semua Koleksi Busana' }}
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
            @forelse($filteredProducts as $item)
                @php
                    $itemImg = $item->gambar
                        ? (str_starts_with($item->gambar, 'http')
                            ? $item->gambar
                            : asset('storage/' . $item->gambar))
                        : 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=500&q=80';
                    $detailUrl = auth()->check() ? route('produk.detail', $item->id) : route('login');
                @endphp

                <div
                    class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    {{-- Bagian Gambar + Tombol Favorit di Ujung Kanan Atas --}}
                    <div class="relative aspect-[3/4] w-full bg-gray-100 overflow-hidden">
                        <a href="{{ $detailUrl }}" class="block w-full h-full">
                            <img src="{{ $itemImg }}" alt="{{ $item->nama_baju }}"
                                class="w-full h-full object-cover hover:scale-105 transition duration-300">
                        </a>

                        {{-- Tombol Favorit di Ujung Kanan Atas --}}
                        @auth
                            <form action="{{ route('wishlist.toggle', $item->id) }}" method="POST"
                                class="absolute top-3 right-3 z-10">
                                @csrf
                                <button type="submit" title="Tambah ke Favorit"
                                    class="w-9 h-9 rounded-full bg-white/90 backdrop-blur-xs border border-gray-200 shadow-sm flex items-center justify-center hover:bg-pink-50 hover:border-pink-200 transition cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#ec4899" class="w-4 h-4">
                                        <path
                                            d="m11.645 20.91-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z" />
                                    </svg>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" title="Login untuk Tambah ke Favorit"
                                class="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-white/90 backdrop-blur-xs border border-gray-200 shadow-sm flex items-center justify-center hover:bg-pink-50 hover:border-pink-200 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="#ec4899" class="w-4 h-4">
                                    <path
                                        d="m11.645 20.91-.007-.003-.022-.012a15.247 15.247 0 0 1-.383-.218 25.18 25.18 0 0 1-4.244-3.17C4.688 15.36 2.25 12.174 2.25 8.25 2.25 5.322 4.714 3 7.688 3A5.5 5.5 0 0 1 12 5.052 5.5 5.5 0 0 1 16.313 3c2.973 0 5.437 2.322 5.437 5.25 0 3.925-2.438 7.111-4.739 9.256a25.175 25.175 0 0 1-4.244 3.17 15.247 15.247 0 0 1-.383.219l-.022.012-.007.004-.003.001a.752.752 0 0 1-.704 0l-.003-.001Z" />
                                </svg>
                            </a>
                        @endauth
                    </div>

                    {{-- Bagian Info Produk & Tombol Aksi --}}
                    <div class="p-3 md:p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] text-indigo-600 font-semibold uppercase tracking-wide">
                                {{ $item->kategori }}
                            </span>
                            <h3 class="font-bold text-gray-900 text-sm md:text-base mt-1 line-clamp-1">
                                {{ $item->nama_baju }}
                            </h3>
                            <p class="text-sm font-semibold text-gray-800 mt-1">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                Stok: {{ $item->stok }}
                            </p>
                        </div>

                        {{-- Tombol "Beli" + Ikon "Keranjang" ke Halaman Detail --}}
                        <div class="mt-3 flex items-center gap-2">
                            <a href="{{ $detailUrl }}"
                                class="flex-1 bg-zinc-900 hover:bg-indigo-600 text-white py-2 px-3 rounded-lg text-xs font-semibold text-center transition">
                                Beli
                            </a>

                            <a href="{{ $detailUrl }}" title="Masukkan ke Keranjang"
                                class="border border-gray-200 hover:bg-gray-100 px-2.5 py-2 rounded-lg text-xs text-gray-800 transition flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.8" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-8 text-sm text-gray-500 bg-gray-50 rounded-lg">
                    Belum ada koleksi busana pada kategori ini.
                </div>
            @endforelse
        </div>
    </section>
@endsection
