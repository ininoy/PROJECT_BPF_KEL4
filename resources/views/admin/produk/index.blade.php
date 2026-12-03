@extends('layouts.admin.app')
@section('title', 'Kelola Busana')

@section('content')
<div class="bg-white p-6 rounded shadow">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-bold text-gray-800">Daftar Koleksi Busana</h3>
        <a href="{{ route('admin.produk.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded text-xs font-semibold hover:bg-indigo-700 transition">
            + Tambah Busana
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left border">
            <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                <tr>
                    <th class="p-3 border">Foto</th>
                    <th class="p-3 border">Nama Baju / Hijab</th>
                    <th class="p-3 border">Kategori</th>
                    <th class="p-3 border">Harga</th>
                    <th class="p-3 border">Stok</th>
                    <th class="p-3 border">Hot Item</th>
                    <th class="p-3 border text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 border">
                        <img src="{{ $item->gambar ? (str_starts_with($item->gambar, 'http') ? $item->gambar : asset('storage/'.$item->gambar)) : 'https://via.placeholder.com/60x80?text=Busana' }}" class="w-12 h-16 object-cover rounded">
                    </td>
                    <td class="p-3 border font-semibold text-gray-900">{{ $item->nama_baju }}</td>
                    <td class="p-3 border">
                        <span class="text-xs bg-indigo-50 text-indigo-700 px-2 py-1 rounded font-medium">{{ $item->kategori }}</span>
                    </td>
                    <td class="p-3 border">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td class="p-3 border">{{ $item->stok }}</td>
                    <td class="p-3 border">{{ $item->is_hot ? '🔥 Ya' : 'Tidak' }}</td>
                    <td class="p-3 border text-center space-x-1">
                        <a href="{{ route('admin.produk.edit', $item->id) }}" class="inline-block bg-yellow-500 text-white px-3 py-1 rounded text-xs font-semibold hover:bg-yellow-600">Edit</a>
                        <form action="{{ route('admin.produk.destroy', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk busana ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs font-semibold hover:bg-red-700">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-4 text-center text-gray-500">Belum ada data busana.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection