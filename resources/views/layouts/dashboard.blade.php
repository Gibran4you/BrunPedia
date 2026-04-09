<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Brun Pedia - Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* Sidebar Fixed Positioning */
        aside.dashboard-sidebar {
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
        aside.dashboard-sidebar::-webkit-scrollbar {
            width: 8px;
        }
        
        aside.dashboard-sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }
        
        aside.dashboard-sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 4px;
        }
        
        aside.dashboard-sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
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
        @elseif(auth()->check() && auth()->user()->isSeller())
            bg-gradient-to-r from-amber-500 via-amber-600 to-amber-700 border-amber-300
        @else
            bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700 border-blue-300
        @endif">
        @include('components.navbar')
    </nav>

    <!-- Dashboard Layout dengan Sidebar -->
    <div class="flex">
        <!-- Sidebar dengan class override untuk positioning -->
        <aside class="dashboard-sidebar">
            @if(auth()->user()->isRegularUser())
                @include('components.sidebar-user-clean')
            @elseif(auth()->user()->isSeller())
                @include('components.sidebar-seller-clean')
            @elseif(auth()->user()->isAdmin())
                @include('components.sidebar-admin-clean')
            @endif
        </aside>

        <!-- Main Content -->
        <main class="ml-64 w-full">
            <!-- Top Bar - Transparent & Minimal -->
            <div class="bg-gradient-to-b from-white/30 to-transparent sticky top-0 z-20 backdrop-blur-sm">
                <div class="px-8 py-3 flex justify-between items-center border-b border-white/10">
                    <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    <div class="text-gray-600 text-sm">
                        <span>{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mx-8 mt-6">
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
            <div class="mx-8 mt-6">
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
        <div class="p-8">
            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white text-center py-6 mt-12">
            <p>&copy; 2026 Brun Pedia. All rights reserved.</p>
        </footer>
    </main>

    <script>
        // Global notification system
        function showNotification(message, type = 'success', duration = 3000) {
            const colors = {
                success: 'bg-green-50 border-green-200 text-green-700',
                error: 'bg-red-50 border-red-200 text-red-700',
                info: 'bg-blue-50 border-blue-200 text-blue-700',
                warning: 'bg-yellow-50 border-yellow-200 text-yellow-700'
            };
            
            const icons = {
                success: '✅',
                error: '⚠️',
                info: 'ℹ️',
                warning: '⚡'
            };

            const notification = document.createElement('div');
            notification.className = `fixed top-24 right-4 p-4 rounded-lg border flex items-center gap-3 shadow-lg z-50 animate-slide-in ${colors[type] || colors.info}`;
            notification.innerHTML = `
                <span class="text-2xl">${icons[type]}</span>
                <span>${message}</span>
                <button onclick="this.parentElement.remove()" class="ml-auto font-bold text-lg">×</button>
            `;
            
            document.body.appendChild(notification);
            
            if (duration > 0) {
                setTimeout(() => notification.remove(), duration);
            }
        }

        // AJAX helper
        async function apiCall(url, method = 'GET', data = null) {
            const options = {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json'
                }
            };

            if (data && (method === 'POST' || method === 'PUT' || method === 'PATCH')) {
                options.body = JSON.stringify(data);
            }

            try {
                const response = await fetch(url, options);
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                return await response.json();
            } catch (error) {
                console.error('API Error:', error);
                throw error;
            }
        }
    </script>

    <style>
        @keyframes slide-in {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        .animate-slide-in {
            animation: slide-in 0.3s ease-out;
        }
    </style>

    @yield('scripts')
</body>
</html>
