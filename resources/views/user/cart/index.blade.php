@extends('layouts.dashboard')

@section('title', 'Keranjang Belanja - Brun Pedia')

@section('page-title', '🛒 Keranjang Belanja')

@section('content')
    <div class="space-y-6 text-sm">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white rounded-lg p-3 md:p-6 shadow-md">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl md:text-2xl font-bold mb-1">🛒 Keranjang Belanja</h1>
                    <p class="text-indigo-100 text-sm md:text-base">Periksa item-item pilihan Anda sebelum checkout</p>
                </div>
                <div class="hidden md:block text-4xl opacity-30">🛒</div>
            </div>
        </div>

        @if($cartItems->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-8">
            <!-- Cart Items Section -->
            <div class="lg:col-span-2">
                <div class="mb-4">
                    <h2 class="text-lg font-bold text-gray-900 mb-3 flex items-center gap-2">
                        📦 Item Anda (<span class="text-indigo-600">{{ $cartItems->count() }}</span>)
                    </h2>
                </div>
                
                <div class="space-y-4 md:space-y-5">
                    @foreach($cartItems as $item)
                        <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden border border-gray-100">
                            <div class="p-3 md:p-4">
                                <div class="flex flex-col sm:flex-row gap-3 md:gap-4">
                                    <!-- Book Cover -->
                                    <div class="flex-shrink-0 w-14 h-20 sm:w-16 sm:h-24 bg-gradient-to-br from-indigo-400 to-indigo-600 rounded-md flex items-center justify-center text-white shadow-sm">
                                        <span class="text-2xl sm:text-3xl">📖</span>
                                    </div>

                                    <!-- Book Info -->
                                    <div class="flex-1 min-w-0 flex flex-col justify-between">
                                        <div>
                                            <h3 class="text-sm md:text-base font-bold text-gray-900 mb-1 line-clamp-2">{{ $item->book->title }}</h3>
                                            <p class="text-gray-600 text-sm mb-2">{{ $item->book->author }}</p>
                                            
                                            <div class="flex flex-col sm:flex-row flex-wrap items-start sm:items-center gap-2 md:gap-3 mb-3">
                                                <span class="text-lg md:text-xl font-bold text-indigo-600">
                                                    Rp {{ number_format($item->book->price, 0, ',', '.') }}
                                                </span>
                                                <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full font-semibold">
                                                    ✓ Stok: {{ $item->book->stock }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Quantity, Subtotal, Delete -->
                                        <div class="flex flex-col xs:flex-row items-start xs:items-center gap-2 md:gap-3">
                                            <!-- Quantity Control -->
                                            <div>
                                                <p class="text-xs text-gray-600 font-semibold mb-1 uppercase">Jumlah</p>
                                                <div class="flex items-center border-2 border-gray-300 rounded-lg overflow-hidden bg-gray-50 w-fit">
                                                    <button class="px-2 py-1 text-gray-600 hover:bg-gray-200 font-bold text-base transition" onclick="decrementQty(this)">−</button>
                                                    <input
                                                        type="number"
                                                        value="{{ $item->quantity }}"
                                                        data-cart-id="{{ $item->id }}"
                                                        class="w-10 md:w-12 text-center border-l border-r border-gray-300 quantity-input font-bold text-gray-900"
                                                        min="1"
                                                        max="{{ $item->book->stock }}"
                                                    >
                                                    <button class="px-2 py-1 text-gray-600 hover:bg-gray-200 font-bold text-base transition" onclick="incrementQty(this)">+</button>
                                                </div>
                                            </div>

                                            <!-- Subtotal -->
                                            <div class="flex-1">
                                                <p class="text-xs text-gray-600 font-semibold mb-1 uppercase">Subtotal</p>
                                                <p class="text-base md:text-lg font-bold text-indigo-600 subtotal" data-price="{{ $item->book->price }}" data-quantity="{{ $item->quantity }}">
                                                    Rp {{ number_format($item->quantity * $item->book->price, 0, ',', '.') }}
                                                </p>
                                            </div>

                                            <!-- Remove Button -->
                                            <div class="mt-1 xs:mt-0 xs:ml-auto">
                                                <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="contents">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition font-semibold text-xs md:text-sm whitespace-nowrap" onclick="return confirm('Hapus buku ini dari keranjang?')">
                                                        🗑️ Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Continue Shopping Button (Mobile) -->
                <div class="mt-8 lg:hidden">
                    <a href="{{ route('katalog.index') }}" class="block w-full bg-gray-100 text-gray-800 px-6 py-4 rounded-xl hover:bg-gray-200 text-center font-semibold transition text-lg">
                        ← Lanjut Belanja
                    </a>
                </div>
            </div>

            <!-- Summary Section (Sticky) -->
            <div class="lg:col-span-1">
                <div class="bg-gradient-to-br from-white to-gray-50 rounded-lg md:rounded-xl shadow-md p-4 md:p-6 sticky top-20 border border-indigo-100">
                    <!-- Header -->
                    <div class="mb-8">
                        <h2 class="text-lg md:text-xl font-bold text-gray-900 flex items-center gap-2">
                                📋 Ringkasan
                            </h2>
                            <p class="text-gray-600 text-xs mt-1">Pesanan Anda</p>
                    </div>

                    <!-- Summary Details -->
                    <div class="space-y-3 md:space-y-4 mb-6 md:mb-8 pb-6 md:pb-8 border-b-2 border-gray-200">
                        <!-- Items Count -->
                        <div class="flex justify-between items-center p-2 bg-indigo-50 rounded-lg">
                            <span class="text-gray-700 font-medium text-xs md:text-sm">Jumlah Item</span>
                            <span class="font-bold text-indigo-600 text-base">{{ $cartItems->count() }}</span>
                        </div>

                        <!-- Total Quantity -->
                        <div class="flex justify-between items-center p-2 bg-blue-50 rounded-lg">
                            <span class="text-gray-700 font-medium text-xs md:text-sm">Total Kuantitas</span>
                            <span class="font-bold text-blue-600 text-base">{{ $cartItems->sum('quantity') }} 📚</span>
                        </div>

                        <!-- Shipping -->
                        <div class="flex justify-between items-center p-3 bg-emerald-50 rounded-lg">
                            <span class="text-gray-700 font-medium text-sm md:text-base">Ongkir</span>
                            <span class="font-bold text-emerald-600 text-lg">Gratis 🎁</span>
                        </div>
                    </div>

                    <!-- Total Price (Highlighted) -->
                    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-lg p-4 mb-4 md:mb-6 shadow-md">
                        <p class="text-xs font-semibold text-indigo-100 mb-1 uppercase tracking-wide">Total Pembayaran</p>
                        <p class="text-2xl md:text-3xl font-bold" id="total-price">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </p>
                    </div>

                    <!-- Checkout Button -->
                    <a href="{{ route('checkout.index') }}" class="block w-full bg-gradient-to-r from-emerald-600 to-emerald-700 text-white px-3 md:px-4 py-2 md:py-3 rounded-lg hover:from-emerald-700 hover:to-emerald-800 text-center font-bold text-sm md:text-base transition shadow-md hover:shadow-lg mb-3 flex items-center justify-center gap-2">
                        💳 Lanjut ke Checkout
                    </a>

                    <!-- Continue Shopping Button (Desktop) -->
                    <a href="{{ route('katalog.index') }}" class="hidden lg:block w-full bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300 text-center font-semibold transition">
                        ← Lanjut Belanja
                    </a>

                    <!-- Info Box -->
                    <div class="mt-6 bg-blue-50 rounded-lg p-4 border-l-4 border-blue-500">
                        <p class="text-gray-700 text-xs md:text-sm leading-relaxed">
                            <strong>💡 Tips:</strong> Periksa kuantitas dan item sebelum checkout. Pastikan semua sudah sesuai!
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @else
        <!-- Empty Cart -->
        <div class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 rounded-xl shadow-md p-6 md:p-10 text-center border border-blue-200 max-w-xl mx-auto">
            <p class="text-4xl md:text-5xl mb-4 animate-bounce">🛒</p>
            <p class="text-xl md:text-2xl font-bold text-gray-900 mb-2">Keranjang Kosong</p>
            <p class="text-gray-600 text-sm mb-3">Belum ada buku di keranjang Anda</p>
            <p class="text-gray-500 mb-6">Mulai jelajahi kategori buku favorit dan temukan yang Anda inginkan!</p>
            <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white rounded-lg hover:shadow-md transition font-semibold text-sm">
                📚 Mulai Belanja Sekarang
            </a>
        </div>
        @endif
    </div>

    <style>
        @keyframes slide-up {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-bounce {
            animation: bounce 2s infinite;
        }
    </style>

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

        // Update subtotal when quantity changes (robust ancestor lookup)
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', function() {
                let ancestor = this.closest('div');
                while (ancestor && !ancestor.querySelector('.subtotal')) {
                    ancestor = ancestor.parentElement;
                    if (!ancestor || ancestor.tagName.toLowerCase() === 'body') break;
                }
                const subtotal = ancestor ? ancestor.querySelector('.subtotal') : null;
                if (subtotal) {
                    const price = parseFloat(subtotal.dataset.price) || 0;
                    const quantity = parseInt(this.value) || 0;
                    subtotal.textContent = 'Rp ' + (price * quantity).toLocaleString('id-ID', {minimumFractionDigits: 0});
                }
            });
        });
    </script>
@endsection
