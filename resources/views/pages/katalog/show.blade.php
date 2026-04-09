@extends('layouts.dashboard')

@section('title', $book->title . ' - Brun Pedia')

@section('page-title', '📖 Detail Buku')

@section('content')
<div class="space-y-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center space-x-2 text-gray-600">
        <a href="{{ route('katalog.index') }}" class="hover:text-indigo-600 transition">📚 Katalog</a>
        <span>→</span>
        <a href="{{ route('katalog.index', ['category' => $book->category->id]) }}" class="hover:text-indigo-600 transition">{{ $book->category->name }}</a>
        <span>→</span>
        <span class="text-gray-900 font-semibold">{{ $book->title }}</span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
        <!-- Book Image -->
        <div>
            <div class="bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl h-96 flex items-center justify-center text-white overflow-hidden sticky top-24 shadow-xl">
                @if($book->cover_image && \Storage::disk('public')->exists($book->cover_image))
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                @else
                    <div class="text-center">
                        <div class="text-8xl mb-2">📖</div>
                        <p class="text-sm opacity-75">Belum ada sampul</p>
                    </div>
                @endif
            </div>
            <div class="mt-6 bg-gray-50 rounded-xl p-6 border border-gray-200">
                <p class="text-sm text-gray-600 mb-2"><strong>ISBN:</strong></p>
                <p class="font-mono text-lg font-semibold text-gray-900">{{ $book->isbn ?? 'Tidak ada' }}</p>
                
                <p class="text-sm text-gray-600 mt-4 mb-2"><strong>Kategori:</strong></p>
                <span class="inline-block px-4 py-2 bg-indigo-100 text-indigo-800 rounded-lg font-semibold">{{ $book->category->name }}</span>
            </div>
        </div>

        <!-- Book Details -->
        <div class="md:col-span-2">
            <!-- Title & Author -->
            <h1 class="text-5xl font-bold text-gray-900 mb-3">{{ $book->title }}</h1>
            <p class="text-2xl text-gray-600 mb-8">Oleh <strong class="text-indigo-600">{{ $book->author }}</strong></p>

            <!-- Rating & Reviews -->
            <div class="flex items-center gap-4 mb-8 pb-8 border-b-2 border-gray-200">
                <div class="flex text-yellow-400 text-2xl">
                    <span>⭐</span>
                    <span>⭐</span>
                    <span>⭐</span>
                    <span>⭐</span>
                    <span>⭐</span>
                </div>
                <span class="text-gray-600 font-semibold">(250 ulasan)</span>
            </div>

            <!-- Price & Stock -->
            <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl p-8 mb-8 border-2 border-indigo-200">
                <div class="flex items-center justify-between mb-6">
                    <span class="text-lg text-gray-700 font-semibold">Harga:</span>
                    <span class="text-5xl font-bold text-indigo-600">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-lg text-gray-700 font-semibold">Stok Tersedia:</span>
                    @if($book->stock > 0)
                        <span class="text-3xl font-bold text-green-600">{{ $book->stock }} Buku</span>
                    @else
                        <span class="text-3xl font-bold text-red-600">Habis</span>
                    @endif
                </div>
            </div>

            <!-- Quantity & Action -->
            @if($book->stock > 0)
                <div class="mb-8">
                    @auth
                        <form action="{{ route('cart.add', $book->id) }}" method="POST" id="addToCartForm" class="space-y-6">
                            @csrf
                            <div>
                                <label for="quantity" class="text-lg text-gray-700 font-semibold block mb-3">Jumlah yang ingin dibeli:</label>
                                <div class="flex items-center gap-3">
                                    <button type="button" class="px-5 py-3 bg-gray-200 text-gray-800 hover:bg-gray-300 font-bold text-xl rounded-lg transition" onclick="decreaseQty()">−</button>
                                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $book->stock }}" class="w-20 py-3 text-center border-2 border-gray-300 rounded-lg font-bold text-lg focus:outline-none focus:border-indigo-600">
                                    <button type="button" class="px-5 py-3 bg-gray-200 text-gray-800 hover:bg-gray-300 font-bold text-xl rounded-lg transition" onclick="increaseQty()">+</button>
                                    <span class="text-sm text-gray-600 ml-4">Maksimal {{ $book->stock }} buku</span>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <button type="submit" class="bg-gradient-to-r from-indigo-600 to-indigo-700 text-white py-4 rounded-xl hover:shadow-lg transition font-bold text-lg flex items-center justify-center gap-2 shadow-lg">
                                    🛒 Tambah ke Keranjang
                                </button>
                                <a href="{{ route('cart.index') }}" class="bg-gradient-to-r from-emerald-600 to-emerald-700 text-white py-4 rounded-xl hover:shadow-lg transition font-bold text-lg text-center flex items-center justify-center gap-2 shadow-lg">
                                    💳 Lihat Keranjang
                                </a>
                            </div>
                            
                            <!-- Wishlist Button -->
                            <div class="pt-4 border-t-2 border-gray-200">
                                <form action="{{ route('wishlist.toggle', $book->id) }}" method="POST" class="inline-block w-full">
                                    @csrf
                                    <button type="submit" class="w-full bg-pink-50 text-pink-600 border-2 border-pink-300 py-3 rounded-xl hover:bg-pink-100 transition font-bold text-lg flex items-center justify-center gap-2">
                                        ❤️ {{ $isWishlisted ? 'Hapus dari Wishlist' : 'Tambah ke Wishlist' }}
                                    </button>
                                </form>
                            </div>
                        </form>
                    @else
                        <div class="bg-amber-50 border-2 border-amber-300 px-8 py-6 rounded-xl mb-6">
                            <p class="text-amber-800 mb-6 font-semibold text-lg">Silakan login untuk menambah buku ke keranjang</p>
                            <div class="flex gap-4 flex-col md:flex-row">
                                <a href="{{ route('login') }}" class="flex-1 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 font-bold text-center transition">
                                    🔐 Login
                                </a>
                                <a href="{{ route('register') }}" class="flex-1 bg-emerald-600 text-white px-6 py-3 rounded-lg hover:bg-emerald-700 font-bold text-center transition">
                                    📝 Daftar
                                </a>
                            </div>
                        </div>
                    @endauth
                </div>
            @else
                <div class="bg-red-50 border-2 border-red-300 px-8 py-6 rounded-xl mb-8 text-center">
                    <p class="text-2xl font-bold text-red-800 mb-2">Stok Habis</p>
                    <p class="text-red-700">Produk saat ini tidak tersedia.</p>
                </div>
            @endif

            <!-- Description -->
            <div class="mb-8 bg-white rounded-xl p-8 border border-gray-200">
                <h2 class="text-3xl font-bold text-gray-900 mb-6 flex items-center gap-2">📖 Deskripsi Buku</h2>
                <p class="text-gray-700 leading-relaxed text-lg line-height-relaxed">
                    {{ $book->description ?? 'Deskripsi tidak tersedia' }}
                </p>
            </div>

            <!-- Reviews Section -->
            <div class="mb-8 bg-white rounded-xl p-8 border border-gray-200">
                <h2 class="text-3xl font-bold text-gray-900 mb-8 flex items-center gap-2">⭐ Ulasan Pembaca</h2>

                @auth
                    <!-- Add Review Form -->
                    <div class="mb-8 pb-8 border-b-2 border-gray-200">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">Tulis Ulasan Anda</h3>
                        <form action="{{ route('reviews.store', $book->id) }}" method="POST" class="space-y-4">
                            @csrf
                            
                            <!-- Rating -->
                            <div>
                                <label class="block text-lg font-bold text-gray-800 mb-3">Rating:</label>
                                <div class="flex gap-3">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="cursor-pointer group">
                                            <input type="radio" name="rating" value="{{ $i }}" class="sr-only" required>
                                            <span class="text-5xl transition group-hover:scale-125 transform" id="star{{ $i }}">☆</span>
                                        </label>
                                    @endfor
                                </div>
                                @error('rating')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Review Text -->
                            <div>
                                <label for="review_text" class="block text-lg font-bold text-gray-800 mb-3">Ulasan:</label>
                                <textarea name="review_text" id="review_text" rows="5" placeholder="Bagikan pengalaman Anda membaca buku ini..." required
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-200 transition">{{ old('review_text') }}</textarea>
                                <p class="text-sm text-gray-600 mt-2">Minimal 10 karakter</p>
                                @error('review_text')
                                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="bg-gradient-to-r from-indigo-600 to-indigo-700 text-white px-8 py-3 rounded-lg hover:shadow-lg transition font-bold text-lg">
                                ✅ Kirim Ulasan
                            </button>
                        </form>
                    </div>
                @endauth

                <!-- Reviews List -->
                <div class="space-y-6">
                    @forelse($book->reviews ?? [] as $review)
                        <div class="p-6 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <p class="font-bold text-gray-900">{{ $review->user->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $review->created_at->diffForHumans() }}</p>
                                </div>
                                <div class="flex text-yellow-400 text-lg">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $review->rating ? '⭐' : '☆' }}</span>
                                    @endfor
                                </div>
                            </div>
                            <p class="text-gray-700 leading-relaxed">{{ $review->review_text }}</p>
                        </div>
                    @empty
                        <p class="text-center text-gray-600 py-8">Belum ada ulasan. Jadilah yang pertama!</p>
                    @endforelse
                </div>
            </div>

            <!-- Back Button -->
            <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition font-semibold">
                ← Kembali ke Katalog
            </a>
        </div>
    </div>

    <!-- Related Books -->
    @if($relatedBooks->count() > 0)
        <div class="mt-16 pt-8 border-t-2 border-gray-200">
            <h2 class="text-4xl font-bold text-gray-900 mb-3">📚 Buku Lainnya: {{ $book->category->name }}</h2>
            <p class="text-gray-600 mb-8">Koleksi buku populer dari kategori yang sama</p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($relatedBooks as $relatedBook)
                    <div class="group bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100">
                        <div class="bg-gradient-to-br from-blue-400 to-blue-600 h-56 flex items-center justify-center text-white overflow-hidden relative">
                            @if($relatedBook->cover_image && \Storage::disk('public')->exists($relatedBook->cover_image))
                                <img src="{{ asset('storage/' . $relatedBook->cover_image) }}" alt="{{ $relatedBook->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            @else
                                <div class="text-center">
                                    <div class="text-6xl">📖</div>
                                </div>
                            @endif
                            <div class="absolute top-3 right-3">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold
                                    {{ $relatedBook->stock > 5 ? 'bg-green-500' : ($relatedBook->stock > 0 ? 'bg-yellow-500' : 'bg-red-500') }} text-white">
                                    {{ $relatedBook->stock > 0 ? $relatedBook->stock . ' stok' : 'Habis' }}
                                </span>
                            </div>
                        </div>
                        <div class="p-5">
                            <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-indigo-600 transition">{{ $relatedBook->title }}</h3>
                            <p class="text-sm text-gray-600 mb-3">{{ $relatedBook->author }}</p>
                            <p class="text-2xl font-bold text-indigo-600 mb-4">Rp {{ number_format($relatedBook->price, 0, ',', '.') }}</p>
                            <a href="{{ route('katalog.show', $relatedBook->id) }}" class="block w-full bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 text-center font-semibold transition">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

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
