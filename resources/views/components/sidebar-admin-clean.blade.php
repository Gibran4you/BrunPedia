<!-- SIDEBAR - ADMIN (CLEAN - positioning handled by wrapper) -->
<div class="w-64 bg-gray-900 text-white shadow-lg overflow-y-auto flex flex-col h-full">
    <!-- Logo -->
    <div class="p-6 border-b border-gray-800 flex-shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold flex items-center space-x-2 hover:opacity-90">
            <span>🛠️</span>
            <span>Admin Hub</span>
        </a>
        <p class="text-gray-400 text-xs mt-2">{{ auth()->user()->name }}</p>
        <p class="text-red-500 text-xs font-bold mt-1">👑 Administrator</p>
    </div>

    <!-- Navigation -->
    <nav class="mt-8 flex-1 overflow-y-auto">
        <ul class="space-y-2 px-4 pb-8">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('admin.dashboard*') ? 'bg-red-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">📊</span>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- User -->
            <li>
                <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('admin.users*') ? 'bg-red-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">👥</span>
                    <span>User</span>
                </a>
            </li>

            <!-- Penjual -->
            <li>
                <a href="{{ route('admin.sellers.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('admin.sellers*') ? 'bg-red-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">👑</span>
                    <span>Penjual</span>
                </a>
            </li>

            <!-- Buku -->
            <li>
                <a href="{{ route('admin.books.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('admin.books*') ? 'bg-red-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">📚</span>
                    <span>Buku</span>
                </a>
            </li>

            <!-- Transaksi -->
            <li>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('admin.orders*') ? 'bg-red-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">💳</span>
                    <span>Transaksi</span>
                </a>
            </li>

            <!-- Laporan -->
            <li>
                <a href="{{ route('admin.reports.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('admin.reports*') ? 'bg-red-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">📈</span>
                    <span>Laporan</span>
                </a>
            </li>

            <!-- Setting -->
            <li>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-gray-800 transition {{ request()->routeIs('admin.settings*') ? 'bg-red-600 text-white' : 'text-gray-300' }}">
                    <span class="text-xl mr-3">⚙️</span>
                    <span>Setting</span>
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
