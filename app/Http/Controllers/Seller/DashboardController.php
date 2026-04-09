<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan seller dashboard
     * Route: /seller/dashboard
     */
    public function index()
    {
        /** @var \App\Models\User|null */
        $user = Auth::user();

        // Ambil statistik penjualan
        $totalBooks = Book::where('seller_id', $user->id)->count();
        $totalSold = 0; // TODO: hitung dari order items
        $totalRevenue = 0; // TODO: hitung dari orders

        return view('seller.dashboard', compact('totalBooks', 'totalSold', 'totalRevenue'));
    }

    /**
     * Tampilkan profil seller
     * Route: /seller/profile
     */
    public function profile()
    {
        /** @var \App\Models\User|null */
        $user = Auth::user();

        return view('seller.profile', compact('user'));
    }

    /**
     * Tampilkan laporan penjualan seller
     * Route: /seller/reports
     */
    public function reports()
    {
        /** @var \App\Models\User|null */
        $user = Auth::user();

        return view('seller.reports', compact('user'));
    }
}
