<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Tampilkan halaman katalog buku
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

        return view('user.books.index', compact('books', 'categories'));
    }

    /**
     * Tampilkan detail buku
     */
    public function show($id)
    {
        $book = Book::findOrFail($id);
        return view('user.books.show', compact('book'));
    }
}
