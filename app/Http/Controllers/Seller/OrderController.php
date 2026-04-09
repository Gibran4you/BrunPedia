<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    /**
     * Tampilkan pesanan yang masuk
     * Route: /seller/orders
     */
    public function index()
    {
        // TODO: Ambil orders dari buku yang dijual

        return view('seller.orders.index');
    }
}
