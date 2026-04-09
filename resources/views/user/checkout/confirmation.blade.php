@extends('layouts.dashboard')

@section('title', 'Konfirmasi Pembayaran - Brun Pedia')

@section('page-title', '✅ Pembayaran Berhasil')

@section('content')
<div class="space-y-8">
    <!-- Success Message -->
    <div class="bg-gradient-to-r from-emerald-600 to-green-600 text-white rounded-2xl p-12 text-center shadow-2xl animate-bounce">
        <div class="text-7xl mb-4 inline-block">✅</div>
        <h1 class="text-4xl md:text-5xl font-bold mb-3">Pembayaran Berhasil!</h1>
        <p class="text-green-100 text-lg">Pesanan Anda akan segera kami proses</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Details -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Order Number -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-indigo-600">
                <p class="text-sm text-gray-600 mb-2 uppercase font-semibold tracking-wide">Nomor Pesanan</p>
                <p class="text-4xl font-bold text-indigo-600">#{{ $order->order_number ?? date('YmdHis') }}</p>
                <p class="text-sm text-gray-600 mt-4">Tanggal Pesanan: <strong>{{ now()->format('d-m-Y H:i') }}</strong></p>
            </div>

            <!-- Shipping Information -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-blue-500">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    📍 Informasi Pengiriman
                </h2>
                <div class="space-y-3">
                    <div class="flex justify-between items-start pb-3 border-b border-gray-200">
                        <span class="text-gray-600">Nama Penerima:</span>
                        <span class="font-semibold text-gray-900">{{ $order->recipient_name ?? auth()->user()->name }}</span>
                    </div>
                    <div class="flex justify-between items-start pb-3 border-b border-gray-200">
                        <span class="text-gray-600">Nomor Telepon:</span>
                        <span class="font-semibold text-gray-900">{{ $order->phone ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between items-start pb-3 border-b border-gray-200">
                        <span class="text-gray-600">Alamat:</span>
                        <span class="font-semibold text-gray-900 text-right">{{ $order->address ?? '-' }} <br>{{ $order->city ?? '-' }}, {{ $order->province ?? '-' }} {{ $order->postal_code ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-gray-600">Status:</span>
                        <span class="px-4 py-2 rounded-full text-sm font-bold bg-yellow-100 text-yellow-800">
                            🔄 Diproses
                        </span>
                    </div>
                </div>
            </div>

            <!-- Items Summary -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-purple-500">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    📦 Daftar Buku yang Dibeli
                </h2>

                <div class="space-y-4">
                    @forelse($order->orderItems ?? [] as $item)
                        <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-900">{{ $item->book->title ?? 'Buku Tidak Ditemukan' }}</h3>
                                <p class="text-sm text-gray-600 mt-1">Jumlah: {{ $item->quantity }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-indigo-600">Rp {{ number_format($item->unit_price * $item->quantity, 0, ',', '.') }}</p>
                                <p class="text-xs text-gray-600">@ Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-600 py-8">Tidak ada item dalam pesanan</p>
                    @endforelse
                </div>
            </div>

            <!-- Payment Method -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-green-500">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    💳 Metode Pembayaran
                </h2>
                <div class="flex items-center gap-4 p-6 bg-green-50 rounded-xl border-2 border-green-200">
                    <div class="text-4xl">{{ $order->payment_method === 'bank_transfer' ? '🏦' : ($order->payment_method === 'ewallet' ? '📱' : '🚚') }}</div>
                    <div>
                        <p class="font-bold text-gray-900">
                            @if($order->payment_method === 'bank_transfer')
                                Transfer Bank
                            @elseif($order->payment_method === 'ewallet')
                                E-Wallet
                            @else
                                Bayar Saat Tiba (COD)
                            @endif
                        </p>
                        <p class="text-sm text-gray-600">{{ $order->payment_status ?? 'Menunggu Konfirmasi' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Receipt (Sticky) -->
        <div class="lg:col-span-1">
            <div class="bg-gradient-to-br from-white to-gray-50 rounded-2xl shadow-lg p-8 sticky top-32 border-2 border-gray-100">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    🧾 Ringkasan Pembayaran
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
                <div class="bg-gradient-to-r from-emerald-600 to-green-600 text-white rounded-xl p-6 mb-8 shadow-lg">
                    <p class="text-sm text-green-100 mb-2">TOTAL PEMBAYARAN</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}</p>
                </div>

                <!-- Next Steps -->
                <div class="bg-blue-50 rounded-xl p-5 mb-6 border-l-4 border-blue-500">
                    <h3 class="font-bold text-blue-900 mb-3">📋 Langkah Selanjutnya</h3>
                    <ul class="text-sm text-blue-800 space-y-2">
                        <li>✅ Pesanan telah dikonfirmasi</li>
                        <li>⏳ Sedang disiapkan di gudang</li>
                        <li>📦 Akan segera dikirim</li>
                        <li>🚚 Pelacakan real-time tersedia</li>
                    </ul>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <a href="{{ route('orders.show', $order->id ?? 1) }}" class="block w-full bg-gradient-to-r from-indigo-600 to-indigo-700 text-white py-3 rounded-xl hover:shadow-lg transition font-bold text-center">
                        📍 Lacak Pesanan
                    </a>
                    <a href="{{ route('katalog.index') }}" class="block w-full bg-gray-200 text-gray-800 py-3 rounded-xl hover:bg-gray-300 transition font-bold text-center">
                        📚 Lanjut Belanja
                    </a>
                    <button class="w-full border-2 border-gray-300 text-gray-800 py-3 rounded-xl hover:bg-gray-50 transition font-bold">
                        🖨️ Cetak Nota
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-purple-500">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">❓ Pertanyaan Umum</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-5 bg-purple-50 rounded-xl border-l-4 border-purple-500">
                <h3 class="font-bold text-purple-900 mb-2">Berapa lama barang sampai?</h3>
                <p class="text-sm text-purple-800">Pengiriman regular: 2-5 hari kerja. Express: 1-2 hari kerja.</p>
            </div>
            <div class="p-5 bg-purple-50 rounded-xl border-l-4 border-purple-500">
                <h3 class="font-bold text-purple-900 mb-2">Bagaimana jika barang rusak?</h3>
                <p class="text-sm text-purple-800">Hubungi kami dalam 24 jam dan kami akan mengirim pengganti gratis.</p>
            </div>
        </div>
    </div>
</div>
@endsection
