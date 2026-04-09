@extends('layouts.guest')

@section('title', 'Home - Brun Pedia')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 via-blue-500 to-indigo-600 rounded-xl overflow-hidden mb-12 shadow-lg">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center px-6 sm:px-8 lg:px-12 py-12 md:py-16">
            <!-- Left Side - Text -->
            <div>
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 leading-tight">
                    Temukan Dunia Buku yang Menakjubkan
                </h1>
                <p class="text-blue-100 text-lg mb-8">
                    Jelajahi ribuan pilihan buku dari berbagai kategori, penulis terbaik, dan harga terjangkau. Belanja buku favorit kamu dengan aman dan nyaman hanya di Brun Pedia.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('katalog.index') }}" class="px-8 py-3 bg-white text-blue-600 rounded-lg font-bold hover:bg-gray-100 transition text-center">
                        🛍️ Mulai Belanja
                    </a>
                    <button class="px-8 py-3 bg-blue-700 text-white rounded-lg font-bold hover:bg-blue-800 transition">
                        📖 Pelajari Lebih Lanjut
                    </button>
                </div>
                <!-- Stats -->
                <div class="flex gap-8 mt-12">
                    <div>
                        <p class="text-3xl font-bold text-white">100+</p>
                        <p class="text-blue-100">Judul Buku</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-white">5000+</p>
                        <p class="text-blue-100">Pembeli Puas</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-white">24/7</p>
                        <p class="text-blue-100">Customer Support</p>
                    </div>
                </div>
            </div>

            <!-- Right Side - Hero Image -->
            <div class="hidden md:flex items-center justify-center">
                <div class="relative">
                    <!-- Floating Books Animation -->
                    <div class="text-9xl opacity-80 animate-bounce">📚</div>
                    <div class="absolute top-10 right-10 text-7xl opacity-60" style="animation: bounce 2s infinite 0.5s;">📕</div>
                    <div class="absolute bottom-10 left-10 text-7xl opacity-60" style="animation: bounce 2s infinite 1s;">📗</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Section (Mobile) -->
    <div class="md:hidden mb-8">
        <form action="{{ route('katalog.index') }}" method="GET" class="relative">
            <input
                type="text"
                name="search"
                placeholder="Cari buku di sini..."
                class="w-full px-4 py-3 rounded-lg border-2 border-gray-300 focus:outline-none focus:border-blue-500"
            >
            <button type="submit" class="absolute right-3 top-3.5 text-gray-400 text-xl">🔍</button>
        </form>
    </div>

    <!-- Categories Section -->
    <section class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-3xl font-bold text-gray-900">🏷️ Kategori Buku</h2>
            <a href="{{ route('katalog.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold">Lihat Semua →</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('katalog.index', ['category' => $category->id]) }}" class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg hover:scale-105 transition group">
                    <!-- Category Icon (Placeholder) -->
                    <div class="text-5xl mb-3 group-hover:scale-110 transition">
                        @switch($category->name)
                            @case('Fiksi')
                                📖
                                @break
                            @case('Non-Fiksi')
                                📚
                                @break
                            @case('Teknologi')
                                💻
                                @break
                            @case('Bisnis')
                                💼
                                @break
                            @case('Self-Help')
                                🌟
                                @break
                            @case('Komik')
                                😄
                                @break
                            @default
                                📕
                        @endswitch
                    </div>
                    <h3 class="font-bold text-gray-900 mb-1">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-600">{{ $category->books_count }} buku</p>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Featured/Latest Books Section -->
    <section class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-3xl font-bold text-gray-900">✨ Buku Terbaru</h2>
            <a href="{{ route('katalog.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold">Lihat Semua →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredBooks as $book)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition group">
                    <!-- Book Cover -->
                    <div class="bg-gradient-to-br from-blue-400 to-blue-600 h-48 flex items-center justify-center text-white overflow-hidden group-hover:scale-105 transition">
                        @if($book->cover_image && \Storage::disk('public')->exists($book->cover_image))
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-center">
                                <div class="text-6xl">📖</div>
                            </div>
                        @endif
                    </div>

                    <!-- Book Info -->
                    <div class="p-5">
                        <!-- Title -->
                        <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-2 h-14">
                            {{ $book->title }}
                        </h3>

                        <!-- Author & Category -->
                        <p class="text-sm text-gray-600 mb-1">{{ $book->author }}</p>
                        <p class="text-xs text-gray-500 mb-3">{{ $book->category->name }}</p>

                        <!-- Price & Stock -->
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-lg font-bold text-blue-600">
                                Rp {{ number_format($book->price, 0, ',', '.') }}
                            </span>
                            <span class="text-xs font-semibold {{ $book->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} px-2 py-1 rounded-full">
                                {{ $book->stock > 0 ? 'Tersedia' : 'Habis' }}
                            </span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-2">
                            <a href="{{ route('katalog.show', $book->id) }}" class="flex-1 bg-gray-200 text-gray-800 px-3 py-2 rounded hover:bg-gray-300 text-center text-sm font-semibold transition">
                                Detail
                            </a>
                            @if($book->stock > 0)
                                @auth
                                    <form action="{{ route('cart.add', $book->id) }}" method="POST" class="flex-1 contents">
                                        @csrf
                                        <button type="submit" class="flex-1 bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700 text-sm font-semibold transition">
                                            🛒 Keranjang
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="flex-1 bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700 text-center text-sm font-semibold transition">
                                        🔐 Login
                                    </a>
                                @endauth
                            @else
                                <button disabled class="flex-1 bg-gray-300 text-gray-500 px-3 py-2 rounded text-sm font-semibold cursor-not-allowed">
                                    Habis
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Top Books / Best Sellers Section -->
    <section class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-3xl font-bold text-gray-900">🔥 Stok Terbanyak</h2>
            <a href="{{ route('katalog.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold">Lihat Semua →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($topBooks as $book)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition group">
                    <!-- Book Cover -->
                    <div class="bg-gradient-to-br from-indigo-400 to-indigo-600 h-40 flex items-center justify-center text-white overflow-hidden group-hover:scale-110 transition">
                        @if($book->cover_image && \Storage::disk('public')->exists($book->cover_image))
                            <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-5xl">📚</div>
                        @endif
                    </div>

                    <!-- Book Info -->
                    <div class="p-4">
                        <h3 class="text-base font-bold text-gray-900 mb-1 line-clamp-2 h-12">
                            {{ $book->title }}
                        </h3>
                        <p class="text-sm text-gray-600 mb-2">{{ $book->author }}</p>

                        <!-- Price -->
                        <p class="text-lg font-bold text-blue-600 mb-3">
                            Rp {{ number_format($book->price, 0, ',', '.') }}
                        </p>

                        <!-- Stock Bar -->
                        <div class="mb-4">
                            <p class="text-xs text-gray-600 mb-1">Stok: {{ $book->stock }} tersedia</p>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full" style="width: {{ min($book->stock / 50 * 100, 100) }}%"></div>
                            </div>
                        </div>

                        <!-- CTA -->
                        <a href="{{ route('katalog.show', $book->id) }}" class="block w-full bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700 text-center text-sm font-semibold transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- Promotional Section -->
    <section class="bg-gradient-to-r from-yellow-50 to-orange-50 rounded-xl p-8 mb-12 border-2 border-yellow-200">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
            <div>
                <p class="text-4xl mb-2">🚚</p>
                <h3 class="font-bold text-lg text-gray-900 mb-1">Pengiriman Gratis</h3>
                <p class="text-gray-600 text-sm">Untuk pembelian di atas Rp 100.000</p>
            </div>
            <div>
                <p class="text-4xl mb-2">🔄</p>
                <h3 class="font-bold text-lg text-gray-900 mb-1">Garansi Kepuasan</h3>
                <p class="text-gray-600 text-sm">Kembalikan dalam 14 hari tanpa pertanyaan</p>
            </div>
            <div>
                <p class="text-4xl mb-2">💬</p>
                <h3 class="font-bold text-lg text-gray-900 mb-1">Dukungan 24/7</h3>
                <p class="text-gray-600 text-sm">Tim kami siap membantu Anda kapan saja</p>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="bg-blue-600 rounded-xl p-8 sm:p-12 text-center text-white mb-12">
        <h2 class="text-3xl font-bold mb-3">📧 Dapatkan Promo Eksklusif</h2>
        <p class="mb-6 text-blue-100 max-w-2xl mx-auto">
            Berlangganan newsletter kami untuk mendapatkan penawaran spesial, diskon, dan update buku terbaru langsung ke email kamu.
        </p>
        <form class="flex gap-2 max-w-md mx-auto">
            <input type="email" placeholder="Masukkan email kamu" class="flex-1 px-4 py-3 rounded-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-300">
            <button type="submit" class="px-6 py-3 bg-white text-blue-600 font-bold rounded-lg hover:bg-gray-100 transition">
                Daftar
            </button>
        </form>
    </section>
</div>
@endsection
