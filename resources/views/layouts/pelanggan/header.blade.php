<header class="bg-white border-b sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 md:px-10 h-16 flex items-center justify-between">
        <!-- Logo Brand -->
        <a href="{{ route('pelanggan.index') }}" class="text-xl font-extrabold tracking-tight text-gray-900">
            AZAHRA<span class="text-indigo-600">.</span>
        </a>

        <!-- 4 Menu Navigasi Utama -->
        <nav class="hidden md:flex space-x-8 text-sm font-medium text-gray-700">
            <a href="{{ route('pelanggan.index') }}"
                class="hover:text-indigo-600 {{ !request('kategori') ? 'text-indigo-600 font-bold' : '' }}">Home</a>
            <a href="{{ route('pelanggan.index', ['kategori' => 'Busana Anak']) }}"
                class="hover:text-indigo-600 {{ request('kategori') == 'Busana Anak' ? 'text-indigo-600 font-bold' : '' }}">Busana
                Anak</a>
            <a href="{{ route('pelanggan.index', ['kategori' => 'Busana Wanita Dewasa']) }}"
                class="hover:text-indigo-600 {{ request('kategori') == 'Busana Wanita Dewasa' ? 'text-indigo-600 font-bold' : '' }}">Busana
                Wanita Dewasa</a>
            <a href="{{ route('pelanggan.index', ['kategori' => 'Hijab']) }}"
                class="hover:text-indigo-600 {{ request('kategori') == 'Hijab' ? 'text-indigo-600 font-bold' : '' }}">Hijab</a>
        </nav>

        <!-- Ikon Wishlist, Keranjang, dan Profil Orang -->
        <div class="flex items-center space-x-5 text-gray-700">
            <!-- Ikon Wishlist (❤️) -->
            <a href="{{ route('wishlist.index') }}" title="Wishlist" class="hover:text-pink-600 transition relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
            </a>

            <!-- Ikon Keranjang (🛒) -->
            <a href="{{ route('cart.index') }}" title="Keranjang Belanja"
                class="hover:text-indigo-600 transition relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </a>

            <!-- Ikon Profil Orang (👤) -->
            @auth
                <div class="flex items-center space-x-3 border-l pl-4">
                    @if (Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                            class="text-xs bg-indigo-600 text-white px-3 py-1.5 rounded font-semibold hover:bg-indigo-700">Dashboard
                            Admin</a>
                    @else
                        <span class="flex items-center space-x-1 text-xs font-semibold text-gray-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>{{ Auth::user()->name }}</span>
                        </span>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="flex items-center m-0">
                        @csrf
                        <button type="submit" class="text-xs text-red-600 font-semibold hover:underline">Logout</button>
                    </form>
                </div>
            @else
                <div class="flex items-center space-x-2 border-l pl-4">
                    @if (request()->routeIs('login'))
                        <a href="{{ route('register') }}" title="Daftar Akun"
                            class="flex items-center space-x-1 hover:text-indigo-600 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                            <span class="text-xs font-semibold">Register</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" title="Login Akun"
                            class="flex items-center space-x-1 hover:text-indigo-600 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span class="text-xs font-semibold">Login</span>
                        </a>
                    @endif
                </div>
            @endauth
        </div>
    </div>
</header>
