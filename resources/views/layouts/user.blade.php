<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Brun Pedia')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navbar Unified (sticky di paling atas, z-50) -->
    <nav class="sticky top-0 z-50">
        @include('components.navbar')
    </nav>

    @if(auth()->check())
        <!-- Layout dengan Navbar + Sidebar -->
        <div class="flex min-h-screen">
            <!-- Sidebar Wrapper dengan positioning yang tepat -->
            <aside class="sidebar-wrapper w-64 flex-shrink-0 h-screen overflow-y-auto">
                @if(auth()->user()->isRegularUser())
                    @include('components.sidebar-user-clean')
                @elseif(auth()->user()->isSeller())
                    @include('components.sidebar-seller-clean')
                @elseif(auth()->user()->isAdmin())
                    @include('components.sidebar-admin-clean')
                @endif
            </aside>

            <!-- Main Content with sidebar layout -->
            <main class="flex-1 w-full">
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
                    <p>&copy; 2026 Brun Pedia. All rights reserved.</p>
                </footer>
            </main>
        </div>
    @else
        <!-- Layout untuk Guest (tanpa sidebar) -->
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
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
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-4 rounded-lg flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">⚠️</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.style.display='none'" class="text-red-700 hover:text-red-900 font-bold">×</button>
                </div>
            </div>
        @endif

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @yield('content')
        </div>

        <!-- Footer -->
        @include('components.footer')
    @endif

    @yield('scripts')
</body>
</html>
