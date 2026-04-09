@extends('layouts.app')

@section('title', 'Katalog Buku - Brun Pedia')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Sidebar Filter -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold mb-4">Filter Kategori</h3>
                <div class="space-y-2">
                    <a href="/books" class="block px-4 py-2 rounded-lg {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        Semua Kategori
                    </a>
                    @foreach($categories as $category)
                        <a href="/books?category={{ $category->id }}" class="block px-4 py-2 rounded-lg {{ request('category') == $category->id ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                            {{ $category->name }}
                            <span class="text-sm">({{ $category->books_count }})</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Katalog Buku</h1>
                <p class="text-gray-600">
                    @if(request('search'))
                        Hasil pencarian: "<strong>{{ request('search') }}</strong>"
                    @elseif(request('category'))
                        Kategori: <strong>{{ $books->first()?->category->name ?? 'Tidak ada' }}</strong>
                    @else
                        Temukan buku favorit kamu di sini
                    @endif
                </p>
            </div>

            <!-- Books Grid -->
            @if($books->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($books as $book)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                            <!-- Book Image Placeholder -->
                            <div class="bg-gradient-to-br from-blue-400 to-blue-600 h-48 flex items-center justify-center text-white text-4xl">
                                📖
                            </div>

                            <!-- Book Info -->
                            <div class="p-4">
                                <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-2">{{ $book->title }}</h3>
                                <p class="text-sm text-gray-600 mb-2">{{ $book->author }}</p>
                                <p class="text-xs text-gray-500 mb-3">{{ $book->category->name }}</p>

                                <!-- Price & Stock -->
                                <div class="flex justify-between items-center mb-4">
                                    <span class="text-xl font-bold text-blue-600">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                                    <span class="text-sm {{ $book->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $book->stock > 0 ? $book->stock . ' stok' : 'Habis' }}
                                    </span>
                                </div>

                                <!-- Actions -->
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="/books/{{ $book->id }}" class="bg-gray-200 text-gray-800 px-3 py-2 rounded hover:bg-gray-300 text-center text-sm font-semibold transition">
                                        Lihat Detail
                                    </a>
                                    @if($book->stock > 0)
                                        @auth
                                            <form action="{{ route('cart.add', $book->id) }}" method="POST" class="contents">
                                                @csrf
                                                <button type="submit" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700 text-sm font-semibold transition">
                                                    🛒 Keranjang
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('login') }}" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700 text-center text-sm font-semibold transition">
                                                🔐 Login
                                            </a>
                                        @endauth
                                    @else
                                        <button disabled class="bg-gray-300 text-gray-500 px-3 py-2 rounded text-sm font-semibold cursor-not-allowed">
                                            Habis
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $books->links() }}
                </div>
            @else
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <p class="text-xl text-gray-600 mb-4">😔 Buku tidak ditemukan</p>
                    <p class="text-gray-500 mb-6">Coba cari dengan kata kunci lain atau pilih kategori berbeda</p>
                    <a href="/books" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        Kembali ke Katalog
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
