@extends('layouts.dashboard')

@section('title', 'Dashboard - Brun Pedia')

@section('page-title', '📊 Dashboard Pembeli')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white rounded-xl p-8 mb-8 shadow-lg">
        <h1 class="text-4xl font-bold mb-2">👋 Selamat Datang, {{ auth()->user()->name }}!</h1>
        <p class="text-indigo-100 text-lg">Kelola pesanan dan keranjang belanja Anda di sini</p>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Total Orders -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all transform hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm mb-2 font-medium">Total Pesanan</p>
                    <p class="text-5xl font-bold">{{ $totalOrders }}</p>
                </div>
                <div class="text-6xl opacity-30">📦</div>
            </div>
            <div class="mt-4 pt-4 border-t border-blue-400">
                <p class="text-blue-100 text-xs">Lihat riwayat pesanan Anda</p>
            </div>
        </div>

        <!-- Total Spent -->
        <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 text-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all transform hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-sm mb-2 font-medium">Total Pengeluaran</p>
                    <p class="text-4xl font-bold">Rp {{ number_format($totalSpent, 0, ',', '.') }}</p>
                </div>
                <div class="text-6xl opacity-30">💰</div>
            </div>
            <div class="mt-4 pt-4 border-t border-emerald-400">
                <p class="text-emerald-100 text-xs">Investasi Anda di Buku Pedia</p>
            </div>
        </div>

        <!-- Cart Items -->
        <div class="bg-gradient-to-br from-amber-500 to-orange-600 text-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-all transform hover:scale-105">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-amber-100 text-sm mb-2 font-medium">Item di Keranjang</p>
                    <p class="text-5xl font-bold">{{ $cartCount }}</p>
                </div>
                <div class="text-6xl opacity-30">🛒</div>
            </div>
            @if($cartCount > 0)
                <div class="mt-4 pt-4 border-t border-amber-400">
                    <a href="{{ route('cart.index') }}" class="text-amber-100 hover:text-white font-semibold text-sm transition">
                        Lihat Keranjang →
                    </a>
                </div>
            @else
                <div class="mt-4 pt-4 border-t border-amber-400">
                    <p class="text-amber-100 text-xs">Keranjang kosong, mulai belanja!</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <a href="{{ route('katalog.index') }}" class="group bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-blue-200 rounded-xl p-8 hover:shadow-xl hover:border-blue-400 transition-all duration-300 text-center transform hover:-translate-y-1">
            <p class="text-5xl mb-3 group-hover:scale-125 transition-transform">📚</p>
            <h3 class="font-bold text-gray-900 mb-2 text-lg">Belanja Buku</h3>
            <p class="text-sm text-gray-600">Temukan buku favorit Anda</p>
        </a>
        <a href="{{ route('cart.index') }}" class="group bg-gradient-to-br from-green-50 to-emerald-50 border-2 border-green-200 rounded-xl p-8 hover:shadow-xl hover:border-green-400 transition-all duration-300 text-center transform hover:-translate-y-1">
            <p class="text-5xl mb-3 group-hover:scale-125 transition-transform">🛒</p>
            <h3 class="font-bold text-gray-900 mb-2 text-lg">Keranjang</h3>
            <p class="text-sm text-gray-600">{{ $cartCount }} item menunggu</p>
        </a>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="group bg-gradient-to-br from-purple-50 to-pink-50 border-2 border-purple-200 rounded-xl p-8 hover:shadow-xl hover:border-purple-400 transition-all duration-300 text-center transform hover:-translate-y-1">
                <p class="text-5xl mb-3 group-hover:scale-125 transition-transform">🛠️</p>
                <h3 class="font-bold text-gray-900 mb-2 text-lg">Admin Panel</h3>
                <p class="text-sm text-gray-600">Kelola website Anda</p>
            </a>
        @else
            <a href="{{ route('orders.index') }}" class="group bg-gradient-to-br from-orange-50 to-red-50 border-2 border-orange-200 rounded-xl p-8 hover:shadow-xl hover:border-orange-400 transition-all duration-300 text-center transform hover:-translate-y-1">
                <p class="text-5xl mb-3 group-hover:scale-125 transition-transform">📋</p>
                <h3 class="font-bold text-gray-900 mb-2 text-lg">Riwayat Pesanan</h3>
                <p class="text-sm text-gray-600">Lihat pesanan Anda</p>
            </a>
        @endif
    </div>

    <!-- Order History -->
    <div>
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-gray-900">📦 Riwayat Pesanan Terbaru</h2>
            <p class="text-gray-600 text-sm mt-1">Pantau status pesanan Anda</p>
        </div>

        @if($orders->count() > 0)
            <!-- Recent Orders Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                @foreach($orders as $order)
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border-l-4
                        @if($order->status === 'completed')
                            border-green-500
                        @elseif($order->status === 'pending')
                            border-yellow-500
                        @elseif($order->status === 'cancelled')
                            border-red-500
                        @else
                            border-gray-500
                        @endif
                    ">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <p class="text-xs text-gray-500 font-semibold uppercase tracking-wide">Pesanan #{{ $order->id }}</p>
                                    <p class="text-sm text-gray-600 mt-1">{{ $order->created_at->format('d M Y, H:i') }}</p>
                                </div>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold
                                    @if($order->status === 'completed')
                                        bg-green-100 text-green-800
                                    @elseif($order->status === 'pending')
                                        bg-yellow-100 text-yellow-800
                                    @elseif($order->status === 'cancelled')
                                        bg-red-100 text-red-800
                                    @else
                                        bg-gray-100 text-gray-800
                                    @endif
                                ">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>

                            <div class="flex items-end justify-between pt-4 border-t border-gray-200">
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Total Pembayaran</p>
                                    <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ route('orders.show', $order->id) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold text-sm">
                                    Detail →
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- View All Orders Link -->
            <div class="text-center">
                <a href="{{ route('orders.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:shadow-lg transition font-semibold">
                    Lihat Semua Pesanan 📋
                </a>
            </div>
        @else
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl shadow-md p-12 text-center border-2 border-blue-200">
                <p class="text-5xl mb-4">😔</p>
                <p class="text-2xl font-bold text-gray-900 mb-2">Belum ada pesanan</p>
                <p class="text-gray-600 mb-8">Mulai berbelanja dan buat pesanan pertama Anda sekarang!</p>
                <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-2 px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:shadow-lg transition font-semibold">
                    🛍️ Mulai Belanja
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
