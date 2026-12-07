@extends('layouts.pelanggan.app')
@section('title', 'Wishlist Saya')

@section('content')
<div class="max-w-5xl mx-auto px-10 py-12">
    <h1 class="text-2xl font-bold mb-6">❤️ Daftar Busana Favorit Saya</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @forelse($wishlists as $w)
        <div class="border rounded-lg overflow-hidden shadow-sm flex flex-col">
            <img src="{{ $w->product->gambar ? asset('storage/'.$w->product->gambar) : 'https://via.placeholder.com/300x350?text=Busana' }}" class="w-full h-56 object-cover">
            <div class="p-4 flex-1 flex flex-col justify-between">
                <div>
                    <h3 class="font-bold">{{ $w->product->nama_baju }}</h3>
                    <p class="text-sm text-gray-600 mt-1">Rp {{ number_format($w->product->harga) }}</p>
                </div>
                <div class="mt-4 flex space-x-2">
                    <form action="{{ route('cart.add', $w->product->id) }}" method="POST" class="flex-1">
                        @csrf
                        <button class="w-full bg-indigo-600 text-white py-2 rounded text-xs">+ Keranjang</button>
                    </form>
                    <form action="{{ route('wishlist.toggle', $w->product->id) }}" method="POST">
                        @csrf
                        <button class="bg-red-100 text-red-600 px-3 py-2 rounded text-xs">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <p class="text-gray-500 col-span-3">Daftar favorit kamu masih kosong.</p>
        @endforelse
    </div>
</div>
@endsection
