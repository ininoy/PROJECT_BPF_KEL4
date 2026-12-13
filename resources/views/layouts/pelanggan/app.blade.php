<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Store') - Project Kelompok Azahra</title>
    @include('layouts.pelanggan.css')
</head>
<body class="bg-white text-gray-800 flex flex-col min-h-screen">
    @include('layouts.pelanggan.header')

    

    <main class="flex-1">
        @yield('content')
    </main>

    @include('layouts.pelanggan.footer')
    @include('layouts.pelanggan.js')
</body>
</html>