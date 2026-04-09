<!-- Navbar Component - Premium Unified untuk semua halaman -->
<nav class="sticky top-0 z-50 shadow-xl border-b border-opacity-10
    @if(auth()->check() && auth()->user()->isAdmin())
        bg-gradient-to-r from-slate-800 via-slate-700 to-slate-900 border-slate-600
    @elseif(auth()->check() && auth()->user()->isSeller())
        bg-gradient-to-r from-amber-500 via-amber-600 to-amber-700 border-amber-300
    @else
        bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 border-blue-300
    @endif">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo & Brand - Premium Styling -->
            <div class="flex-shrink-0 flex items-center space-x-3">
                <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isSeller() ? route('seller.dashboard') : route('dashboard'))) : route('landing') }}" class="flex items-center space-x-2 hover:opacity-90 transition-opacity duration-300">
                    <span class="text-3xl font-bold
                        @if(auth()->check() && auth()->user()->isAdmin())
                            bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent
                        @elseif(auth()->check() && auth()->user()->isSeller())
                            bg-gradient-to-r from-yellow-100 to-orange-100 bg-clip-text text-transparent
                        @else
                            text-white
                        @endif">
                        📚
                    </span>
                    <div class="hidden sm:flex flex-col">
                        <span class="text-xl font-bold text-white leading-tight">Brun Pedia</span>
                        <span class="text-xs font-semibold opacity-80
                            @if(auth()->check() && auth()->user()->isAdmin())
                                text-purple-200
                            @elseif(auth()->check() && auth()->user()->isSeller())
                                text-yellow-100
                            @else
                                text-blue-100
                            @endif">
                            @if(auth()->check() && auth()->user()->isAdmin())
                                Admin Panel
                            @elseif(auth()->check() && auth()->user()->isSeller())
                                Seller Hub
                            @else
                                Bookstore
                            @endif
                        </span>
                    </div>
                </a>
            </div>

            <!-- Desktop Nav Links (tersembunyi jika authenticated dengan sidebar) -->
            @if(!auth()->check() || (auth()->check() && request()->routeIs('katalog*', 'books*')))
            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ route('landing') }}" class="text-white hover:text-blue-100 transition {{ request()->routeIs('landing') ? 'font-bold text-blue-100' : '' }}">
                    🏠 Home
                </a>
                <a href="{{ route('katalog.index') }}" class="text-white hover:text-blue-100 transition {{ request()->routeIs('katalog*', 'books*') ? 'font-bold text-blue-100' : '' }}">
                    📚 Katalog
                </a>
                <a href="{{ route('about') }}" class="text-white hover:text-blue-100 transition {{ request()->routeIs('about') ? 'font-bold text-blue-100' : '' }}">
                    ℹ️ Tentang
                </a>
                <a href="{{ route('contact') }}" class="text-white hover:text-blue-100 transition {{ request()->routeIs('contact') ? 'font-bold text-blue-100' : '' }}">
                    📞 Kontak
                </a>
            </div>
            @endif

            <!-- Search Form (untuk public pages) -->
            @if(!auth()->check() || (auth()->check() && request()->routeIs('katalog*', 'books*')))
            <div class="hidden md:flex flex-1 mx-4 md:mx-8 max-w-xs">
                <form action="{{ route('katalog.index') }}" method="GET" class="w-full relative">
                    <input
                        type="text"
                        name="search"
                        placeholder="Cari buku..."
                        value="{{ request('search') }}"
                        class="w-full px-4 py-2 rounded-lg border-0 focus:outline-none focus:ring-2 focus:ring-blue-300 text-sm"
                    >
                    <button type="submit" class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600">
                        🔍
                    </button>
                </form>
            </div>
            @endif

            <!-- Right Side Menu - Premium Styling -->
            <div class="flex items-center space-x-2 sm:space-x-4">
                @auth
                    <!-- Cart Icon (hanya untuk regular user) - Enhanced -->
                    @if(auth()->user()->isRegularUser())
                        @php
                            $cartCount = auth()->user()->cartItems()->count();
                            $hasPendingOrder = auth()->user()->orders()->where('status', 'pending')->exists();
                        @endphp

                        @if($cartCount > 0)
                            <a href="{{ route('cart.index') }}" class="text-white hover:text-blue-100 transition relative group" title="Keranjang Belanja">
                                <span class="text-2xl transform group-hover:scale-110 transition-transform duration-200">🛒</span>
                                <span class="absolute -top-2 -right-3 bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs rounded-full w-6 h-6 flex items-center justify-center font-bold animate-pulse shadow-lg">
                                    {{ $cartCount > 99 ? '99+' : $cartCount }}
                                </span>
                                <span class="absolute -bottom-10 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white text-xs px-3 py-2 rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition pointer-events-none font-semibold shadow-lg">
                                    {{ $cartCount }} item dalam keranjang
                                </span>
                            </a>
                        @elseif($hasPendingOrder)
                            <a href="{{ route('orders.index') }}" class="text-white hover:text-blue-100 transition relative group" title="Pesanan Selesai">
                                <span class="text-2xl transform group-hover:scale-110 transition-transform duration-200 text-green-300">✔️</span>
                                <span class="absolute -bottom-10 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white text-xs px-3 py-2 rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition pointer-events-none font-semibold shadow-lg">
                                    Checkout selesai — Lihat Pesanan
                                </span>
                            </a>
                        @else
                            <a href="{{ route('cart.index') }}" class="text-white hover:text-blue-100 transition relative group" title="Keranjang Belanja">
                                <span class="text-2xl transform group-hover:scale-110 transition-transform duration-200">🛒</span>
                                <span class="absolute -bottom-10 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white text-xs px-3 py-2 rounded-lg whitespace-nowrap opacity-0 group-hover:opacity-100 transition pointer-events-none font-semibold shadow-lg">
                                    Keranjang kosong
                                </span>
                            </a>
                        @endif
                    @endif

                    <!-- Notification Bell (untuk admin) -->
                    @if(auth()->user()->isAdmin())
                    <button class="text-white hover:text-purple-200 transition relative group" title="Notifikasi">
                        <span class="text-2xl transform group-hover:scale-110 transition-transform duration-200">🔔</span>
                        <span class="absolute -top-2 -right-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold animate-bounce shadow-lg">3</span>
                    </button>
                    @endif

                    <!-- User Menu Dropdown - Premium Enhanced -->
                    <div class="relative group">
                        <button class="text-white hover:text-opacity-90 transition flex items-center space-x-2 px-3 sm:px-4 py-2 rounded-lg hover:bg-opacity-20 hover:bg-white focus:outline-none font-medium" title="Menu Pengguna">
                            <span class="text-lg
                                @if(auth()->user()->isAdmin())
                                    bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent
                                @elseif(auth()->user()->isSeller())
                                    text-yellow-100
                                @endif">
                                @if(auth()->user()->isAdmin())
                                    👑
                                @elseif(auth()->user()->isSeller())
                                    🏪
                                @else
                                    👤
                                @endif
                            </span>
                            <span class="text-sm hidden sm:inline max-w-xs truncate">{{ auth()->user()->name }}</span>
                            <span class="text-xs transform group-hover:rotate-180 transition-transform duration-300">▼</span>
                        </button>

                        <!-- Dropdown Menu - Premium Styling -->
                        <div class="hidden group-hover:block absolute right-0 top-full mt-2 w-64 rounded-xl shadow-2xl z-50 transform origin-top-right transition-all duration-200 overflow-hidden">
                            <!-- User Info Header - Gradient Background -->
                            <div class="px-4 py-4 
                                @if(auth()->user()->isAdmin())
                                    bg-gradient-to-b from-slate-700 to-slate-800
                                @elseif(auth()->user()->isSeller())
                                    bg-gradient-to-b from-amber-500 to-amber-600
                                @else
                                    bg-gradient-to-b from-blue-500 to-blue-600
                                @endif text-white">
                                <div class="flex items-center space-x-3 mb-3">
                                    <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center text-lg font-bold">
                                        @if(auth()->user()->isAdmin())
                                            👑
                                        @elseif(auth()->user()->isSeller())
                                            🏪
                                        @else
                                            👤
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-bold text-sm">{{ auth()->user()->name }}</p>
                                        <p class="text-xs opacity-80">{{ auth()->user()->email }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2 pt-3 border-t border-white border-opacity-20">
                                    <span class="inline-block px-3 py-1 bg-white bg-opacity-90 
                                        @if(auth()->user()->isAdmin())
                                            text-slate-700
                                        @elseif(auth()->user()->isSeller())
                                            text-amber-700
                                        @else
                                            text-blue-700
                                        @endif rounded-full text-xs font-bold">
                                        @if(auth()->user()->isAdmin())
                                            👑 Administrator
                                        @elseif(auth()->user()->isSeller())
                                            👑 Penjual Terverifikasi
                                        @else
                                            👤 Pembeli
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <!-- Menu Items by Role - Premium Styling -->
                            <div class="py-2">
                                @if(auth()->user()->isRegularUser())
                                    <!-- Regular User Menu -->
                                    <a href="{{ route('dashboard') }}" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-blue-500">
                                        <span class="text-base mr-2">📊</span> Dashboard Pembeli
                                    </a>
                                    <a href="{{ route('katalog.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-blue-500">
                                        <span class="text-base mr-2">📚</span> Belanja Buku
                                    </a>
                                    <a href="{{ route('cart.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-blue-500">
                                        <span class="text-base mr-2">🛒</span> Keranjang
                                    </a>
                                    <a href="{{ route('wishlist.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-blue-500">
                                        <span class="text-base mr-2">❤️</span> Wishlist
                                    </a>
                                    <div class="border-t border-gray-100 my-2"></div>
                                    <a href="{{ route('orders.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-blue-500">
                                        <span class="text-base mr-2">📦</span> Riwayat Pesanan
                                    </a>
                                    <a href="{{ route('profile.index') }}" class="block px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-blue-500">
                                        <span class="text-base mr-2">⚙️</span> Profil Saya
                                    </a>
                                @elseif(auth()->user()->isSeller())
                                    <!-- Seller Menu -->
                                    <a href="{{ route('seller.dashboard') }}" class="block px-4 py-3 text-amber-900 hover:bg-amber-100 hover:text-amber-800 text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-amber-600">
                                        <span class="text-base mr-2">📊</span> Dashboard Penjual
                                    </a>
                                    <a href="{{ route('seller.books.index') }}" class="block px-4 py-3 text-amber-900 hover:bg-amber-100 hover:text-amber-800 text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-amber-600">
                                        <span class="text-base mr-2">📚</span> Kelola Buku
                                    </a>
                                    <div class="border-t border-amber-200 my-2"></div>
                                    <a href="{{ route('seller.orders.index') }}" class="block px-4 py-3 text-amber-900 hover:bg-amber-100 hover:text-amber-800 text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-amber-600">
                                        <span class="text-base mr-2">📦</span> Pesanan Masuk
                                    </a>
                                    <a href="{{ route('seller.reports.index') }}" class="block px-4 py-3 text-amber-900 hover:bg-amber-100 hover:text-amber-800 text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-amber-600">
                                        <span class="text-base mr-2">📈</span> Laporan Penjualan
                                    </a>
                                    <a href="{{ route('seller.profile.index') }}" class="block px-4 py-3 text-amber-900 hover:bg-amber-100 hover:text-amber-800 text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-amber-600">
                                        <span class="text-base mr-2">🏪</span> Profil Toko
                                    </a>
                                @elseif(auth()->user()->isAdmin())
                                    <!-- Admin Menu - Exclusive Premium Styling -->
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 text-slate-100 hover:bg-purple-500 hover:text-white text-sm font-bold hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-purple-300 bg-slate-700 bg-opacity-30">
                                        <span class="text-base mr-2">🛠️</span> Admin Dashboard
                                    </a>
                                    <div class="px-4 py-3 space-y-1">
                                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wide mb-2">User Management</p>
                                        <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 text-slate-100 hover:bg-purple-600 hover:text-white text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-purple-300 rounded">
                                            <span class="text-base mr-2">👥</span> Kelola User
                                        </a>
                                        <a href="{{ route('admin.sellers.index') }}" class="block px-4 py-2 text-slate-100 hover:bg-purple-600 hover:text-white text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-purple-300 rounded">
                                            <span class="text-base mr-2">👑</span> Kelola Penjual
                                        </a>
                                    </div>
                                    <div class="px-4 py-3 space-y-1">
                                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wide mb-2">Content Management</p>
                                        <a href="{{ route('admin.books.index') }}" class="block px-4 py-2 text-slate-100 hover:bg-purple-600 hover:text-white text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-purple-300 rounded">
                                            <span class="text-base mr-2">📚</span> Kelola Buku
                                        </a>
                                    </div>
                                    <div class="px-4 py-3 space-y-1">
                                        <a href="{{ route('admin.orders.index') }}" class="block px-4 py-2 text-slate-100 hover:bg-purple-600 hover:text-white text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-purple-300 rounded">
                                            <span class="text-base mr-2">💳</span> Transaksi
                                        </a>
                                        <a href="{{ route('admin.reports.index') }}" class="block px-4 py-2 text-slate-100 hover:bg-purple-600 hover:text-white text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-purple-300 rounded">
                                            <span class="text-base mr-2">📈</span> Analytics
                                        </a>
                                        <a href="{{ route('admin.settings.index') }}" class="block px-4 py-2 text-slate-100 hover:bg-purple-600 hover:text-white text-sm font-medium hover:translate-x-1 transition-all duration-200 border-l-4 border-transparent hover:border-purple-300 rounded">
                                            <span class="text-base mr-2">⚙️</span> Pengaturan Sistem
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <!-- Logout Button - Premium Style with Spacing -->
                            <div class="border-t 
                                @if(auth()->user()->isAdmin())
                                    border-slate-300
                                @elseif(auth()->user()->isSeller()) 
                                    border-amber-200
                                @else
                                    border-gray-100
                                @endif bg-opacity-5
                                @if(auth()->user()->isAdmin())
                                    bg-slate-700
                                @elseif(auth()->user()->isSeller())
                                    bg-amber-500
                                @else
                                    bg-gray-50
                                @endif pt-4 pb-2 mt-2">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-3 
                                        @if(auth()->user()->isAdmin())
                                            text-pink-300 hover:text-white hover:bg-red-600
                                        @elseif(auth()->user()->isSeller())
                                            text-amber-900 hover:text-white hover:bg-red-600
                                        @else
                                            text-red-600 hover:text-white hover:bg-red-600
                                        @endif font-semibold text-sm transition-all duration-200 rounded-b-xl">
                                        🚪 Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Guest Links - Premium Styling -->
                    <a href="{{ route('login') }}" class="text-white hover:text-blue-100 transition text-sm px-4 py-2 rounded-lg hover:bg-white hover:bg-opacity-10 font-semibold transform hover:scale-105 duration-200">
                        🔓 Login
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-white text-blue-600 rounded-lg hover:bg-blue-50 transition text-sm font-bold shadow-md hover:shadow-lg transform hover:scale-105 duration-200">
                        ✨ Register
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
