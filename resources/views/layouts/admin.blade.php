<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Brun Pedia')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Sidebar Fixed Positioning for Admin */
        aside.admin-sidebar {
            position: fixed !important;
            top: 64px !important;
            left: 0 !important;
            width: 256px !important;
            height: calc(100vh - 64px) !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            z-index: 40 !important;
            display: flex !important;
            flex-direction: column !important;
        }
        
        /* Smooth scrollbar styling */
        aside.admin-sidebar::-webkit-scrollbar {
            width: 8px;
        }
        
        aside.admin-sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }
        
        aside.admin-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.25);
            border-radius: 4px;
        }
        
        aside.admin-sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.4);
        }
        
        /* Prevent body scroll when sidebar is visible */
        @media (min-width: 768px) {
            body {
                overflow-y: auto;
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar Premium (sticky di paling atas, z-50) -->
    <nav class="sticky top-0 z-50 shadow-xl border-b border-opacity-10
        @if(auth()->check() && auth()->user()->isAdmin())
            bg-gradient-to-r from-slate-800 via-slate-700 to-slate-900 border-slate-600
        @else
            bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 border-blue-300
        @endif">
        @include('components.navbar')
    </nav>

    <!-- Admin Layout dengan Sidebar -->
    <div class="flex">
        <!-- Sidebar Admin dengan class override -->
        <aside class="admin-sidebar w-64 bg-slate-900 text-white shadow-lg overflow-y-auto">
            <!-- Logo -->
            <div class="p-6 border-b border-slate-700">
                <h1 class="text-2xl font-bold flex items-center space-x-2">
                    <span class="bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">🛠️</span>
                    <span>Admin</span>
                </h1>
                <p class="text-slate-400 text-sm mt-2">Brun Pedia Management</p>
            </div>

            <!-- Navigation -->
            <nav class="mt-8">
                <ul class="space-y-2 px-4">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('admin.dashboard*') ? 'bg-purple-600 text-white' : 'text-slate-300' }}">
                            <span class="text-xl mr-3">📊</span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('admin.users*') ? 'bg-purple-600 text-white' : 'text-slate-300' }}">
                            <span class="text-xl mr-3">👥</span>
                            <span>Kelola User</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.sellers.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('admin.sellers*') ? 'bg-purple-600 text-white' : 'text-slate-300' }}">
                            <span class="text-xl mr-3">👑</span>
                            <span>Kelola Penjual</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.books.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('admin.books*') ? 'bg-purple-600 text-white' : 'text-slate-300' }}">
                            <span class="text-xl mr-3">📚</span>
                            <span>Kelola Buku</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.orders.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('admin.orders*') ? 'bg-purple-600 text-white' : 'text-slate-300' }}">
                            <span class="text-xl mr-3">💳</span>
                            <span>Transaksi</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.reports.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('admin.reports*') ? 'bg-purple-600 text-white' : 'text-slate-300' }}">
                            <span class="text-xl mr-3">📈</span>
                            <span>Analytics</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.settings.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-slate-800 transition {{ request()->routeIs('admin.settings*') ? 'bg-purple-600 text-white' : 'text-slate-300' }}">
                            <span class="text-xl mr-3">⚙️</span>
                            <span>Pengaturan</span>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Logout Button -->
            <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-700 bg-slate-800">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center px-4 py-3 rounded-lg text-pink-300 hover:text-white hover:bg-red-600 transition font-semibold text-sm">
                        <span class="text-xl mr-2">🚪</span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="ml-64 w-full">
            <!-- Top Bar - Transparent & Minimal -->
            <div class="bg-gradient-to-b from-white/30 to-transparent sticky top-0 z-20 backdrop-blur-sm">
                <div class="px-6 py-3 flex justify-between items-center border-b border-white/10">
                    <h2 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                    <div class="flex items-center space-x-4">
                        <p class="text-gray-600 text-sm">{{ auth()->user()->name }}</p>
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mx-4 sm:mx-6 lg:mx-8 mt-6">
                    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-4 rounded-lg flex items-center justify-between">
                        <div class="flex items-center">
                            <span class="text-2xl mr-3">✅</span>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button onclick="this.parentElement.style.display='none'" class="text-green-700 hover:text-green-900 font-bold">×</button>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mx-4 sm:mx-6 lg:mx-8 mt-6">
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-4 rounded-lg flex items-center justify-between">
                        <div class="flex items-center">
                            <span class="text-2xl mr-3">⚠️</span>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button onclick="this.parentElement.style.display='none'" class="text-red-700 hover:text-red-900 font-bold">×</button>
                    </div>
                </div>
            @endif

            <!-- Content -->
            <div class="p-4 sm:p-6 lg:p-8 max-w-7xl mx-auto">
                @yield('content')
            </div>

            <!-- Footer -->
            <footer class="bg-gray-800 text-white text-center py-6 mt-12">
                <p>&copy; 2026 Brun Pedia Admin Panel. All rights reserved.</p>
            </footer>
        </main>
    </div>

    @yield('scripts')
</body>
</html>
