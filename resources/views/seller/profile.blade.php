@extends('layouts.dashboard')

@section('title', 'Profil - Seller Hub Brun Pedia')

@section('page-title', '👤 Profil Penjual')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Profile Card -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-6">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                <p class="text-gray-600">{{ $user->email }}</p>
                <span class="inline-block mt-2 px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">
                    👑 Penjual
                </span>
            </div>
            <div class="text-5xl opacity-30">👑</div>
        </div>

        <div class="border-t border-gray-200 pt-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Akun</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Nama Toko/Penjual</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Email</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Role</p>
                    <p class="text-lg font-semibold text-gray-900">👑 Penjual (Seller)</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 mb-1">Terdaftar Sejak</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $user->created_at->format('d M Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Store Info -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">🏪 Informasi Toko</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 bg-blue-50 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">Total Buku</p>
                <p class="text-2xl font-bold text-blue-600">--</p>
            </div>
            <div class="p-4 bg-green-50 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">Total Penjualan</p>
                <p class="text-2xl font-bold text-green-600">--</p>
            </div>
            <div class="p-4 bg-purple-50 rounded-lg">
                <p class="text-sm text-gray-600 mb-1">Pendapatan</p>
                <p class="text-2xl font-bold text-purple-600">--</p>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <a href="#" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition text-center font-semibold">
            Ubah Profil
        </a>
        <a href="#" class="bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition text-center font-semibold">
            Ubah Password
        </a>
    </div>

    <!-- Placeholder Message -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-6">
        <p class="text-blue-800">
            <strong>ℹ️ Catatan:</strong> Fitur profil penjual sedang dalam pengembangan. Untuk saat ini, gunakan halaman ini untuk melihat informasi akun Anda.
        </p>
    </div>
</div>
@endsection
