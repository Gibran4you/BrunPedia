@extends('layouts.dashboard')

@section('title', 'Kelola Buku - Seller')

@section('page-title', '📚 Kelola Buku Saya')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-900">Daftar Buku</h1>
    <a href="{{ route('seller.books.create') }}" class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 font-semibold">
        + Tambah Buku
    </a>
</div>

<!-- Books Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    @if($books->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Judul</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Author</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Harga</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Stok</th>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($books as $book)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $book->title }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $book->author }}</td>
                            <td class="px-6 py-4 text-sm font-bold">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold
                                    @if($book->stock > 10)
                                        bg-green-100 text-green-800
                                    @elseif($book->stock > 0)
                                        bg-yellow-100 text-yellow-800
                                    @else
                                        bg-red-100 text-red-800
                                    @endif
                                ">
                                    {{ $book->stock }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <a href="{{ route('seller.books.edit', $book->id) }}" class="text-blue-600 hover:text-blue-700 font-semibold">Edit</a>
                                <button class="text-red-600 hover:text-red-700 font-semibold">Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-6 border-t border-gray-200">
            {{ $books->links() }}
        </div>
    @else
        <div class="p-12 text-center">
            <p class="text-xl text-gray-600 mb-4">📚 Belum ada buku</p>
            <p class="text-gray-500 mb-6">Mulai dengan menambahkan buku pertama Anda</p>
            <a href="{{ route('seller.books.create') }}" class="inline-block px-6 py-3 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                + Tambah Buku Pertama
            </a>
        </div>
    @endif
</div>
@endsection
