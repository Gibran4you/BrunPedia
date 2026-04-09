<!-- SIDEBAR - SELLER/PENJUAL (CLEAN - positioning handled by wrapper) -->
<div class=\"w-64 bg-gray-900 text-white shadow-lg overflow-y-auto flex flex-col h-full\">
    <!-- Logo -->
    <div class="p-6 border-b border-gray-800 flex-shrink-0">
        <a href="{{ route('seller.dashboard') }}" class="text-2xl font-bold flex items-center space-x-2 hover:opacity-90">
            <span>📚</span>
            <span>Seller Hub</span>
        </a>
        <p class="text-gray-400 text-xs mt-2">{{ auth()->user()->name }}</p>
        <p class="text-yellow-500 text-xs font-bold mt-1">👑 Penjual</p>
    </div>

    <!-- Navigation -->
    <nav class="mt-8 flex-1 overflow-y-auto">
        <ul class="space-y-2 px-4 pb-8">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('seller.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('seller.dashboard') ? 'bg-yellow-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">📊</span>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Kelola Buku -->
            <li>
                <a href="{{ route('seller.books.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('seller.books*') ? 'bg-yellow-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">📚</span>
                    <span>Kelola Buku</span>
                </a>
            </li>

            <!-- Pesanan -->
            <li>
                <a href="{{ route('seller.orders.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('seller.orders*') ? 'bg-yellow-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">📦</span>
                    <span>Pesanan</span>
                </a>
            </li>

            <!-- Laporan -->
            <li>
                <a href="{{ route('seller.reports.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('seller.reports*') ? 'bg-yellow-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">📈</span>
                    <span>Laporan</span>
                </a>
            </li>

            <!-- Profil -->
            <li>
                <a href="{{ route('seller.profile.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('seller.profile*') ? 'bg-yellow-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">👤</span>
                    <span>Profil</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Logout -->
    <div class=\"p-4 border-t border-gray-800 flex-shrink-0\">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center px-4 py-3 rounded-lg text-red-400 hover:bg-gray-800 transition">
                <span class="text-xl mr-3">🚪</span>
                <span>Logout</span>
            </button>
        </form>
    </div>
</div>
