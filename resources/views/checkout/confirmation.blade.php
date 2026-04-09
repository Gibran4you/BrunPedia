@extends('layouts.user')

@section('title', 'Konfirmasi Order - Brun Pedia')

@section('content')
    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Success Message -->
        <div class="mb-8 bg-green-50 border-2 border-green-500 rounded-lg p-6">
            <div class="flex items-center mb-3">
                <span class="text-4xl mr-4">✅</span>
                <div>
                    <h1 class="text-3xl font-bold text-green-700">Order Berhasil Dibuat!</h1>
                    <p class="text-green-600">Nomor Order: <strong>#{{ $order->id }}</strong></p>
                </div>
            </div>
        </div>

        <!-- Order Status -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <!-- Status Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">📊 Status Order</h2>
                <div class="space-y-3">
                    <div class="flex justify-between items-center pb-2 border-b border-gray-200">
                        <span class="text-gray-600">Status Pembayaran:</span>
                        <span
                            class="px-3 py-1 rounded-full text-sm font-semibold
                            {{ $order->payments->first()?->status === 'completed'
                                ? 'bg-green-100 text-green-800'
                                : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $order->payments->first()?->status === 'completed' ? '✓ Sudah Dibayar' : '⏳ Menunggu Pembayaran' }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center pb-2 border-b border-gray-200">
                        <span class="text-gray-600">Status Pesanan:</span>
                        <span
                            class="px-3 py-1 rounded-full text-sm font-semibold
                            {{ $order->status === 'completed'
                                ? 'bg-green-100 text-green-800'
                                : ($order->status === 'pending'
                                    ? 'bg-blue-100 text-blue-800'
                                    : 'bg-red-100 text-red-800') }}">
                            @switch($order->status)
                                @case('pending')
                                    🟡 Pending
                                @break

                                @case('completed')
                                    ✅ Selesai
                                @break

                                @case('cancelled')
                                    ❌ Dibatalkan
                                @break

                                @default
                                    {{ $order->status }}
                            @endswitch
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Tanggal Order:</span>
                        <span class="font-semibold text-gray-800">{{ $order->created_at->format('d M Y H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Shipping Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4">📍 Informasi Pengiriman</h2>
                <div class="space-y-2 text-sm text-gray-700">
                    <p>
                        <strong>Nama:</strong> {{ $order->customer_name }}
                    </p>
                    <p>
                        <strong>Telepon:</strong> {{ $order->customer_phone }}
                    </p>
                    <p>
                        <strong>Alamat:</strong> {{ $order->shipping_address }}
                    </p>
                    <p>
                        <strong>Kota:</strong> {{ $order->city }}, {{ $order->postal_code }}
                    </p>
                    @if ($order->notes)
                        <p>
                            <strong>Catatan:</strong> {{ $order->notes }}
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-lg shadow p-6 mb-8">
            <h2 class="text-lg font-bold text-gray-800 mb-4">📦 Detail Produk</h2>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left text-gray-800 font-semibold">Produk</th>
                            <th class="px-4 py-2 text-center text-gray-800 font-semibold">Qty</th>
                            <th class="px-4 py-2 text-right text-gray-800 font-semibold">Harga Satuan</th>
                            <th class="px-4 py-2 text-right text-gray-800 font-semibold">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-800">
                                    <div>
                                        <p class="font-semibold">{{ $item->book->title }}</p>
                                        <p class="text-sm text-gray-600">{{ $item->book->author }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center text-gray-800 font-semibold">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-4 py-3 text-right text-gray-800">
                                    @currency($item->price_per_item)
                                </td>
                                <td class="px-4 py-3 text-right font-bold text-blue-600">
                                    @currency($item->quantity * $item->price_per_item)
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Total -->
            <div class="mt-6 flex justify-end">
                <div class="w-full md:w-1/3 space-y-2 border-t-2 border-gray-800 pt-4">
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal:</span>
                        <span>@currency($order->total_price)</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Ongkos Kirim:</span>
                        <span>-</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold text-blue-600 pt-2">
                        <span>Total:</span>
                        <span>@currency($order->total_price)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Info -->
        @if ($order->payments->first())
            <div class="bg-blue-50 rounded-lg p-6 mb-8 border border-blue-200">
                <h2 class="text-lg font-bold text-blue-800 mb-4">💳 Informasi Pembayaran</h2>
                <div class="space-y-2 text-sm text-blue-900">
                    <p>
                        <strong>Metode:</strong>
                        {{ $order->payments->first()->method === 'bank_transfer'
                            ? 'Transfer Bank'
                            : ($order->payments->first()->method === 'credit_card'
                                ? 'Kartu Kredit'
                                : ($order->payments->first()->method === 'debit_card'
                                    ? 'Kartu Debit'
                                    : 'E-Wallet')) }}
                    </p>
                    <p>
                        <strong>Kode Transaksi:</strong>
                        <code class="bg-white px-2 py-1 rounded">{{ $order->payments->first()->transaction_id }}</code>
                    </p>
                    <p>
                        <strong>Status:</strong>
                        <span
                            class="px-2 py-1 rounded text-xs font-semibold
                            {{ $order->payments->first()->status === 'completed'
                                ? 'bg-green-100 text-green-800'
                                : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($order->payments->first()->status) }}
                        </span>
                    </p>
                </div>
            </div>
        @endif

        <!-- Next Steps -->
        <div class="bg-green-50 rounded-lg p-6 border border-green-200 mb-8">
            <h2 class="text-lg font-bold text-green-800 mb-4">✨ Langkah Berikutnya</h2>
            <ol class="list-decimal list-inside space-y-2 text-green-900">
                <li>Nikmati pengalaman berbelanja Anda</li>
                <li>Selesaikan pembayaran sesuai metode pilihan</li>
                <li>Barang akan dikemas dan dikirim</li>
                <li>Anda akan menerima notifikasi pengiriman</li>
                <li>Track pesanan Anda di menu "Pesanan Saya"</li>
            </ol>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4">
            <a href="{{ route('orders.show', $order->id) }}"
                class="flex-1 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition text-center">
                👁️ Lihat Detail Pesanan
            </a>
            <a href="{{ route('landing') }}"
                class="flex-1 px-6 py-3 bg-gray-300 text-gray-800 font-semibold rounded-lg hover:bg-gray-400 transition text-center">
                🏠 Kembali ke Beranda
            </a>
        </div>
    </div>

    @push('styles')
        <style>
            code {
                font-family: 'Courier New', monospace;
            }
        </style>
    @endpush
@endsection
