@extends('layouts.user')

@section('title', 'Keranjang Belanja - Brun Pedia')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Cart Items Section -->
        <div class="lg:col-span-2">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">🛒 Keranjang Belanja</h1>

            @if($cartItems->count() > 0)
                <div class="space-y-4">
                    @foreach($cartItems as $item)
                        <div class="bg-white rounded-lg shadow-md p-6 flex items-center justify-between gap-4 hover:shadow-lg transition">
                            <!-- Book Info -->
                            <div class="flex-1">
                                <h3 class="text-lg font-bold text-gray-900">{{ $item->book->title }}</h3>
                                <p class="text-gray-600 text-sm mb-2">{{ $item->book->author }}</p>
                                <div class="flex items-center gap-4">
                                    <span class="text-xl font-bold text-blue-600">
                                        Rp {{ number_format($item->book->price, 0, ',', '.') }}
                                    </span>
                                    <span class="text-sm text-gray-500">
                                        Stok: {{ $item->book->stock }}
                                    </span>
                                </div>
                            </div>

                            <!-- Quantity Control -->
                            <div class="flex items-center gap-4">
                                <div class="flex items-center border border-gray-300 rounded">
                                    <button class="px-3 py-2 text-gray-600 hover:bg-gray-100" onclick="decrementQty(this)">−</button>
                                    <input
                                        type="number"
                                        value="{{ $item->quantity }}"
                                        data-cart-id="{{ $item->id }}"
                                        class="w-16 text-center border-l border-r border-gray-300 quantity-input"
                                        min="1"
                                        max="{{ $item->book->stock }}"
                                    >
                                    <button class="px-3 py-2 text-gray-600 hover:bg-gray-100" onclick="incrementQty(this)">+</button>
                                </div>

                                <!-- Subtotal -->
                                <div class="text-right min-w-[120px]">
                                    <p class="text-sm text-gray-600">Subtotal:</p>
                                    <p class="text-lg font-bold text-blue-600 subtotal" data-price="{{ $item->book->price }}" data-quantity="{{ $item->quantity }}">
                                        Rp {{ number_format($item->quantity * $item->book->price, 0, ',', '.') }}
                                    </p>
                                </div>

                                <!-- Remove Button -->
                                <form action="/cart/{{ $item->id }}" method="POST" class="contents">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 text-xl" onclick="return confirm('Hapus dari keranjang?')">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <p class="text-4xl mb-4">🛒</p>
                    <p class="text-xl text-gray-600 mb-4">Keranjang kamu kosong</p>
                    <p class="text-gray-500 mb-6">Mulai belanja buku favorit kamu sekarang!</p>
                    <a href="/books" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                        Mulai Belanja
                    </a>
                </div>
            @endif
        </div>

        <!-- Summary Section -->
        @if($cartItems->count() > 0)
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">📋 Ringkasan</h2>

                    <!-- Items Count -->
                    <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-200">
                        <span class="text-gray-600">Jumlah Item:</span>
                        <span class="font-bold">{{ $cartItems->count() }}</span>
                    </div>

                    <!-- Total Items -->
                    <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-200">
                        <span class="text-gray-600">Total Quantity:</span>
                        <span class="font-bold">{{ $cartItems->sum('quantity') }}</span>
                    </div>

                    <!-- Total Price -->
                    <div class="flex justify-between items-center mb-6 pb-6 border-b border-gray-200">
                        <span class="text-lg font-bold text-gray-900">Total Harga:</span>
                        <span class="text-2xl font-bold text-blue-600" id="total-price">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <!-- Checkout Button -->
                    <a href="/checkout" class="block w-full bg-gradient-to-r from-green-600 to-green-700 text-white px-6 py-3 rounded-lg hover:from-green-700 hover:to-green-800 text-center font-bold text-lg transition">
                        💳 Lanjut ke Checkout
                    </a>

                    <!-- Continue Shopping -->
                    <a href="/books" class="block w-full bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300 text-center font-semibold mt-3 transition">
                        Lanjut Belanja
                    </a>
                </div>

                <!-- Info Box -->
                <div class="mt-4 bg-blue-50 rounded-lg p-4 border-l-4 border-blue-600">
                    <p class="text-gray-700 text-sm">
                        <strong>💡 Tips:</strong> Periksa kembali pesanan kamu sebelum checkout untuk memastikan semuanya benar.
                    </p>
                </div>
            </div>
        @endif
    </div>

    <script>
        // Update quantity via form submission
        function updateQuantity(input) {
            const cartId = input.dataset.cartId;
            const quantity = input.value;

            // Validate
            if (quantity < 1) {
                input.value = input.dataset.oldValue || 1;
                return;
            }

            // Create form and submit
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/cart/${cartId}`;
            form.innerHTML = `
                @csrf
                @method('PUT')
                <input type="hidden" name="quantity" value="${quantity}">
            `;
            document.body.appendChild(form);
            form.submit();
        }

        function incrementQty(btn) {
            const input = btn.nextElementSibling;
            const max = parseInt(input.max);
            const current = parseInt(input.value);
            if (current < max) {
                input.value = current + 1;
                updateQuantity(input);
            }
        }

        function decrementQty(btn) {
            const input = btn.nextElementSibling;
            const current = parseInt(input.value);
            if (current > 1) {
                input.value = current - 1;
                updateQuantity(input);
            }
        }

        // Update subtotal when quantity changes
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', function() {
                const subtotal = this.closest('.flex').querySelector('.subtotal');
                const price = parseFloat(subtotal.dataset.price);
                const quantity = parseInt(this.value);
                subtotal.textContent = `Rp ${(price * quantity).toLocaleString('id-ID', {style: 'currency', currency: 'IDR', minimumFractionDigits: 0})}`;
            });
        });
    </script>
@endsection
