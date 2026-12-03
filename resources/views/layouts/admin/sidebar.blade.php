<aside class="w-64 bg-indigo-950 text-white min-h-screen flex flex-col">
    <div class="p-6 text-xl font-bold border-b border-indigo-800">
        Project Kelompok Azahra
    </div>
    <nav class="flex-1 p-4 space-y-2 text-sm">
        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 rounded hover:bg-indigo-800 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-800 font-semibold' : '' }}">
            📊 Dashboard & Pembayaran
        </a>
        <a href="{{ route('admin.produk.index') }}" class="block px-4 py-2.5 rounded hover:bg-indigo-800 {{ request()->routeIs('admin.produk.*') ? 'bg-indigo-800 font-semibold' : '' }}">
            👗 Kelola Data Busana
        </a>
        <a href="{{ route('admin.pelanggan.index') }}" class="block px-4 py-2.5 rounded hover:bg-indigo-800 {{ request()->routeIs('admin.pelanggan.*') ? 'bg-indigo-800 font-semibold' : '' }}">
            👥 Kelola Data Pelanggan
        </a>
    </nav>
</aside>