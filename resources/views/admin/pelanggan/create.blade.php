@extends('layouts.admin.app')
@section('title', 'Tambah Pelanggan')

@section('content')
<div class="max-w-lg bg-white p-6 rounded shadow">
    <h3 class="text-lg font-bold mb-4">Tambah Pelanggan Baru</h3>
    <form action="{{ route('admin.pelanggan.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium">Nama Lengkap</label>
            <input type="text" name="name" required class="w-full border rounded p-2 mt-1">
        </div>
        <div>
            <label class="block text-sm font-medium">Email</label>
            <input type="email" name="email" required class="w-full border rounded p-2 mt-1">
        </div>
        <div>
            <label class="block text-sm font-medium">Password</label>
            <input type="password" name="password" required class="w-full border rounded p-2 mt-1">
        </div>
        <div>
            <label class="block text-sm font-medium">Alamat</label>
            <textarea name="alamat" class="w-full border rounded p-2 mt-1"></textarea>
        </div>
        <div class="flex space-x-2">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm">Simpan</button>
            <a href="{{ route('admin.pelanggan.index') }}" class="border px-4 py-2 rounded text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection