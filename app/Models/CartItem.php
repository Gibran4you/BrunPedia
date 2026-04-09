<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    /**
     * Kolom yang boleh di-assign secara massal
     */
    protected $fillable = [
        'user_id',
        'cart_id',
        'book_id',
        'quantity',
    ];

    /**
     * Relasi: Satu cart item milik satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Satu cart item milik satu cart (optional)
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Relasi: Satu cart item untuk satu buku
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Hitung subtotal (quantity * harga buku)
     */
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->book->price;
    }
}
