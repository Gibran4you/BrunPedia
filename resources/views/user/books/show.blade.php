@extends('layouts.app')

@section('title', $book->title . ' - Brun Pedia')

@section('content')
    <!-- Breadcrumb -->
    <nav class="mb-6 flex items-center space-x-2 text-gray-600">
        <a href="/" class="hover:text-blue-600">Home</a>
        <span>→</span>
        <a href="/books" class="hover:text-blue-600">Katalog</a>
        <span>→</span>
        <a href="/books?category={{ $book->category->id }}" class="hover:text-blue-600">{{ $book->category->name }}</a>
        <span>→</span>
        <span class="text-gray-900">{{ $book->title }}</span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Book Image -->
        <div>
            <div class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg h-96 flex items-center justify-center text-white text-8xl sticky top-24">
                📖
            </div>
            <div class="mt-4 text-gray-600 text-sm">
                <p><strong>ISBN:</strong> {{ $book->isbn ?? 'Tidak ada' }}</p>
                <p><strong>Kategori:</strong> {{ $book->category->name }}</p>
            </div>
        </div>

        <!-- Book Details -->
        <div class="md:col-span-2">
            <!-- Title & Author -->
            <h1 class="text-4xl font-bold text-gray-900 mb-2">{{ $book->title }}</h1>
            <p class="text-xl text-gray-600 mb-6">oleh <strong>{{ $book->author }}</strong></p>

            <!-- Rating & Reviews (placeholder) -->
            <div class="flex items-center mb-6">
                <div class="flex text-yellow-400">
                    <span>⭐</span>
                    <span>⭐</span>
                    <span>⭐</span>
                    <span>⭐</span>
                    <span>⭐</span>
                </div>
                <span class="text-gray-600 ml-2">(250 ulasan)</span>
            </div>

            <!-- Price & Stock -->
            <div class="bg-gray-100 rounded-lg p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-gray-700">Harga:</span>
                    <span class="text-4xl font-bold text-blue-600">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-700">Stok Tersedia:</span>
                    <span class="text-2xl font-bold {{ $book->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $book->stock > 0 ? $book->stock . ' Buku' : 'Habis' }}
                    </span>
                </div>
            </div>

            <!-- Quantity & Action -->
            @if($book->stock > 0)
                <div class="mb-6">
                    @auth
                        <form action="{{ route('cart.add', $book->id) }}" method="POST" class="contents" id="addToCartForm">
                            @csrf
                            <div class="flex items-center gap-4 mb-4">
                                <label for="quantity" class="text-gray-700 font-semibold">Jumlah:</label>
                                <div class="flex items-center border border-gray-300 rounded">
                                    <button type="button" class="px-3 py-2 text-gray-600 hover:bg-gray-100" onclick="decreaseQty()">−</button>
                                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $book->stock }}" class="w-16 text-center border-l border-r border-gray-300">
                                    <button type="button" class="px-3 py-2 text-gray-600 hover:bg-gray-100" onclick="increaseQty()">+</button>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <button type="submit" class="bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 font-bold text-lg transition">
                                    🛒 Tambah ke Keranjang
                                </button>
                                <a href="/cart" class="bg-green-600 text-white py-3 rounded-lg hover:bg-green-700 font-bold text-lg text-center transition">
                                    💳 Lihat Keranjang
                                </a>
                            </div>
                        </form>
                    @else
                        <div class="bg-yellow-50 border-2 border-yellow-200 px-6 py-4 rounded-lg mb-6">
                            <p class="text-yellow-800 mb-4">Silakan login terlebih dahulu untuk menambah buku ke keranjang.</p>
                            <div class="flex gap-3">
                                <a href="{{ route('login') }}" class="flex-1 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-bold text-center transition">
                                    🔐 Login
                                </a>
                                <a href="{{ route('register') }}" class="flex-1 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 font-bold text-center transition">
                                    📝 Daftar
                                </a>
                            </div>
                        </div>
                    @endauth
                </div>
            @else
                <div class="bg-red-100 text-red-800 px-6 py-4 rounded-lg mb-6 text-center">
                    <p class="text-lg font-bold">Stok Habis</p>
                    <p class="text-sm">Produk saat ini tidak tersedia.</p>
                </div>
            @endif

            <!-- Description -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Deskripsi Buku</h2>
                <p class="text-gray-700 leading-relaxed">
                    {{ $book->description ?? 'Deskripsi tidak tersedia' }}
                </p>
            </div>

            <!-- Back Button -->
            <a href="/books" class="inline-block bg-gray-300 text-gray-800 px-6 py-2 rounded-lg hover:bg-gray-400 transition">
                ← Kembali ke Katalog
            </a>
        </div>
    </div>

    <!-- Related Books -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Buku Lainnya di Kategori {{ $book->category->name }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($book->category->books()->where('id', '!=', $book->id)->take(4)->get() as $relatedBook)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="bg-gradient-to-br from-blue-400 to-blue-600 h-40 flex items-center justify-center text-white text-3xl">
                        📖
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-2">{{ $relatedBook->title }}</h3>
                        <p class="text-sm text-gray-600 mb-2">{{ $relatedBook->author }}</p>
                        <p class="text-lg font-bold text-blue-600 mb-3">Rp {{ number_format($relatedBook->price, 0, ',', '.') }}</p>
                        <a href="/books/{{ $relatedBook->id }}" class="block w-full bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700 text-center font-semibold text-sm transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        function increaseQty() {
            const input = document.getElementById('quantity');
            const max = parseInt(input.max);
            const current = parseInt(input.value);
            if (current < max) {
                input.value = current + 1;
            }
        }

        function decreaseQty() {
            const input = document.getElementById('quantity');
            const current = parseInt(input.value);
            if (current > 1) {
                input.value = current - 1;
            }
        }
    </script>
@endsection
