<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    /**
     * Tampilkan daftar buku seller
     * Route: /seller/books
     */
    public function index()
    {
        /** @var \App\Models\User|null */
        $user = Auth::user();

        $books = Book::where('seller_id', $user->id)->paginate(20);

        return view('seller.books.index', compact('books'));
    }

    /**
     * Tampilkan form create buku
     */
    public function create()
    {
        return view('seller.books.create');
    }

    /**
     * Simpan buku baru
     */
    public function store()
    {
        // TODO: implement
    }

    /**
     * Edit buku
     */
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        return view('seller.books.edit', compact('book'));
    }

    /**
     * Update buku
     */
    public function update($id)
    {
        // TODO: implement
    }

    /**
     * Hapus buku
     */
    public function destroy($id)
    {
        // TODO: implement
    }
}
