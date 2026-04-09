@extends('layouts.dashboard')

@section('title', 'Lacak Pesanan - Brun Pedia')

@section('page-title', '📍 Lacak Pesanan')

@section('content')
<div class="space-y-8">
    <!-- Order Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-2xl p-8 md:p-12 shadow-xl">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <p class="text-indigo-100 text-lg mb-2">Nomor Pesanan</p>
                <h1 class="text-4xl md:text-5xl font-bold">#{{ $order->order_number ?? 'N/A' }}</h1>
                <p class="text-indigo-100 mt-2">{{ $order->created_at->format('d-m-Y H:i') }}</p>
            </div>
            <div class="text-center md:text-right">
                <p class="text-indigo-100 mb-2">Status</p>
                <div class="px-6 py-3 bg-white bg-opacity-20 rounded-xl border-2 border-white inline-block">
                    <p class="text-2xl font-bold">
                        @switch($order->status)
                            @case('pending')
                                ⏳ Menunggu Pihak Toko
                            @break
                            @case('processing')
                                🔄 Sedang Diproses
                            @break
                            @case('shipped')
                                📦 Sedang Dikirim
                            @break
                            @case('delivered')
                                ✅ Terima
                            @break
                            @case('cancelled')
                                ❌ Dibatalkan
                            @break
                            @default
                                ❓ Tidak Diketahui
                        @endswitch
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Timeline & Details -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Order Status Timeline -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-indigo-600">
                <h2 class="text-2xl font-bold text-gray-900 mb-8 flex items-center gap-2">
                    📊 Riwayat Pesanan
                </h2>

                <div class="space-y-6">
                    <!-- Pending -->
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 {{ $order->status !== 'pending' ? 'bg-emerald-500' : 'bg-orange-500' }} text-white rounded-full flex items-center justify-center font-bold text-xl flex-shrink-0">
                                {{ $order->status !== 'pending' ? '✓' : '⏳' }}
                            </div>
                            @if($order->status !== 'cancelled')
                                <div class="flex-1 w-1 bg-gray-300 my-4"></div>
                            @endif
                        </div>
                        <div class="pt-2">
                            <h3 class="font-bold text-gray-900 text-lg">Pesanan Diterima</h3>
                            <p class="text-gray-600 text-sm mt-1">{{ $order->created_at->format('d-m-Y H:i') }}</p>
                            <p class="text-gray-700 mt-2">Pesanan Anda telah kami terima dan sedang menunggu konfirmasi dari pihak toko.</p>
                        </div>
                    </div>

                    <!-- Processing -->
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'bg-emerald-500' : 'bg-gray-300' }} text-white rounded-full flex items-center justify-center font-bold text-xl flex-shrink-0">
                                {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? '✓' : '2' }}
                            </div>
                            @if(!in_array($order->status, ['cancelled']))
                                <div class="flex-1 w-1 bg-gray-300 my-4"></div>
                            @endif
                        </div>
                        <div class="pt-2">
                            <h3 class="font-bold text-gray-900 text-lg">Sedang Diproses</h3>
                            <p class="text-gray-600 text-sm mt-1">
                                {{ isset($order->processing_date) ? $order->processing_date->format('d-m-Y H:i') : 'Dalam proses...' }}
                            </p>
                            <p class="text-gray-700 mt-2">Barang sedang kami siapkan di gudang. Akan segera dikirim.</p>
                        </div>
                    </div>

                    <!-- Shipped -->
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 {{ in_array($order->status, ['shipped', 'delivered']) ? 'bg-emerald-500' : 'bg-gray-300' }} text-white rounded-full flex items-center justify-center font-bold text-xl flex-shrink-0">
                                {{ in_array($order->status, ['shipped', 'delivered']) ? '✓' : '3' }}
                            </div>
                            @if($order->status === 'delivered')
                                <div class="flex-1 w-1 bg-emerald-500 my-4"></div>
                            @endif
                        </div>
                        <div class="pt-2">
                            <h3 class="font-bold text-gray-900 text-lg">Sedang Dikirim</h3>
                            <p class="text-gray-600 text-sm mt-1">
                                {{ isset($order->shipped_date) ? $order->shipped_date->format('d-m-Y H:i') : 'Menunggu...' }}
                            </p>
                            <p class="text-gray-700 mt-2">
                                @if($order->shipment)
                                    Nomor resi: <strong>{{ $order->shipment->tracking_number ?? '-' }}</strong>
                                @else
                                    Belum ada resi pengiriman
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Delivered -->
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-12 h-12 {{ $order->status === 'delivered' ? 'bg-emerald-500' : 'bg-gray-300' }} text-white rounded-full flex items-center justify-center font-bold text-xl flex-shrink-0">
                                {{ $order->status === 'delivered' ? '✓' : '4' }}
                            </div>
                        </div>
                        <div class="pt-2">
                            <h3 class="font-bold text-gray-900 text-lg">Pesanan Diterima</h3>
                            <p class="text-gray-600 text-sm mt-1">
                                {{ isset($order->delivered_date) ? $order->delivered_date->format('d-m-Y H:i') : 'Menunggu...' }}
                            </p>
                            <p class="text-gray-700 mt-2">Pesanan telah tiba dengan selamat.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Information -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-blue-500">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    📦 Informasi Pengiriman
                </h2>
                <div class="space-y-3 text-gray-800">
                    <div class="flex justify-between items-center p-4 bg-blue-50 rounded-lg">
                        <span class="font-semibold">Penerima:</span>
                        <span>{{ $order->recipient_name ?? auth()->user()->name }}</span>
                    </div>
                    <div class="flex justify-between items-center p-4 bg-blue-50 rounded-lg">
                        <span class="font-semibold">Nomor Telepon:</span>
                        <span>{{ $order->phone ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between items-start p-4 bg-blue-50 rounded-lg">
                        <span class="font-semibold">Alamat Pengiriman:</span>
                        <span class="text-right">{{ $order->address ?? '-' }} <br>{{ $order->city ?? '-' }}, {{ $order->province ?? '-' }} {{ $order->postal_code ?? '-' }}</span>
                    </div>
                    @if($order->shipment)
                        <div class="flex justify-between items-center p-4 bg-blue-50 rounded-lg">
                            <span class="font-semibold">Kurir:</span>
                            <span>{{ $order->shipment->courier ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between items-center p-4 bg-blue-50 rounded-lg">
                            <span class="font-semibold">Nomor Resi:</span>
                            <span class="font-mono font-bold">{{ $order->shipment->tracking_number ?? '-' }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Items Ordered -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-green-500">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    📚 Buku yang Dipesan
                </h2>
                <div class="space-y-4">
                    @forelse($order->orderItems ?? [] as $item)
                        <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="w-16 h-24 bg-gradient-to-br from-green-400 to-green-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                @if($item->book->cover_image && \Storage::disk('public')->exists($item->book->cover_image))
                                    <img src="{{ asset('storage/' . $item->book->cover_image) }}" alt="{{ $item->book->title }}" class="w-full h-full object-cover rounded-lg">
                                @else
                                    <span class="text-2xl">📖</span>
                                @endif
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900">{{ $item->book->title ?? 'Buku Tidak Ditemukan' }}</h3>
                                <p class="text-sm text-gray-600">{{ $item->book->author ?? '-' }}</p>
                                <p class="text-sm text-gray-600 mt-1">Jumlah: {{ $item->quantity }} × Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-indigo-600 text-lg">Rp {{ number_format($item->quantity * $item->unit_price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-600 py-8">Tidak ada item dalam pesanan</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Order Summary (Sticky) -->
        <div class="lg:col-span-1">
            <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl shadow-lg p-8 sticky top-32 border-2 border-gray-100">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    💰 Ringkasan Pembayaran
                </h2>

                <div class="space-y-3 mb-6 pb-6 border-b-2 border-gray-200">
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($order->subtotal ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Ongkir</span>
                        <span class="font-semibold text-green-600">Gratis</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Pajak</span>
                        <span class="font-semibold">Rp 0</span>
                    </div>
                </div>

                <!-- Total -->
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl p-6 mb-8 shadow-lg">
                    <p class="text-sm text-indigo-100 mb-2">TOTAL PEMBAYARAN</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}</p>
                </div>

                <!-- Payment Status -->
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-5 mb-6 border-l-4 border-green-500">
                    <h3 class="font-bold text-green-900 mb-2">💳 Status Pembayaran</h3>
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">{{ $order->payment_status === 'paid' ? '✅' : '⏳' }}</span>
                            <span class="text-green-800 font-semibold">
                                {{ $order->payment_status === 'paid' ? 'Lunas' : 'Belum Lunas' }}
                            </span>
                        </div>
                        <p class="text-sm text-green-700">
                            Metode: 
                            @switch($order->payment_method)
                                @case('bank_transfer')
                                    🏦 Transfer Bank
                                @break
                                @case('ewallet')
                                    📱 E-Wallet
                                @break
                                @case('cod')
                                    🚚 COD (Bayar Saat Tiba)
                                @break
                            @endswitch
                        </p>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    @if($order->payment_status !== 'paid' && in_array($order->payment_status, ['pending_verification', 'pending_delivery', 'unpaid', null]))
                        <a href="{{ route('payment.show', $order->id) }}" class="block w-full bg-gradient-to-r from-red-600 to-red-700 text-white py-3 rounded-xl hover:shadow-lg transition font-bold text-center flex items-center justify-center gap-2">
                            <span>💳</span>
                            <span>Lanjut ke Pembayaran</span>
                        </a>
                    @endif
                    <a href="{{ route('orders.index') }}" class="block w-full bg-gray-200 text-gray-800 py-3 rounded-xl hover:bg-gray-300 transition font-bold text-center">
                        📋 Lihat Semua Pesanan
                    </a>
                    <button class="w-full border-2 border-indigo-600 text-indigo-600 py-3 rounded-xl hover:bg-indigo-50 transition font-bold">
                        🖨️ Cetak Invoice
                    </button>
                    <a href="{{ route('katalog.index') }}" class="block w-full bg-indigo-600 text-white py-3 rounded-xl hover:bg-indigo-700 transition font-bold text-center">
                        📚 Lanjut Belanja
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
