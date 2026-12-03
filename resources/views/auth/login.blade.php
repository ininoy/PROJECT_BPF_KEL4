@extends('layouts.pelanggan.app')
@section('title', 'Login')

@section('content')
    <div class="max-w-md mx-auto my-16 bg-white p-8 border rounded-lg shadow-sm">
        <h1 class="text-2xl font-bold text-center mb-6">Login Akun</h1>

        @if (session('loginError'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                {{ session('loginError') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Input Email -->
            <div>
                <label class="block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full border rounded p-2.5 mt-1 @error('email') is-invalid @enderror"
                    placeholder="name@gmail.com">
                @error('email')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- Input Password -->
            <div>
                <label class="block text-sm font-medium">Password</label>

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

            <button type="submit" class="w-full bg-indigo-600 text-white py-2.5 rounded font-semibold hover:bg-indigo-700">
                Masuk
            </button>
        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">Daftar
                di sini</a>
        </p>
    </div>
@endsection
