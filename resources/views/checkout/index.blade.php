@extends('layouts.user')

@section('title', 'Checkout - Brun Pedia')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8 text-gray-800">Checkout</h1>

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <h3 class="font-semibold text-red-800 mb-2">⚠️ Kesalahan:</h3>
                <ul class="text-red-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left: Checkout Form -->
            <div class="lg:col-span-2">
                <form action="{{ route('checkout.process') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Personal Information -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-bold mb-4 text-gray-800">📋 Informasi Penerima</h2>

                        <div class="space-y-4">
                            <!-- Recipient Name -->
                            <div>
                                <label for="recipient_name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nama Penerima *
                                </label>
                                <input type="text" id="recipient_name" name="recipient_name"
                                    value="{{ old('recipient_name', $user->name) }}"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    required>
                                @error('recipient_name')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone Number -->
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nomor Telepon *
                                </label>
                                <input type="tel" id="phone" name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="081234567890"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    required>
                                @error('phone')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-bold mb-4 text-gray-800">📍 Alamat Pengiriman</h2>

                        <div class="space-y-4">
                            <!-- Address -->
                            <div>
                                <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Alamat Lengkap *
                                </label>
                                <textarea id="address" name="address" rows="3"
                                    placeholder="Jl. Contoh No. 123, Kelurahan, Kecamatan"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    required>{{ old('address') }}</textarea>
                                @error('address')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Province -->
                            <div>
                                <label for="province" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Provinsi *
                                </label>
                                <input type="text" id="province" name="province" value="{{ old('province') }}"
                                    placeholder="Jawa Timur"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    required>
                                @error('province')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- City -->
                            <div>
                                <label for="city" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Kota *
                                </label>
                                <input type="text" id="city" name="city" value="{{ old('city') }}"
                                    placeholder="Jakarta"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    required>
                                @error('city')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Postal Code -->
                            <div>
                                <label for="postal_code" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Kode Pos *
                                </label>
                                <input type="text" id="postal_code" name="postal_code"
                                    value="{{ old('postal_code') }}"
                                    placeholder="12345"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    required>
                                @error('postal_code')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-xl font-bold mb-4 text-gray-800">💳 Metode Pembayaran</h2>

                        <div class="space-y-3">
                            @forelse ($paymentMethods as $value => $method)
                                <label class="flex flex-col sm:flex-row sm:items-center p-3 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition payment-method-option"
                                    data-value="{{ $value }}">
                                    <div class="flex items-center gap-3">
                                        <input type="radio" name="payment_method" value="{{ $value }}"
                                            {{ old('payment_method') === $value ? 'checked' : '' }}
                                            class="w-4 h-4 text-blue-600 payment-method-radio" required>
                                        <span class="ml-3 font-semibold text-gray-700">{{ $method['label'] ?? $method }}</span>
                                    </div>
                                    @if(!empty($method['details']))
                                        <span class="ml-7 sm:ml-0 mt-2 sm:mt-0 text-sm text-gray-500">{{ $method['details'] }}</span>
                                    @endif
                                </label>
                            @empty
                                <p class="text-gray-600">Metode pembayaran tidak tersedia</p>
                            @endforelse
                        </div>
                        @error('payment_method')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-bold mb-4 text-gray-800">📝 Catatan (Opsional)</h2>
                        <textarea id="notes" name="notes" rows="2" placeholder="Catatan untuk penjual atau kurir..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4">
                        <a href="{{ route('cart.index') }}"
                            class="flex-1 px-6 py-3 bg-gray-300 text-gray-800 font-semibold rounded-lg hover:bg-gray-400 transition text-center">
                            ← Kembali ke Keranjang
                        </a>
                        <button type="submit"
                            class="flex-1 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                            ✓ Buat Order
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right: Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6 sticky top-20">
                    <h2 class="text-xl font-bold mb-4 text-gray-800">📦 Ringkasan Pesanan</h2>

                    <!-- Cart Items List -->
                    <div class="space-y-3 mb-4 max-h-96 overflow-y-auto">
                        @foreach ($cartItems as $item)
                            <div class="flex justify-between items-start pb-3 border-b border-gray-200">
                                <div class="flex-1">
                                    <p class="font-semibold text-gray-800">{{ $item->book->title }}</p>
                                    <p class="text-sm text-gray-600">Qty: {{ $item->quantity }}</p>
                                    <p class="text-sm font-semibold text-blue-600">
                                        Rp {{ number_format($item->book->price, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-gray-800">
                                        Rp {{ number_format($item->quantity * $item->book->price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Total -->
                    <div class="border-t-2 border-gray-800 pt-4">
                        <div class="flex justify-between items-center mb-4">
                            <p class="text-lg font-bold text-gray-800">Total Harga:</p>
                            <p class="text-2xl font-bold text-blue-600">
                                Rp {{ number_format($totalPrice, 0, ',', '.') }}
                            </p>
                        </div>

                        <!-- Info -->
                        <div class="bg-blue-50 rounded-lg p-3 text-sm text-gray-700 space-y-1">
                            <p>✓ @count($cartItems) produk</p>
                            <p>✓ Ongkos kirim sesuai lokasi</p>
                            <p>✓ Dijamin aman</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Styling payment method radio buttons
            document.addEventListener('DOMContentLoaded', function() {
                const paymentOptions = document.querySelectorAll('.payment-method-option');
                const paymentRadios = document.querySelectorAll('.payment-method-radio');

                paymentRadios.forEach(radio => {
                    radio.addEventListener('change', function() {
                        paymentOptions.forEach(option => {
                            option.classList.remove('border-blue-500', 'bg-blue-50');
                            option.classList.add('border-gray-200');
                        });
                        if (this.checked) {
                            this.closest('label').classList.add('border-blue-500', 'bg-blue-50');
                            this.closest('label').classList.remove('border-gray-200');
                        }
                    });
                });

                // Apply styling to checked radio on page load
                paymentRadios.forEach(radio => {
                    if (radio.checked) {
                        radio.closest('label').classList.add('border-blue-500', 'bg-blue-50');
                        radio.closest('label').classList.remove('border-gray-200');
                    }
                });
            });

            // Helper untuk format currency
            function formatCurrency(value) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                }).format(value);
            }
        </script>
    @endpush
@endsection
