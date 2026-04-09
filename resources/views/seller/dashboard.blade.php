@extends('layouts.dashboard')

@section('title', 'Seller Dashboard - Brun Pedia')

@section('page-title', '📊 Seller Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Total Buku -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm mb-1">Total Buku</p>
                <p class="text-4xl font-bold text-yellow-600">{{ $totalBooks }}</p>
            </div>
            <div class="text-5xl opacity-30">📚</div>
        </div>
    </div>

    <!-- Total Terjual -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm mb-1">Total Terjual</p>
                <p class="text-4xl font-bold text-purple-600">{{ $totalSold }}</p>
            </div>
            <div class="text-5xl opacity-30">📦</div>
        </div>
    </div>

    <!-- Revenue -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm mb-1">Total Revenue</p>
                <p class="text-4xl font-bold text-green-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="text-5xl opacity-30">💰</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <a href="{{ route('seller.books.index') }}" class="bg-yellow-50 border-2 border-yellow-200 rounded-lg p-6 hover:bg-yellow-100 transition text-center">
        <p class="text-4xl mb-2">📚</p>
        <h3 class="font-bold text-gray-900 mb-1">Kelola Buku</h3>
        <p class="text-sm text-gray-600">{{ $totalBooks }} buku sedang dijual</p>
    </a>
    <a href="{{ route('seller.orders.index') }}" class="bg-purple-50 border-2 border-purple-200 rounded-lg p-6 hover:bg-purple-100 transition text-center">
        <p class="text-4xl mb-2">📦</p>
        <h3 class="font-bold text-gray-900 mb-1">Pesanan Masuk</h3>
        <p class="text-sm text-gray-600">Lihat pesanan terbaru</p>
    </a>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-bold text-gray-900 mb-4">📈 Penjualan Hari Ini</h2>
    <p class="text-gray-600">Grafik dan statistik akan ditampilkan di sini</p>
</div>
@endsection
