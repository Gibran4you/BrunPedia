<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LandingController extends Controller
{
    /**
     * Tampilkan landing page / homepage
     * Route: / (public route)
     */
    public function index()
    {
        // Ambil buku terbaru (untuk featured/rekomendasi)
        $featuredBooks = Book::latest()->take(6)->get();

        // Ambil buku dengan stok paling banyak
        $topBooks = Book::orderBy('stock', 'desc')->take(8)->get();

        // Ambil semua kategori untuk preview
        $categories = Category::withCount('books')->get();

        return view('pages.landing', compact('featuredBooks', 'topBooks', 'categories'));
    }

    /**
     * Tampilkan halaman About Us
     * Route: /about
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Tampilkan halaman Contact
     * Route: /contact
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Handle contact form submission and persist message for admins.
     */
    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        $message = ContactMessage::create([
            'user_id' => Auth::check() ? Auth::id() : null,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
        ]);

        return redirect()->back()->with('success', 'Pesan berhasil terkirim. Terima kasih!');
    }
}
