@extends('layouts.dashboard')

@section('title', 'Wishlist - Brun Pedia')

@section('page-title', '❤️ Wishlist Saya')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="bg-gradient-to-r from-pink-600 via-rose-600 to-red-600 text-white rounded-2xl p-8 md:p-12 shadow-xl">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold mb-2">❤️ Wishlist Saya</h1>
                <p class="text-pink-100 text-base md:text-lg">Buku favorit yang telah Anda simpan</p>
            </div>
            <div class="hidden md:block text-6xl opacity-30">❤️</div>
        </div>
    </div>

    @if($wishlists->count() > 0)
        <!-- Wishlist Grid -->
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
                📚 {{ $wishlists->count() }} Buku Favorit
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                @foreach($wishlists as $wishlist)
                    <div class="group bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 transform hover:-translate-y-2">
                        <!-- Book Cover -->
                        <div class="bg-gradient-to-br from-pink-400 to-pink-600 h-56 flex items-center justify-center text-white overflow-hidden relative">
                            @if($wishlist->book->cover_image && \Storage::disk('public')->exists($wishlist->book->cover_image))
                                <img src="{{ asset('storage/' . $wishlist->book->cover_image) }}" alt="{{ $wishlist->book->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            @else
                                <div class="text-center">
                                    <div class="text-6xl">📖</div>
                                </div>
                            @endif
                            
                            <!-- Stock Badge -->
                            <div class="absolute top-3 right-3">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold
                                    {{ $wishlist->book->stock > 5 ? 'bg-green-500' : ($wishlist->book->stock > 0 ? 'bg-yellow-500' : 'bg-red-500') }} text-white">
                                    {{ $wishlist->book->stock > 0 ? $wishlist->book->stock . ' stok' : 'Habis' }}
                                </span>
                            </div>
                        </div>

                        <!-- Book Info -->
                        <div class="p-5 flex flex-col h-full">
                            <div class="flex-1">
                                <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-2 group-hover:text-pink-600 transition">{{ $wishlist->book->title }}</h3>
                                <p class="text-sm text-gray-600 mb-2">{{ $wishlist->book->author }}</p>
                                <p class="text-xs text-gray-500 inline-block px-2 py-1 bg-gray-100 rounded-full mb-4">{{ $wishlist->book->category->name }}</p>
                            </div>

                            <!-- Price -->
                            <div class="pt-4 border-t border-gray-200">
                                <p class="text-2xl font-bold text-pink-600 mb-4">Rp {{ number_format($wishlist->book->price, 0, ',', '.') }}</p>

                                <!-- Actions -->
                                <div class="space-y-2">
                                    @if($wishlist->book->stock > 0)
                                        <form action="{{ route('cart.add', $wishlist->book->id) }}" method="POST" class="w-full">
                                            @csrf
                                            <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-indigo-700 text-white px-4 py-2 rounded-lg hover:shadow-lg transition font-semibold text-sm flex items-center justify-center gap-1">
                                                🛒 Beli
                                            </button>
                                        </form>
                                    @else
                                        <button disabled class="w-full bg-gray-300 text-gray-500 px-4 py-2 rounded-lg cursor-not-allowed text-sm font-semibold">
                                            Habis
                                        </button>
                                    @endif

                                    <a href="{{ route('katalog.show', $wishlist->book->id) }}" class="block w-full bg-gray-100 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-200 transition font-semibold text-sm text-center">
                                    Lihat Detail
                                    </a>

                                    <!-- Remove from Wishlist -->
                                    <form action="{{ route('wishlist.remove', $wishlist->id) }}" method="POST" class="w-full">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full text-red-600 hover:text-red-700 text-sm font-semibold py-2 transition border border-red-200 rounded-lg hover:bg-red-50">
                                            💔 Hapus dari Wishlist
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    @else
        <!-- Empty Wishlist -->
        <div class="bg-gradient-to-br from-pink-50 via-rose-50 to-red-50 rounded-2xl shadow-xl p-16 md:p-24 text-center border-2 border-pink-200 max-w-2xl mx-auto">
            <p class="text-7xl md:text-8xl mb-6">❤️</p>
            <p class="text-3xl md:text-4xl font-bold text-gray-900 mb-3">Wishlist Kosong</p>
            <p class="text-gray-600 text-lg mb-4">Belum ada buku yang Anda simpan</p>
            <p class="text-gray-500 mb-10">Klik tombol ❤️ pada halaman katalog untuk menambah buku ke wishlist Anda</p>
            <a href="{{ route('katalog.index') }}" class="inline-flex items-center gap-3 px-10 py-4 bg-gradient-to-r from-indigo-600 to-indigo-700 text-white rounded-xl hover:shadow-lg transition font-bold text-lg transform hover:scale-105">
                📚 Jelajahi Katalog
            </a>
        </div>
    @endif
</div>
@endsection
