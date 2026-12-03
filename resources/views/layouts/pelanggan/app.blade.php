<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Store') - Project Kelompok Azahra</title>
    @include('layouts.pelanggan.css')
</head>
<body class="bg-white text-gray-800 flex flex-col min-h-screen">
    @include('layouts.pelanggan.header')

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 text-center text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-800 p-3 text-center text-sm">{{ session('error') }}</div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    @include('layouts.pelanggan.footer')
    @include('layouts.pelanggan.js')
</body>
</html>