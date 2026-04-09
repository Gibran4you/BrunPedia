<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KatalogController extends Controller
{
    /**
     * Tampilkan halaman katalog/daftar buku
     * Route: /katalog
     */
    public function index(Request $request)
    {
        $query = Book::with('category');

        // Filter berdasarkan kategori (jika ada)
        if ($request->has('category') && $request->category) {
            $query->byCategory($request->category);
        }

        // Pencarian berdasarkan judul atau author (jika ada)
        if ($request->has('search') && $request->search) {
            $query->search($request->search);
        }

        // Ambil buku dengan pagination (12 per halaman)
        $books = $query->latest()->paginate(12);

        // Ambil semua kategori untuk filter
        $categories = Category::withCount('books')->get();

        return view('pages.katalog', compact('books', 'categories'));
    }

    /**
     * Tampilkan detail buku
     * Route: /katalog/{id}
     */
    public function show($id)
    {
        $book = Book::with('reviews.user')->findOrFail($id);

        // Ambil buku rekomendasi (dari kategori yang sama)
        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->limit(4)
            ->get();

        // Cek apakah buku sudah di-wishlist oleh user saat ini
        $isWishlisted = false;
        if (Auth::check()) {
            $isWishlisted = Wishlist::where('user_id', Auth::id())
                ->where('book_id', $id)
                ->exists();
        }

        return view('pages.katalog.show', compact('book', 'relatedBooks', 'isWishlisted'));
    }
}
