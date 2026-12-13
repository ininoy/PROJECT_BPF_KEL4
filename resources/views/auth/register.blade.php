@extends('layouts.pelanggan.app')
@section('title', 'Register - AZAHRA.')

@section('content')
    <section class="max-w-3xl mx-auto px-4 sm:px-6 py-12">
        {{-- Navigasi Kembali --}}
        <div class="mb-4">
            <a href="{{ route('pelanggan.index') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-indigo-600 transition">
                <i class="bi bi-arrow-left text-indigo-600"></i>
                <span>Kembali ke Koleksi Busana</span>
            </a>
        </div>

        {{-- Card Luar Utama (Diperluas 2 Kolom, Border Hitam #18181b, Rounded-2xl) --}}
        <div class="bg-white rounded-2xl p-6 sm:p-10 shadow-sm" style="border: 1.8px solid #18181b !important;">
            {{-- Header Card --}}
            <div class="mb-6">
                <span class="text-[11px] font-bold tracking-widest uppercase text-indigo-600">
                    PENDAFTARAN MEMBER
                </span>
                <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-0.5">
                    Daftar Pelanggan Baru
                </h1>
                <p class="text-xs text-gray-500 mt-1">
                    Buat akun untuk menyimpan wishlist dan mempercepat proses checkout Anda.
                </p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="flex flex-col gap-4" style="row-gap: 16px;">
                @csrf

                {{-- Grid 2 Kolom dengan jarak tepat 16px antar elemen input --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" style="gap: 16px;">
                    <!-- Kolom 1: Nama Lengkap -->
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wide text-gray-500 mb-1.5">
                            Nama Lengkap
                        </label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            placeholder="Contoh: Wan Azahra"
                            class="w-full rounded-xl bg-gray-50 border border-zinc-900 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:border-indigo-600 focus:outline-none transition @error('name') is-invalid @enderror">
                        @error('name')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kolom 2: Email -->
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

                    <!-- Kolom 1: Password -->
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wide text-gray-500 mb-1.5">
                            Password (Minimal 6 karakter)
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password"
                                placeholder="Buat password (min. 6 karakter)"
                                class="w-full rounded-xl bg-gray-50 border border-zinc-900 px-3.5 py-2.5 pr-10 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:border-indigo-600 focus:outline-none transition @error('password') is-invalid @enderror">
                            <i class="bi bi-eye toggle-password absolute inset-y-0 right-3.5 flex items-center text-gray-500 hover:text-indigo-600 cursor-pointer z-10"
                                data-target="#password"></i>
                        </div>
                        @error('password')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kolom 2: Konfirmasi Password -->
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wide text-gray-500 mb-1.5">
                            Konfirmasi Password
                        </label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                placeholder="Ulangi password Anda"
                                class="w-full rounded-xl bg-gray-50 border border-zinc-900 px-3.5 py-2.5 pr-10 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:border-indigo-600 focus:outline-none transition @error('password_confirmation') is-invalid @enderror">
                            <i class="bi bi-eye toggle-password absolute inset-y-0 right-3.5 flex items-center text-gray-500 hover:text-indigo-600 cursor-pointer z-10"
                                data-target="#password_confirmation"></i>
                        </div>
                        @error('password_confirmation')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alamat Lengkap (Membentang Penuh 2 Kolom di Bawah) -->
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-semibold uppercase tracking-wide text-gray-500 mb-1.5">
                            Alamat Lengkap
                        </label>
                        <textarea name="alamat" rows="2" placeholder="Contoh: Jl. Yos Sudarso No. 12, Rumbai, Pekanbaru"
                            class="w-full rounded-xl bg-gray-50 border border-zinc-900 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:bg-white focus:border-indigo-600 focus:outline-none transition @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3 px-4 rounded-xl bg-zinc-900 hover:bg-indigo-600 text-white text-xs sm:text-sm font-bold tracking-wide transition shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                        <i class="bi bi-person-plus text-white"></i>
                        <span>Daftar Sekarang</span>
                    </button>
                </div>
            </form>

            <p class="text-center text-xs text-gray-600 mt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">
                    Login di sini
                </a>
            </p>

            <div class="mt-5 pt-4 flex items-center justify-center gap-2 text-[11px] text-gray-400">
                <i class="bi bi-shield-check text-indigo-600 shrink-0"></i>
                <span>Data akun & alamat pengiriman tersimpan aman.</span>
            </div>
        </div>
    </section>
@endsection