@extends('layouts.pelanggan.app')
@section('title', request('kategori') ?? 'Koleksi Busana Terbaru')

@section('content')
    @if (!request('kategori'))
        <section class="relative w-full min-h-[420px] md:min-h-[480px] flex items-center overflow-hidden bg-zinc-900">
            <img src="https://images.unsplash.com/photo-1583391733956-6c78276477e2?auto=format&fit=crop&w=1600&q=80"
                alt="Koleksi Busana Wanita Azahra"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-40">

            <div class="absolute inset-0 bg-gradient-to-r from-zinc-950/90 via-zinc-900/60 to-transparent"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-10 py-16 w-full">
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

            <div class="hot-slider-wrapper border shadow-sm">
                <div class="hot-slider-track" id="hotSliderTrack">

                    @foreach ($hotItems as $item)
                        <div class="hot-card-item bg-gray-200 cursor-pointer">
                            <!-- Tombol X (muncul saat di-hover) -->
                            <button type="button" class="hot-close-btn" title="Tutup preview">
                                <i class="bi bi-x-lg"></i>
                            </button>

                            <!-- Gambar penuh memenuhi kartu -->
                            <img src="{{ $item->gambar }}" alt="{{ $item->nama_baju }}" class="w-full h-full object-cover">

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
                <div
                    class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                    <div class="aspect-[3/4] w-full overflow-hidden bg-gray-100">
                        <img src="{{ $item->gambar ? (str_starts_with($item->gambar, 'http') ? $item->gambar : asset('storage/' . $item->gambar)) : 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=500&q=80' }}"
                            alt="{{ $item->nama_baju }}"
                            class="w-full h-full object-cover hover:scale-105 transition duration-300">
                    </div>
                    <div class="p-3 md:p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <span
                                class="text-[11px] text-indigo-600 font-semibold uppercase tracking-wide">{{ $item->kategori }}</span>
                            <h3 class="font-bold text-gray-900 text-sm md:text-base mt-1 line-clamp-1">
                                {{ $item->nama_baju }}</h3>
                            <p class="text-sm font-semibold text-gray-700 mt-1">Rp
                                {{ number_format($item->harga, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">Stok: {{ $item->stok }}</p>
                        </div>
                        <div class="mt-3 flex items-center gap-2">
                            <form action="{{ route('cart.add', $item->id) }}" method="POST" class="flex-1">
                                @csrf
                                <button
                                    class="w-full bg-zinc-900 text-white py-2 px-2 rounded-lg text-xs font-semibold hover:bg-indigo-600 transition">
                                    + Keranjang
                                </button>
                            </form>
                            <form action="{{ route('wishlist.toggle', $item->id) }}" method="POST">
                                @csrf
                                <button title="Tambah ke Wishlist"
                                    class="border border-gray-200 px-2.5 py-2 rounded-lg text-xs hover:bg-pink-50 hover:border-pink-200 transition">
                                    ❤️
                                </button>
                            </form>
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
