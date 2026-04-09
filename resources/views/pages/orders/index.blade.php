@extends('layouts.dashboard')

@section('title', 'Riwayat Pesanan - Brun Pedia')

@section('page-title', '📦 Riwayat Pesanan Saya')

@section('content')
<div class="space-y-8">
    <!-- Statistics Cards -->
    @if($orders->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 text-white rounded-2xl p-6 shadow-lg">
                <p class="text-indigo-100 text-sm font-semibold mb-1">Total Pesanan</p>
                <p class="text-4xl font-bold">{{ $orders->total() }}</p>
                <p class="text-indigo-200 text-xs mt-2">Semua waktu</p>
            </div>

            <div class="bg-gradient-to-br from-emerald-500 to-green-600 text-white rounded-2xl p-6 shadow-lg">
                <p class="text-emerald-100 text-sm font-semibold mb-1">Total Pengeluaran</p>
                <p class="text-3xl font-bold">Rp {{ number_format($orders->sum('total_amount') ?? $orders->sum('total_price'), 0, ',', '.') }}</p>
                <p class="text-emerald-200 text-xs mt-2">Dari {{ $orders->count() }} pesanan</p>
            </div>

            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl p-6 shadow-lg">
                <p class="text-blue-100 text-sm font-semibold mb-1">Pesanan Aktif</p>
                <p class="text-4xl font-bold">{{ $orders->whereIn('status', ['pending', 'processing', 'shipped'])->count() }}</p>
                <p class="text-blue-200 text-xs mt-2">Belum terima</p>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-2xl p-6 shadow-lg">
                <p class="text-purple-100 text-sm font-semibold mb-1">Pesanan Selesai</p>
                <p class="text-4xl font-bold">{{ $orders->where('status', 'delivered')->count() }}</p>
                <p class="text-purple-200 text-xs mt-2">Sudah terima</p>
            </div>
        </div>
    @endif

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
            <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-3">
                📋 Daftar Pesanan
                @if($orders->count() > 0)
                    <span class="bg-indigo-600 text-white px-3 py-1 rounded-full text-sm font-semibold">{{ $orders->total() }}</span>
                @endif
            </h2>
        </div>

        @if($orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-8 py-4 text-left text-sm font-bold text-gray-900">Nomor Pesanan</th>
                            <th class="px-8 py-4 text-left text-sm font-bold text-gray-900">Tanggal</th>
                            <th class="px-8 py-4 text-left text-sm font-bold text-gray-900">Item</th>
                            <th class="px-8 py-4 text-right text-sm font-bold text-gray-900">Total</th>
                            <th class="px-8 py-4 text-left text-sm font-bold text-gray-900">Status</th>
                            <th class="px-8 py-4 text-left text-sm font-bold text-gray-900">Pembayaran</th>
                            <th class="px-8 py-4 text-center text-sm font-bold text-gray-900">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-8 py-4">
                                    <a href="{{ route('orders.show', $order->id) }}" class="font-bold text-indigo-600 hover:underline">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="px-8 py-4 text-gray-700">
                                    <span class="text-sm">{{ $order->created_at->format('d M Y') }}</span>
                                    <p class="text-xs text-gray-500">{{ $order->created_at->format('H:i') }}</p>
                                </td>
                                <td class="px-8 py-4">
                                    <span class="inline-block px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-semibold">
                                        {{ $order->orderItems->count() }} item
                                    </span>
                                </td>
                                <td class="px-8 py-4 text-right">
                                    <p class="font-bold text-gray-900">Rp {{ number_format($order->total_amount ?? $order->total_price, 0, ',', '.') }}</p>
                                </td>
                                <td class="px-8 py-4">
                                    <x-status-badge :status="$order->status" type="order" />
                                </td>
                                <td class="px-8 py-4">
                                    <x-status-badge :status="$order->payment_status" type="payment" />
                                </td>
                                <td class="px-8 py-4 text-center">
                                    <a href="{{ route('orders.show', $order->id) }}" class="inline-flex items-center gap-1 px-4 py-2 bg-indigo-100 text-indigo-700 rounded-lg hover:bg-indigo-200 transition text-sm font-semibold">
                                        <span>👁️</span>
                                        <span>Lihat</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($orders->hasPages())
                <div class="px-8 py-6 bg-gray-50 border-t border-gray-200">
                    {{ $orders->links() }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <p class="text-6xl mb-4">📭</p>
                <p class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Pesanan</p>
                <p class="text-gray-600 mb-8">Mulai berbelanja dan lihat riwayat pesanan Anda di sini</p>
                <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white rounded-xl hover:shadow-lg transition font-bold">
                    <span>📚</span>
                    <span>Mulai Belanja</span>
                </a>
            </div>
        @endif
    </div>
</div>

@endsection
