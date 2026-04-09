<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Tampilkan landing page
     */
    public function index()
    {
        // Ambil buku terbaru (untuk featured/rekomendasi)
        $featuredBooks = Book::latest()->take(6)->get();

        // Ambil buku dengan stok paling banyak
        $topBooks = Book::orderBy('stock', 'desc')->take(8)->get();

        // Ambil semua kategori
        $categories = Category::withCount('books')->get();

        return view('user.home', compact('featuredBooks', 'topBooks', 'categories'));
    }
}
