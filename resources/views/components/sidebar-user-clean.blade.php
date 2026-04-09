<!-- SIDEBAR - USER/PEMBELI (CLEAN - positioning handled by wrapper) -->
<div class="w-64 bg-gray-900 text-white shadow-lg overflow-y-auto flex flex-col h-full">
    <!-- Logo -->
    <div class="p-6 border-b border-gray-800 flex-shrink-0">
        <a href="{{ route('landing') }}" class="text-2xl font-bold flex items-center space-x-2 hover:opacity-90">
            <span>📚</span>
            <span>Brun Pedia</span>
        </a>
        <p class="text-gray-400 text-xs mt-2">{{ auth()->user()->name }}</p>
    </div>

    <!-- Navigation -->
    <nav class="mt-8 flex-1 overflow-y-auto">
        <ul class="space-y-2 px-4 pb-8">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">📊</span>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Katalog -->
            <li>
                <a href="{{ route('katalog.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('katalog*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">📚</span>
                    <span>Katalog</span>
                </a>
            </li>

            <!-- Keranjang -->
            <li>
                @php
                    $cartCount = auth()->user()->cartItems()->count();
                    $hasPendingOrder = auth()->user()->orders()->where('status', 'pending')->exists();
                @endphp
                @if($cartCount > 0)
                    <a href="{{ route('cart.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('cart*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
                        <span class="text-xl mr-3">🛒</span>
                        <span>Keranjang</span>
                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-1">{{ $cartCount }}</span>
                    </a>
                @elseif($hasPendingOrder)
                    <a href="{{ route('orders.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition text-gray-300">
                        <span class="text-xl mr-3 text-green-300">✔️</span>
                        <span>Pesanan Selesai</span>
                    </a>
                @else
                    <a href="{{ route('cart.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('cart*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
                        <span class="text-xl mr-3">🛒</span>
                        <span>Keranjang</span>
                    </a>
                @endif
            </li>

            <!-- Wishlist -->
            <li>
                <a href="{{ route('wishlist.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('wishlist*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">❤️</span>
                    <span>Wishlist</span>
                </a>
            </li>

            <!-- Pesanan -->
            <li>
                <a href="{{ route('orders.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('orders*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">📦</span>
                    <span>Pesanan</span>
                </a>
            </li>

            <!-- Profil -->
            <li>
                <a href="{{ route('profile.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('profile*') ? 'bg-blue-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">👤</span>
                    <span>Profil</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Logout -->
    <div class="p-4 border-t border-gray-800 flex-shrink-0">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center px-4 py-3 rounded-lg text-red-400 hover:bg-gray-800 transition">
                <span class="text-xl mr-3">🚪</span>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>
