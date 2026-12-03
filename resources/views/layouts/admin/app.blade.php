<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin') - Project Kelompok Azahra</title>
    @include('layouts.admin.css')
</head>
<body class="bg-gray-100 flex">
    @include('layouts.admin.sidebar')

    <div class="flex-1 flex flex-col min-h-screen">
        @include('layouts.admin.header')

        <main class="flex-1 p-6">
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-sm">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>

        @include('layouts.admin.footer')
    </div>

    @include('layouts.admin.js')
</body>
</html>