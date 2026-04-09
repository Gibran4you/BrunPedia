@extends('layouts.dashboard')

@section('title', 'Detail Pesanan - Brun Pedia')

@section('page-title', '📦 Detail Pesanan #' . $order->id)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Order Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Order ID & Date -->
            <div>
                <p class="text-sm text-gray-600 mb-1">ID Pesanan</p>
                <p class="text-2xl font-bold text-gray-900">#{{ $order->id }}</p>
                <p class="text-sm text-gray-500 mt-1">{{ $order->created_at->format('d M Y H:i') }}</p>
            </div>

            <!-- Status -->
            <div>
                <p class="text-sm text-gray-600 mb-1">Status Pesanan</p>
                <span class="inline-block px-4 py-2 rounded-lg text-sm font-semibold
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

            <!-- Total Price -->
            <div>
                <p class="text-sm text-gray-600 mb-1">Total Transaksi</p>
                <p class="text-2xl font-bold text-green-600">Rp {{ number_format($order->total_amount ?? $order->total_price, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Items -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">📋 Item Pesanan</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Produk</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Harga</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Jumlah</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-900">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($order->orderItems as $item)
                        <tr>
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ $item->book->title }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $item->quantity }} x</td>
                            <td class="px-4 py-3 text-sm font-bold text-right text-gray-900">
                                Rp {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-right font-bold text-gray-900">TOTAL:</td>
                        <td class="px-4 py-3 text-right font-bold text-lg text-green-600">
                            Rp {{ number_format($order->total_amount ?? $order->total_price, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Shipping Info -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">🚚 Informasi Pengiriman</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-sm text-gray-600 mb-1">Penerima</p>
                <p class="font-semibold text-gray-900">{{ $order->recipient_name ?? $order->customer_name }}</p>
                <p class="text-sm text-gray-600">{{ $order->phone ?? $order->customer_phone }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600 mb-1">Alamat Pengiriman</p>
                <p class="font-semibold text-gray-900">{{ $order->address ?? $order->shipping_address }}</p>
                <p class="text-sm text-gray-600">{{ $order->province }}, {{ $order->city }}, {{ $order->postal_code }}</p>
            </div>
        </div>
        @if($order->notes)
            <div class="mt-4 p-3 bg-gray-50 rounded border-l-4 border-blue-500">
                <p class="text-sm text-gray-600 mb-1">Catatan</p>
                <p class="text-gray-900">{{ $order->notes }}</p>
            </div>
        @endif
    </div>

    <!-- Payment Info -->
    @if($order->payment)
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">💳 Informasi Pembayaran</h2>
            <div class="p-4 bg-gray-50 rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Metode</p>
                        <p class="font-semibold text-gray-900">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">No. Transaksi</p>
                        <p class="font-mono text-sm text-gray-900">{{ $order->payment->transaction_id }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Status Pembayaran</p>
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                            @if($order->payment_status === 'paid')
                                bg-green-100 text-green-800
                            @elseif($order->payment_status === 'unpaid')
                                bg-yellow-100 text-yellow-800
                            @else
                                bg-gray-100 text-gray-800
                            @endif
                        ">
                            {{ ucfirst(str_replace('_', ' ', $order->payment_status)) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Back Button -->
    <div class="text-center">
        <a href="{{ route('orders.index') }}" class="inline-block px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition font-semibold">
            ← Kembali ke Riwayat Pesanan
        </a>
    </div>
</div>
@endsection
