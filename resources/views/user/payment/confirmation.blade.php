@extends('layouts.dashboard')

@section('title', 'Konfirmasi Pembayaran - Brun Pedia')

@section('page-title', '✅ Pembayaran Diterima')

@section('content')
<div class="space-y-8">
    <!-- Success Banner -->
    <div class="bg-gradient-to-r from-emerald-500 via-green-500 to-teal-600 text-white rounded-2xl shadow-2xl p-12 text-center">
        <div class="text-7xl mb-4 animate-bounce">✅</div>
        <h1 class="text-4xl font-bold mb-2">Pembayaran Berhasil Diterima!</h1>
        <p class="text-xl text-emerald-100 mb-2">Pesanan Anda sedang diproses</p>
        <p class="text-sm text-emerald-200">Kami akan segera mengkonfirmasi pembayaran Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Info -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-indigo-600">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-600 mb-1 uppercase font-semibold">Nomor Pesanan</p>
                        <p class="text-3xl font-bold text-indigo-600">{{ $order->order_number }}</p>
                        <p class="text-sm text-gray-600 mt-3">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600 mb-1 uppercase font-semibold">Status Pembayaran</p>
                        <div class="inline-block">
                            @if($order->payment_status === 'pending_verification')
                                <span class="px-4 py-2 rounded-full text-lg font-bold bg-yellow-100 text-yellow-800 flex items-center gap-2">
                                    ⏳ Menunggu Verifikasi
                                </span>
                            @elseif($order->payment_status === 'pending_delivery')
                                <span class="px-4 py-2 rounded-full text-lg font-bold bg-blue-100 text-blue-800 flex items-center gap-2">
                                    🚚 Menunggu Pengiriman
                                </span>
                            @elseif($order->payment_status === 'paid')
                                <span class="px-4 py-2 rounded-full text-lg font-bold bg-emerald-100 text-emerald-800 flex items-center gap-2">
                                    ✅ Terbayar
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Method Info -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-purple-500">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    💳 Metode Pembayaran
                </h3>

                @if($order->payment_method === 'bank_transfer')
                    <div class="flex items-center gap-4 p-6 bg-indigo-50 rounded-xl border-2 border-indigo-200">
                        <span class="text-5xl">🏦</span>
                        <div class="flex-1">
                            <p class="font-bold text-gray-900 text-lg">Transfer Bank</p>
                            <p class="text-gray-700 mt-1">
                                Bukti pembayaran Anda telah kami terima dan sedang dalam proses verifikasi.
                            </p>
                            <p class="text-sm text-gray-600 mt-2">
                                Verifikasi biasanya selesai dalam <strong>1-2 jam</strong>.
                            </p>
                        </div>
                    </div>

                    @if($order->payment && $order->payment->proof_path)
                        <div class="mt-6 p-4 bg-green-50 rounded-xl border-2 border-green-200">
                            <p class="text-sm font-semibold text-green-900 mb-2 flex items-center gap-2">
                                ✓ Bukti Pembayaran Diterima
                            </p>
                            <a href="{{ asset('storage/' . $order->payment->proof_path) }}" target="_blank" class="text-indigo-600 hover:underline text-sm">
                                → Lihat Bukti Pembayaran
                            </a>
                        </div>
                    @endif
                @else
                    <div class="flex items-center gap-4 p-6 bg-blue-50 rounded-xl border-2 border-blue-200">
                        <span class="text-5xl">🚚</span>
                        <div class="flex-1">
                            <p class="font-bold text-gray-900 text-lg">Bayar Saat Tiba (COD)</p>
                            <p class="text-gray-700 mt-1">
                                Anda akan membayar langsung kepada kurir ketika barang sampai di tangan Anda.
                            </p>
                            <p class="text-sm text-gray-600 mt-2">
                                Pastikan Anda siap dengan uang pas atau yang cukup untuk pembayaran.
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Next Steps -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-t-4 border-blue-500">
                <h3 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    📋 Langkah Selanjutnya
                </h3>

                <div class="space-y-4">
                    <div class="flex items-start gap-4 p-4 bg-blue-50 rounded-xl border border-blue-200">
                        <span class="text-3xl font-bold text-blue-600 flex-shrink-0">1️⃣</span>
                        <div>
                            <p class="font-bold text-gray-900">Verifikasi Pembayaran</p>
                            <p class="text-sm text-gray-700 mt-1">
                                Tim kami akan memverifikasi pembayaran Anda. Notifikasi akan dikirim via email.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 bg-blue-50 rounded-xl border border-blue-200">
                        <span class="text-3xl font-bold text-blue-600 flex-shrink-0">2️⃣</span>
                        <div>
                            <p class="font-bold text-gray-900">Packing & Pengiriman</p>
                            <p class="text-sm text-gray-700 mt-1">
                                Setelah verifikasi, kami segera mempacking pesanan dan mengirimnya kepada Anda.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 bg-blue-50 rounded-xl border border-blue-200">
                        <span class="text-3xl font-bold text-blue-600 flex-shrink-0">3️⃣</span>
                        <div>
                            <p class="font-bold text-gray-900">Tracking Pesanan</p>
                            <p class="text-sm text-gray-700 mt-1">
                                Anda dapat melacak status pengiriman di halaman detail pesanan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- Total Info Card -->
            <div class="bg-gradient-to-br from-emerald-500 to-green-600 text-white rounded-2xl shadow-xl p-8 mb-6">
                <p class="text-emerald-100 text-sm font-semibold uppercase mb-2">Total Pembayaran</p>
                <p class="text-4xl font-bold mb-4">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                <div class="pt-4 border-t border-emerald-300 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-emerald-100">Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-emerald-100">Ongkir</span>
                        <span class="font-semibold text-emerald-200">Gratis</span>
                    </div>
                </div>
            </div>

            <!-- Contact Support -->
            <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-orange-500">
                <h4 class="font-bold text-gray-900 mb-4 flex items-center gap-2">
                    ❓ Butuh Bantuan?
                </h4>
                <div class="space-y-3">
                    <a href="https://wa.me/62818XXXX" target="_blank" class="flex items-center gap-3 p-3 bg-green-100 rounded-lg text-green-900 hover:bg-green-200 transition">
                        <span class="text-2xl">💬</span>
                        <div class="text-sm">
                            <p class="font-semibold">WhatsApp</p>
                            <p class="text-xs">Chat dengan kami</p>
                        </div>
                    </a>
                    <a href="mailto:support@bukupedia.com" class="flex items-center gap-3 p-3 bg-blue-100 rounded-lg text-blue-900 hover:bg-blue-200 transition">
                        <span class="text-2xl">📧</span>
                        <div class="text-sm">
                            <p class="font-semibold">Email</p>
                            <p class="text-xs">support@bukupedia.com</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-6 space-y-3">
                <a href="{{ route('orders.show', $order->id) }}" class="block w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-xl hover:shadow-lg transition font-bold text-center">
                    📦 Lihat Detail Pesanan
                </a>
                <a href="{{ route('orders.index') }}" class="block w-full bg-gray-200 text-gray-800 py-3 rounded-xl hover:bg-gray-300 transition font-bold text-center">
                    📋 Riwayat Pesanan
                </a>
                <a href="{{ route('katalog.index') }}" class="block w-full border-2 border-indigo-600 text-indigo-600 py-3 rounded-xl hover:bg-indigo-50 transition font-bold text-center">
                    📚 Lanjut Belanja
                </a>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert untuk notifikasi -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonText: 'OK'
        });
    @endif
</script>

@endsection
