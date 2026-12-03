@extends('layouts.admin.app')
@section('title', 'Edit Busana')

@section('content')
<div class="max-w-lg bg-white p-6 rounded shadow">
    <h3 class="text-lg font-bold mb-4">Edit Data Busana</h3>
    <form action="{{ route('admin.produk.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium">Nama Baju / Hijab</label>
            <input type="text" name="nama_baju" value="{{ $product->nama_baju }}" required class="w-full border rounded p-2 mt-1">
        </div>
        <div>
            <label class="block text-sm font-medium">Kategori</label>
            <select name="kategori" class="w-full border rounded p-2 mt-1">
                @foreach(['Busana Anak', 'Busana Wanita Dewasa', 'Hijab'] as $kat)
                    <option value="{{ $kat }}" {{ $product->kategori == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ $product->harga }}" required class="w-full border rounded p-2 mt-1">
            </div>
            <div>
                <label class="block text-sm font-medium">Stok</label>
                <input type="number" name="stok" value="{{ $product->stok }}" required class="w-full border rounded p-2 mt-1">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium">Ganti Foto (Opsional)</label>
            <input type="file" name="gambar" accept="image/*" class="w-full border rounded p-2 mt-1">
        </div>
        <div class="flex items-center space-x-2">
            <input type="checkbox" name="is_hot" id="is_hot" {{ $product->is_hot ? 'checked' : '' }}>
            <label for="is_hot" class="text-sm">Tampilkan di Hot Items</label>
        </div>
        <div class="flex space-x-2">
            <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded text-sm">Update</button>
            <a href="{{ route('admin.produk.index') }}" class="border px-4 py-2 rounded text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection