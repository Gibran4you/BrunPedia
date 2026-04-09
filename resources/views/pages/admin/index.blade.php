@extends('layouts.dashboard')

@section('title', 'Admin Dashboard - Brun Pedia')

@section('page-title', '🛠️ Admin Dashboard')

@section('content')
    <!-- Hero Summary -->
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-700 text-white rounded-3xl p-8 shadow-xl mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="max-w-3xl">
                <p class="text-sm uppercase tracking-[0.35em] text-slate-400 mb-3">Admin Brun Pedia</p>
                <h1 class="text-3xl lg:text-4xl font-bold">Halo, {{ auth()->user()->name }}!</h1>
                <p class="mt-3 text-slate-300 leading-7">Pantau statistik toko secara cepat, cek pesanan terbaru, dan kelola buku atau pengguna langsung dari dashboard admin.</p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 w-full lg:w-auto">
                <div class="bg-white/10 rounded-3xl p-4 text-center">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-300">Buku</p>
                    <p class="mt-3 text-2xl font-bold">{{ $totalBooks }}</p>
                </div>
                <div class="bg-white/10 rounded-3xl p-4 text-center">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-300">Kategori</p>
                    <p class="mt-3 text-2xl font-bold">{{ $totalCategories }}</p>
                </div>
                <div class="bg-white/10 rounded-3xl p-4 text-center">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-300">Order</p>
                    <p class="mt-3 text-2xl font-bold">{{ $totalOrders }}</p>
                </div>
                <div class="bg-white/10 rounded-3xl p-4 text-center">
                    <p class="text-xs uppercase tracking-[0.3em] text-slate-300">User</p>
                    <p class="mt-3 text-2xl font-bold">{{ $totalUsers }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications/Bell Section -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($notifications as $notification)
            <div class="rounded-xl border-l-4 p-4 shadow-sm
                @if($notification['type'] === 'warning')
                    bg-yellow-50 border-yellow-400 text-yellow-800
                @elseif($notification['type'] === 'info')
                    bg-blue-50 border-blue-400 text-blue-800
                @else
                    bg-green-50 border-green-400 text-green-800
                @endif
            ">
                <div class="flex items-start gap-4">
                    <span class="text-2xl">{{ $notification['icon'] }}</span>
                    <div class="flex-1">
                        <p class="font-semibold">{{ $notification['message'] }}</p>
                        <a href="{{ $notification['link'] }}" class="text-xs mt-2 inline-block font-bold opacity-75 hover:opacity-100">
                            Lihat detail →
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8 mt-8">\n
        <!-- Total Buku -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Total Buku</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $totalBooks }}</p>
                </div>
                <div class="text-4xl opacity-30">📚</div>
            </div>
        </div>

        <!-- Total Kategori -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Kategori</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $totalCategories }}</p>
                </div>
                <div class="text-4xl opacity-30">🏷️</div>
            </div>
        </div>

        <!-- Total Order -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Total Order</p>
                    <p class="text-3xl font-bold text-green-600">{{ $totalOrders }}</p>
                </div>
                <div class="text-4xl opacity-30">📦</div>
            </div>
        </div>

        <!-- Total User -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Total User</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $totalUsers }}</p>
                </div>
                <div class="text-4xl opacity-30">👥</div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm mb-1">Revenue</p>
                    <p class="text-2xl font-bold text-red-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="text-4xl opacity-30">💰</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Orders -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">📦 Pesanan Terbaru</h2>
            </div>

            @if($recentOrders->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Order ID</th>
                                <th class="px-4 py-3 text-left font-semibold">User</th>
                                <th class="px-4 py-3 text-left font-semibold">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($recentOrders as $order)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-mono text-gray-600">#{{ $order->id }}</td>
                                    <td class="px-4 py-3">{{ $order->user->name }}</td>
                                    <td class="px-4 py-3 font-bold">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-6 text-center text-gray-500">
                    <p>Belum ada pesanan</p>
                </div>
            @endif

            <div class="p-4 border-t border-gray-200">
                <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold text-sm">
                    Lihat Semua Pesanan →
                </a>
            </div>
        </div>

        <!-- Low Stock Books -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">⚠️ Stok Terbatas</h2>
            </div>

            @if($lowStockBooks->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach($lowStockBooks as $book)
                        <div class="p-4 hover:bg-gray-50">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $book->title }}</p>
                                    <p class="text-sm text-gray-600">{{ $book->author }}</p>
                                </div>
                                <span class="inline-block px-3 py-1 bg-red-100 text-red-800 text-sm rounded-full font-bold">
                                    {{ $book->stock }} stok
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center text-gray-500">
                    <p>Semua stok aman</p>
                </div>
            @endif

            <div class="p-4 border-t border-gray-200">
                <a href="{{ route('admin.books.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold text-sm">
                    Kelola Buku →
                </a>
            </div>
        </div>
    </div>

    <!-- Sales Chart & Pending Orders -->
    <div class="grid grid-cols-1 xxl:grid-cols-3 gap-6 mt-8">
        <!-- Sales Chart -->
        <div class="xxl:col-span-2 bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">📊 Grafik Penjualan 12 Bulan</h2>
                <p class="text-sm text-gray-500 mt-1">Total revenue per bulan</p>
            </div>
            <div class="p-6">
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">💳 Order Pending</h2>
                    <p class="text-sm text-gray-500 mt-1">Belum dibayar</p>
                </div>
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-red-100 text-red-700 font-bold text-lg">
                    {{ $pendingOrdersCount }}
                </span>
            </div>

            @if($pendingOrders->count() > 0)
                <div class="divide-y divide-gray-200 max-h-96 overflow-y-auto">
                    @foreach($pendingOrders as $order)
                        <a href="{{ route('admin.orders.index') }}" class="p-4 hover:bg-red-50 transition block">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-gray-900 truncate">Order #{{ $order->id }}</p>
                                    <p class="text-xs text-gray-500">{{ $order->user->name }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                    <p class="text-xs text-red-600 font-semibold">Pending</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center text-gray-500">
                    <p class="text-sm">✅ Semua order sudah dibayar</p>
                </div>
            @endif

            <div class="p-4 border-t border-gray-200">
                <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold text-sm">
                    Lihat Semua Order →
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xxl:grid-cols-3 gap-6 mt-8">\n
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">🏷️ Kategori Terpopuler</h2>
                <p class="text-sm text-gray-500 mt-1">Kategori dengan jumlah buku terbanyak</p>
            </div>
            <div class="p-6 space-y-4">
                @foreach($topCategories as $category)
                    <div class="flex items-center justify-between gap-4 bg-slate-50 rounded-2xl p-4">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $category->name }}</p>
                            <p class="text-sm text-gray-500">{{ $category->books_count }} buku</p>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-blue-100 text-blue-700 px-3 py-1 text-sm font-semibold">Top</span>
                    </div>
                @endforeach
                @if($topCategories->isEmpty())
                    <p class="text-sm text-gray-500">Belum ada kategori yang mencukupi.</p>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">👤 Pengguna Terbaru</h2>
                <p class="text-sm text-gray-500 mt-1">5 user terbaru yang bergabung</p>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($latestUsers as $user)
                    <div class="p-4 hover:bg-gray-50 transition">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                            </div>
                            <span class="text-xs uppercase tracking-[0.25em] text-slate-500">{{ $user->created_at->format('d M') }}</span>
                        </div>
                    </div>
                @endforeach
                @if($latestUsers->isEmpty())
                    <div class="p-6 text-gray-500 text-sm text-center">Belum ada user baru.</div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-xl font-bold text-gray-900">✨ Ringkasan Cepat</h2>
            </div>
            <div class="p-6 space-y-4">
                <div class="rounded-3xl bg-blue-50 p-5">
                    <p class="text-sm text-blue-700">Total Revenue</p>
                    <p class="mt-2 text-2xl font-bold text-blue-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-3xl bg-green-50 p-5">
                    <p class="text-sm text-green-700">Buku stok rendah</p>
                    <p class="mt-2 text-2xl font-bold text-green-900">{{ $lowStockBooks->count() }}</p>
                </div>
                <div class="rounded-3xl bg-purple-50 p-5">
                    <p class="text-sm text-purple-700">Kategori tersedia</p>
                    <p class="mt-2 text-2xl font-bold text-purple-900">{{ $totalCategories }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('admin.books.index') }}" class="bg-blue-50 border-2 border-blue-200 rounded-lg p-6 hover:bg-blue-100 transition text-center">
            <p class="text-3xl mb-2">📚</p>
            <h3 class="font-bold text-gray-900 mb-1">Manajemen Buku</h3>
            <p class="text-sm text-gray-600">{{ $totalBooks }} buku total</p>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="bg-green-50 border-2 border-green-200 rounded-lg p-6 hover:bg-green-100 transition text-center">
            <p class="text-3xl mb-2">📦</p>
            <h3 class="font-bold text-gray-900 mb-1">Manajemen Order</h3>
            <p class="text-sm text-gray-600">{{ $totalOrders }} pesanan total</p>
        </a>
        <a href="{{ route('admin.users.index') }}" class="bg-purple-50 border-2 border-purple-200 rounded-lg p-6 hover:bg-purple-100 transition text-center">
            <p class="text-3xl mb-2">👥</p>
            <h3 class="font-bold text-gray-900 mb-1">Manajemen User</h3>
            <p class="text-sm text-gray-600">{{ $totalUsers }} user total</p>
        </a>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>
<script>
    // Inisialisasi Sales Chart
    const ctx = document.getElementById('salesChart');
    if (ctx) {
        const monthLabels = {!! json_encode($monthLabels) !!};
        const salesData = {!! json_encode($monthlySalesData) !!};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: monthLabels,
                datasets: [{
                    label: 'Revenue',
                    data: salesData,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: { size: 12, weight: 'bold' },
                            padding: 15,
                            color: '#374151'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)',
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + (value / 1000000).toFixed(0) + 'M';
                            },
                            font: { size: 11 },
                            color: '#6b7280'
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            font: { size: 11 },
                            color: '#6b7280'
                        }
                    }
                }
            }
        });
    }
</script>
@endsection
