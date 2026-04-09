@extends('layouts.dashboard')

@section('title', 'Checkout - Brun Pedia')

@section('page-title', '💳 Checkout')

@section('content')
<div class="space-y-8">
    <!-- Progress Indicator -->
    <div class="bg-white rounded-xl shadow-md p-6 border-t-4 border-indigo-600">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold">1</div>
                <span class="font-semibold text-gray-900">Cart</span>
            </div>
            <div class="flex-1 h-1 bg-indigo-600 mx-4"></div>
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold">2</div>
                <span class="font-semibold text-gray-900">Alamat</span>
            </div>
            <div class="flex-1 h-1 bg-indigo-600 mx-4"></div>
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-indigo-600 text-white rounded-full flex items-center justify-center font-bold">3</div>
                <span class="font-semibold text-gray-900">Pembayaran</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Checkout Form -->
        <div class="lg:col-span-2">
            <form action="{{ route('checkout.process') }}" method="POST" class="space-y-8">
                @csrf

                <!-- Shipping Address Section -->
                <div class="bg-white rounded-xl shadow-md p-8 border-l-4 border-blue-500">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                        📍 Alamat Pengiriman
                    </h2>

                    <div class="space-y-4">
                        <!-- Name -->
                        <div>
                            <label for="recipient_name" class="block text-sm font-bold text-gray-700 mb-2">Nama Penerima</label>
                            <input type="text" id="recipient_name" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required 
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                            @error('recipient_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-bold text-gray-700 mb-2">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required placeholder="+62 81XXXXXXXXX"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Full Address -->
                        <div>
                            <label for="address" class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap</label>
                            <textarea id="address" name="address" rows="3" required placeholder="Jl. XX No. 123, RT 01, RW 02, Kelurahan XX, Kecamatan XX"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">{{ old('address') }}</textarea>
                            @error('address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- City / Province -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="city" class="block text-sm font-bold text-gray-700 mb-2">Kota</label>
                                <input type="text" id="city" name="city" value="{{ old('city') }}" required
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                @error('city')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="province" class="block text-sm font-bold text-gray-700 mb-2">Provinsi</label>
                                <input type="text" id="province" name="province" value="{{ old('province') }}" required
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                                @error('province')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Postal Code -->
                        <div>
                            <label for="postal_code" class="block text-sm font-bold text-gray-700 mb-2">Kode Pos</label>
                            <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code') }}" required placeholder="12345"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition">
                            @error('postal_code')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Payment Method Section -->
                <div class="bg-white rounded-xl shadow-md p-8 border-l-4 border-green-500">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2 flex items-center gap-2">
                        💳 Metode Pembayaran
                    </h2>
                    <p class="text-gray-600 text-sm mb-6">Pilih metode pembayaran yang paling sesuai untuk Anda</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Bank Transfer -->
                        <label class="p-5 border-2 border-gray-300 rounded-xl cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition group">
                            <div class="flex items-start gap-4">
                                <input type="radio" name="payment_method" value="bank_transfer" required class="w-5 h-5 mt-1 accent-blue-600">
                                <div class="flex-1">
                                    <p class="font-bold text-gray-900 text-lg group-hover:text-blue-600 transition">💳 Transfer Bank</p>
                                    <p class="text-xs text-gray-600 mt-1">{{ $paymentMethods['bank_transfer']['details'] ?? 'Semua bank lokal dan internasional' }}</p>
                                </div>
                            </div>
                        </label>

                        <!-- Dana -->
                        <label class="p-5 border-2 border-gray-300 rounded-xl cursor-pointer hover:border-blue-500 hover:bg-blue-50 transition group">
                            <div class="flex items-start gap-4">
                                <input type="radio" name="payment_method" value="ewallet_dana" required class="w-5 h-5 mt-1 accent-blue-600">
                                <div class="flex-1">
                                    <p class="font-bold text-gray-900 text-lg group-hover:text-blue-600 transition">📱 Dana</p>
                                    <p class="text-xs text-gray-600 mt-1">{{ $paymentMethods['ewallet_dana']['details'] ?? 'Cepat dan praktis' }}</p>
                                </div>
                            </div>
                        </label>

                        <!-- OVO -->
                        <label class="p-5 border-2 border-gray-300 rounded-xl cursor-pointer hover:border-purple-500 hover:bg-purple-50 transition group">
                            <div class="flex items-start gap-4">
                                <input type="radio" name="payment_method" value="ewallet_ovo" required class="w-5 h-5 mt-1 accent-purple-600">
                                <div class="flex-1">
                                    <p class="font-bold text-gray-900 text-lg group-hover:text-purple-600 transition">📱 OVO</p>
                                    <p class="text-xs text-gray-600 mt-1">{{ $paymentMethods['ewallet_ovo']['details'] ?? 'Cashback tersedia' }}</p>
                                </div>
                            </div>
                        </label>

                        <!-- GoPay -->
                        <label class="p-5 border-2 border-gray-300 rounded-xl cursor-pointer hover:border-green-500 hover:bg-green-50 transition group">
                            <div class="flex items-start gap-4">
                                <input type="radio" name="payment_method" value="ewallet_gopay" required class="w-5 h-5 mt-1 accent-green-600">
                                <div class="flex-1">
                                    <p class="font-bold text-gray-900 text-lg group-hover:text-green-600 transition">📱 GoPay</p>
                                    <p class="text-xs text-gray-600 mt-1">{{ $paymentMethods['ewallet_gopay']['details'] ?? 'Integrasi dengan Go-jek' }}</p>
                                </div>
                            </div>
                        </label>

                        <!-- QRIS -->
                        <label class="p-5 border-2 border-gray-300 rounded-xl cursor-pointer hover:border-orange-500 hover:bg-orange-50 transition group">
                            <div class="flex items-start gap-4">
                                <input type="radio" name="payment_method" value="qris" required class="w-5 h-5 mt-1 accent-orange-600">
                                <div class="flex-1">
                                    <p class="font-bold text-gray-900 text-lg group-hover:text-orange-600 transition">📲 QRIS</p>
                                    <p class="text-xs text-gray-600 mt-1">{{ $paymentMethods['qris']['details'] ?? 'Scan dan bayar instant' }}</p>
                                </div>
                            </div>
                        </label>

                        <!-- COD -->
                        <label class="p-5 border-2 border-gray-300 rounded-xl cursor-pointer hover:border-red-500 hover:bg-red-50 transition group">
                            <div class="flex items-start gap-4">
                                <input type="radio" name="payment_method" value="cod" required class="w-5 h-5 mt-1 accent-red-600">
                                <div class="flex-1">
                                    <p class="font-bold text-gray-900 text-lg group-hover:text-red-600 transition">🚚 COD</p>
                                    <p class="text-xs text-gray-600 mt-1">{{ $paymentMethods['cod']['details'] ?? 'Gratis biaya admin' }}</p>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- Payment Info Note -->
                    <div class="mt-6 p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded-lg">
                        <p class="text-sm text-yellow-800 font-semibold">⚠️ Perhatian:</p>
                        <p class="text-xs text-yellow-700 mt-1">
                            Pastikan data pembeli dan alamat pengiriman sudah benar sebelum melanjutkan checkout. 
                            Pesanan akan diproses setelah pembayaran berhasil.
                        </p>
                    </div>

                    @error('payment_method')
                        <div class="mt-4 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
                            <p class="text-red-600 font-semibold text-sm">{{ $message }}</p>
                        </div>
                    @enderror
                </div>

                <!-- Notes -->
                <div class="bg-white rounded-xl shadow-md p-8 border-l-4 border-purple-500">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">📝 Catatan (Opsional)</h2>
                    <textarea name="notes" rows="3" placeholder="Contoh: Tolong hati-hati karena bukunya rapuh..." 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition">{{ old('notes') }}</textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-gradient-to-r from-emerald-600 to-emerald-700 text-white py-4 rounded-xl hover:shadow-lg transition font-bold text-lg flex items-center justify-center gap-2 transform hover:scale-105">
                    ✅ Selesaikan Pembelian
                </button>
            </form>
        </div>

        <!-- Order Summary (Sticky) -->
        <div class="lg:col-span-1">
            <div class="bg-gradient-to-br from-white to-gray-50 rounded-xl shadow-lg p-6 sticky top-32 border-2 border-indigo-100">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                    📦 Ringkasan Pesanan
                </h2>

                <!-- Items List -->
                <div class="space-y-3 mb-6 pb-6 border-b-2 border-gray-200 max-h-72 overflow-y-auto">
                    @forelse($cartItems as $item)
                        <div class="flex items-start justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex-1">
                                <p class="font-semibold text-gray-900 text-sm line-clamp-2">{{ $item->book->title }}</p>
                                <p class="text-xs text-gray-600 mt-1">Qty: {{ $item->quantity }}</p>
                            </div>
                            <p class="font-bold text-indigo-600 text-sm ml-2">
                                Rp {{ number_format($item->quantity * $item->book->price, 0, ',', '.') }}
                            </p>
                        </div>
                    @empty
                        <p class="text-center text-gray-600 py-8">Keranjang kosong</p>
                    @endforelse
                </div>

                <!-- Cost Breakdown -->
                <div class="space-y-3 mb-6 pb-6 border-b-2 border-gray-200">
                    <div class="flex justify-between text-gray-700">
                        <span>Subtotal</span>
                        <span class="font-semibold">Rp {{ number_format($total ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Ongkir</span>
                        <span class="font-semibold text-green-600">Gratis</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Pajak (0%)</span>
                        <span class="font-semibold">Rp 0</span>
                    </div>
                </div>

                <!-- Total -->
                <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl p-6 mb-6 shadow-lg">
                    <p class="text-sm text-indigo-100 mb-2 uppercase font-semibold tracking-wide">Total Pembayaran</p>
                    <p class="text-4xl font-bold">Rp {{ number_format($total ?? 0, 0, ',', '.') }}</p>
                </div>

                <!-- Security Info -->
                <div class="bg-blue-50 rounded-lg p-4 border-l-4 border-blue-500">
                    <p class="text-sm text-blue-800">
                        <strong>🔒 Aman</strong> Transaksi Anda dilindungi dengan enkripsi SSL
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
