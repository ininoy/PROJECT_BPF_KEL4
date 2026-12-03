@extends('layouts.pelanggan.app')
@section('title', request('kategori') ?? 'Koleksi Busana Terbaru')

@section('content')
@if(!request('kategori'))
<section class="relative w-full min-h-[420px] md:min-h-[480px] flex items-center overflow-hidden bg-zinc-900">
    <img src="https://images.unsplash.com/photo-1583391733956-6c78276477e2?auto=format&fit=crop&w=1600&q=80" 
         alt="Koleksi Busana Wanita Azahra" 
         class="absolute inset-0 w-full h-full object-cover object-center opacity-40">
    
    <div class="absolute inset-0 bg-gradient-to-r from-zinc-950/90 via-zinc-900/60 to-transparent"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 md:px-10 py-16 w-full">
        <div class="max-w-xl space-y-4">
            <span class="inline-block text-xs font-bold tracking-widest uppercase text-indigo-300 bg-indigo-950/70 px-3 py-1 rounded">
                NEW COLLECTION 2026
            </span>
            <h1 class="text-4xl md:text-5xl font-extrabold text-white leading-tight">
                Project Kelompok Azahra
            </h1>
            <p class="text-gray-200 text-sm md:text-base leading-relaxed">
                Temukan koleksi busana anak, busana wanita dewasa, dan hijab terbaik dengan gaya modern, anggun, dan elegan.
            </p>
            <div class="pt-2">
                @auth
                    <a href="#katalog" class="inline-block bg-white text-zinc-900 px-7 py-3 text-xs font-bold tracking-widest uppercase hover:bg-indigo-600 hover:text-white transition rounded shadow">
                        SHOP NOW
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-block bg-white text-zinc-900 px-7 py-3 text-xs font-bold tracking-widest uppercase hover:bg-indigo-600 hover:text-white transition rounded shadow">
                        SHOP NOW
                    </a>
                @endauth
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 py-12">
    <h2 class="text-xl md:text-2xl font-bold mb-6 text-gray-900">🔥 Hot Items</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
        @forelse($hotItems as $item)
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                <div class="aspect-[3/4] w-full overflow-hidden bg-gray-100">
                    <img src="{{ $item->gambar ? (str_starts_with($item->gambar, 'http') ? $item->gambar : asset('storage/'.$item->gambar)) : 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=500&q=80' }}" 
                         alt="{{ $item->nama_baju }}"
                         class="w-full h-full object-cover hover:scale-105 transition duration-300">
                </div>
                <div class="p-3 md:p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] text-indigo-600 font-semibold uppercase tracking-wide">{{ $item->kategori }}</span>
                        <h3 class="font-bold text-gray-900 text-sm md:text-base mt-1 line-clamp-1">{{ $item->nama_baju }}</h3>
                        <p class="text-sm font-semibold text-gray-700 mt-1">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">Stok: {{ $item->stok }}</p>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <form action="{{ route('cart.add', $item->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button class="w-full bg-zinc-900 text-white py-2 px-2 rounded-lg text-xs font-semibold hover:bg-indigo-600 transition">
                                + Keranjang
                            </button>
                        </form>
                        <form action="{{ route('wishlist.toggle', $item->id) }}" method="POST">
                            @csrf
                            <button title="Tambah ke Wishlist" class="border border-gray-200 px-2.5 py-2 rounded-lg text-xs hover:bg-pink-50 hover:border-pink-200 transition">
                                ❤️
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-8 text-sm text-gray-500 bg-gray-50 rounded-lg">
                Belum ada produk Hot Items.
            </div>
        @endforelse
    </div>
</section>
@endif

@php
    $filteredProducts = request('kategori')
        ? $allProducts->where('kategori', request('kategori'))
        : $allProducts;
@endphp

<section id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 md:px-10 {{ request('kategori') ? 'py-12' : 'pb-16' }}">
    <h2 class="text-xl md:text-2xl font-bold mb-6 text-gray-900">
        {{ request('kategori') ? 'Koleksi ' . request('kategori') : 'Semua Koleksi Busana' }}
    </h2>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
        @forelse($filteredProducts as $item)
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                <div class="aspect-[3/4] w-full overflow-hidden bg-gray-100">
                    <img src="{{ $item->gambar ? (str_starts_with($item->gambar, 'http') ? $item->gambar : asset('storage/'.$item->gambar)) : 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?auto=format&fit=crop&w=500&q=80' }}" 
                         alt="{{ $item->nama_baju }}"
                         class="w-full h-full object-cover hover:scale-105 transition duration-300">
                </div>
                <div class="p-3 md:p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] text-indigo-600 font-semibold uppercase tracking-wide">{{ $item->kategori }}</span>
                        <h3 class="font-bold text-gray-900 text-sm md:text-base mt-1 line-clamp-1">{{ $item->nama_baju }}</h3>
                        <p class="text-sm font-semibold text-gray-700 mt-1">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">Stok: {{ $item->stok }}</p>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <form action="{{ route('cart.add', $item->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button class="w-full bg-zinc-900 text-white py-2 px-2 rounded-lg text-xs font-semibold hover:bg-indigo-600 transition">
                                + Keranjang
                            </button>
                        </form>
                        <form action="{{ route('wishlist.toggle', $item->id) }}" method="POST">
                            @csrf
                            <button title="Tambah ke Wishlist" class="border border-gray-200 px-2.5 py-2 rounded-lg text-xs hover:bg-pink-50 hover:border-pink-200 transition">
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