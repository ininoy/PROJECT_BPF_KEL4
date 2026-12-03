<header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center border-b">
    <h2 class="text-lg font-semibold text-gray-800">@yield('title', 'Dashboard Admin')</h2>
    <div class="flex items-center space-x-4">
        <span class="text-sm text-gray-600">Halo, <strong>{{ Auth::user()->name }}</strong></span>
        <a href="{{ route('pelanggan.index') }}" class="text-xs bg-gray-100 px-3 py-1.5 rounded hover:bg-gray-200">Lihat Toko</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="text-xs bg-red-600 text-white px-3 py-1.5 rounded hover:bg-red-700">Logout</button>
        </form>
    </div>
</header>