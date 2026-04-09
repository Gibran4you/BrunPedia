@extends('layouts.dashboard')

@section('title', 'Pengaturan - Brun Pedia Admin')

@section('page-title', '⚙️ Pengaturan')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- General Settings -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">⚙️ Pengaturan Umum</h2>
        <div class="space-y-4">
            <div class="p-4 bg-gray-50 rounded border-l-4 border-blue-500">
                <p class="text-sm text-gray-600 mb-1">Nama Website</p>
                <p class="font-semibold text-gray-900">Brun Pedia</p>
                <button class="mt-2 text-blue-600 hover:text-blue-700 text-sm font-semibold">Edit</button>
            </div>

            <div class="p-4 bg-gray-50 rounded border-l-4 border-green-500">
                <p class="text-sm text-gray-600 mb-1">Email Kontak</p>
                <p class="font-semibold text-gray-900">admin@brunpedia.com</p>
                <button class="mt-2 text-blue-600 hover:text-blue-700 text-sm font-semibold">Edit</button>
            </div>

            <div class="p-4 bg-gray-50 rounded border-l-4 border-purple-500">
                <p class="text-sm text-gray-600 mb-1">Telepon</p>
                <p class="font-semibold text-gray-900">+62 XXX XXXX XXXX</p>
                <button class="mt-2 text-blue-600 hover:text-blue-700 text-sm font-semibold">Edit</button>
            </div>
        </div>
    </div>

    <!-- Store Settings -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">🏪 Pengaturan Toko</h2>
        <div class="space-y-4">
            <div class="p-4 bg-gray-50 rounded border-l-4 border-orange-500">
                <p class="text-sm text-gray-600 mb-1">Mata Uang</p>
                <p class="font-semibold text-gray-900">IDR (Rupiah)</p>
                <button class="mt-2 text-blue-600 hover:text-blue-700 text-sm font-semibold">Edit</button>
            </div>

            <div class="p-4 bg-gray-50 rounded border-l-4 border-red-500">
                <p class="text-sm text-gray-600 mb-1">Ongkos Kirim Default</p>
                <p class="font-semibold text-gray-900">Rp 15.000</p>
                <button class="mt-2 text-blue-600 hover:text-blue-700 text-sm font-semibold">Edit</button>
            </div>

            <div class="p-4 bg-gray-50 rounded border-l-4 border-indigo-500">
                <p class="text-sm text-gray-600 mb-1">Pajak</p>
                <p class="font-semibold text-gray-900">10%</p>
                <button class="mt-2 text-blue-600 hover:text-blue-700 text-sm font-semibold">Edit</button>
            </div>
        </div>
    </div>

    <!-- Security Settings -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">🔒 Pengaturan Keamanan</h2>
        <div class="space-y-4">
            <div class="p-4 bg-gray-50 rounded border-l-4 border-gray-500">
                <p class="text-sm text-gray-600 mb-1">Backup Database</p>
                <p class="font-semibold text-gray-900">Terakhir: --</p>
                <button class="mt-2 text-blue-600 hover:text-blue-700 text-sm font-semibold">Buat Backup</button>
            </div>

            <div class="p-4 bg-gray-50 rounded border-l-4 border-yellow-500">
                <p class="text-sm text-gray-600 mb-1">Log Aktivitas</p>
                <p class="font-semibold text-gray-900">--</p>
                <button class="mt-2 text-blue-600 hover:text-blue-700 text-sm font-semibold">Lihat Log</button>
            </div>
        </div>
    </div>

    <!-- Placeholder Message -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <p class="text-blue-800">
            <strong>ℹ️ Catatan:</strong> Fitur pengaturan sedang dalam pengembangan. Halaman ini menampilkan interface untuk pengaturan yang akan datang.
        </p>
    </div>
</div>
@endsection
