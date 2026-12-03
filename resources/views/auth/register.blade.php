@extends('layouts.pelanggan.app')
@section('title', 'Register')

@section('content')
    <div class="max-w-md mx-auto my-16 bg-white p-8 border rounded-lg shadow-sm">
        <h1 class="text-2xl font-bold text-center mb-6">Daftar Pelanggan Baru</h1>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full border rounded p-2.5 mt-1 @error('name') is-invalid @enderror">
                @error('name')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full border rounded p-2.5 mt-1 @error('email') is-invalid @enderror">
                @error('email')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Alamat Lengkap</label>
                <textarea name="alamat" rows="2" class="w-full border rounded p-2.5 mt-1 @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Password (Minimal 6 karakter)</label>
                <div class="relative mt-1">
                    <input type="password" name="password" id="password"
                        class="w-full border rounded p-2.5 pr-10 @error('password') is-invalid @enderror">
                    <i class="bi bi-eye toggle-password absolute inset-y-0 right-3 flex items-center text-gray-500 cursor-pointer z-10"
                        data-target="#password"></i>
                </div>
                @error('password')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Konfirmasi Password</label>
                <div class="relative mt-1">
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="w-full border rounded p-2.5 pr-10 @error('password_confirmation') is-invalid @enderror">
                    <i class="bi bi-eye toggle-password absolute inset-y-0 right-3 flex items-center text-gray-500 cursor-pointer z-10"
                        data-target="#password_confirmation"></i>
                </div>
                @error('password_confirmation')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded font-semibold hover:bg-indigo-700">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Login di
                sini</a>
        </p>
    </div>
@endsection
