@extends('layouts.pelanggan.app')
@section('title', 'Login - AZAHRA.')

@section('content')
    <section class="max-w-lg mx-auto px-4 sm:px-6 py-12">
        {{-- Navigasi Kembali --}}
        <div class="mb-4">
            <a href="{{ route('pelanggan.index') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-indigo-600 transition">
                <i class="bi bi-arrow-left text-indigo-600"></i>
                <span>Kembali ke Koleksi Busana</span>
            </a>
        </div>

        {{-- Card Luar Utama (Diperluas, Border Hitam #18181b, Rounded-2xl) --}}
        <div class="bg-white rounded-2xl p-6 sm:p-10 shadow-sm" style="border: 1.8px solid #18181b !important;">
            {{-- Header Card --}}
            <div class="mb-6">
                <span class="text-[11px] font-bold tracking-widest uppercase text-indigo-600">
                    AKUN PELANGGAN
                </span>
                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-0.5">
                    Login Akun
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Masuk untuk melanjutkan belanja dan memantau pesanan Anda.
                </p>
            </div>

            @if (session('loginError'))
                <div class="mb-5 p-3.5 rounded-xl bg-red-50 text-red-700 text-xs font-medium flex items-center gap-2">
                    <i class="bi bi-exclamation-circle-fill text-red-600 text-sm shrink-0"></i>
                    <span>{{ session('loginError') }}</span>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="flex flex-col gap-4" style="row-gap: 16px;">
                @csrf

                <!-- Input Email -->
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-gray-500 mb-1.5">
                        Email
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        placeholder="contoh@gmail.com"
                        class="w-full rounded-xl bg-gray-50 border border-zinc-900 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:border-indigo-600 focus:outline-none transition @error('email') is-invalid @enderror">
                    @error('email')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Input Password -->
                <div>
                    <label class="block text-[11px] font-semibold uppercase tracking-wide text-gray-500 mb-1.5">
                        Password
                    </label>

                    <div class="relative">
                        <input type="password" name="password" id="password"
                            placeholder="Masukkan password Anda"
                            class="w-full rounded-xl bg-gray-50 border border-zinc-900 px-3.5 py-2.5 pr-10 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:border-indigo-600 focus:outline-none transition @error('password') is-invalid @enderror">

                        <i class="bi bi-eye toggle-password absolute inset-y-0 right-3.5 flex items-center text-gray-500 hover:text-indigo-600 cursor-pointer z-10"
                            data-target="#password"></i>
                    </div>

                    @error('password')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-zinc-900 hover:bg-indigo-600 text-white text-xs sm:text-sm font-bold tracking-wide transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                        <i class="bi bi-box-arrow-in-right text-white"></i>
                        <span>Masuk</span>
                    </button>
                </div>
            </form>

            <p class="text-center text-xs text-gray-600 mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-indigo-600 font-bold hover:underline">
                    Daftar di sini
                </a>
            </p>

            <div class="mt-5 pt-4 flex items-center justify-center gap-2 text-[11px] text-gray-400">
                <i class="bi bi-shield-check text-indigo-600 shrink-0"></i>
                <span>Akses akun pelanggan AZAHRA. terjamin aman.</span>
            </div>
        </div>
    </section>
@endsection