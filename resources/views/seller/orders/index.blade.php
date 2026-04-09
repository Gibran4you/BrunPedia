@extends('layouts.dashboard')

@section('title', 'Pesanan - Seller')

@section('page-title', '📦 Pesanan Masuk')

@section('content')
<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-xl font-bold text-gray-900">Daftar Pesanan</h2>
    </div>

    <div class="p-6 text-center text-gray-500">
        <p class="text-lg mb-2">📦 Belum ada pesanan</p>
        <p class="text-sm">Pesanan dari pembeli akan ditampilkan di sini</p>
    </div>
</div>
@endsection
