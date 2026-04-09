@extends('layouts.dashboard')

@section('title', 'Laporan - Seller Hub Brun Pedia')

@section('page-title', '📈 Laporan Penjualan')

@section('content')
<div>
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-sm text-gray-600 mb-1">Total Penjualan</p>
            <p class="text-3xl font-bold text-blue-600">Rp --</p>
            <p class="text-xs text-gray-500 mt-2">Sedang dikembangkan</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-sm text-gray-600 mb-1">Jumlah Order</p>
            <p class="text-3xl font-bold text-green-600">--</p>
            <p class="text-xs text-gray-500 mt-2">Sedang dikembangkan</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <p class="text-sm text-gray-600 mb-1">Rata-rata Order</p>
            <p class="text-3xl font-bold text-purple-600">Rp --</p>
            <p class="text-xs text-gray-500 mt-2">Sedang dikembangkan</p>
        </div>
    </div>

    <!-- Chart Placeholder -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">📊 Tren Penjualan</h2>
        <div class="h-64 bg-gray-100 rounded-lg flex items-center justify-center">
            <div class="text-center">
                <p class="text-gray-600 mb-2">📈 Grafik sedang dikembangkan</p>
                <p class="text-sm text-gray-500">Chart library akan diintegrasikan segera</p>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">📚 Produk Terlaris</h2>
        <div class="text-center py-8">
            <p class="text-gray-600">Fitur sedang dikembangkan</p>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">📦 Pesanan Terbaru</h2>
        <div class="text-center py-8">
            <p class="text-gray-600">Lihat di menu <strong>Pesanan</strong> untuk melihat daftar pesanan Anda</p>
        </div>
    </div>

    <!-- Placeholder Message -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-8">
        <p class="text-blue-800">
            <strong>ℹ️ Catatan:</strong> Fitur laporan penjualan sedang dalam pengembangan. Analitik dan statistik penjualan akan ditambahkan dalam update berikutnya.
        </p>
    </div>
</div>
@endsection
