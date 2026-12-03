@extends('layouts.pelanggan.app')
@section('title', 'Register')

@section('content')
<div class="max-w-md mx-auto my-16 bg-white p-8 border rounded-lg shadow-sm">
    <h1 class="text-2xl font-bold text-center mb-6">Daftar Pelanggan Baru</h1>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            <ul class="list-disc pl-4">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded p-2.5 mt-1">
        </div>
        <div>
            <label class="block text-sm font-medium">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded p-2.5 mt-1">
        </div>
        <div>
            <label class="block text-sm font-medium">Alamat Lengkap</label>
            <textarea name="alamat" rows="2" class="w-full border rounded p-2.5 mt-1">{{ old('alamat') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium">Password (Minimal 6 karakter)</label>
            <input type="password" name="password" required class="w-full border rounded p-2.5 mt-1">
        </div>
        <div>
            <label class="block text-sm font-medium">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required class="w-full border rounded p-2.5 mt-1">
        </div>
        <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded font-semibold hover:bg-indigo-700">
            Daftar Sekarang
        </button>
    </form>

    <p class="text-center text-sm text-gray-600 mt-6">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Login di sini</a>
    </p>
</div>
@endsection