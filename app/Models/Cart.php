<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    /**
     * Kolom yang boleh di-assign secara massal
     */
    protected $fillable = [
        'user_id',
    ];

    /**
     * Relasi: Satu cart milik satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Satu cart memiliki banyak cart items
     */
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Hitung jumlah item di keranjang
     */
    public function getTotalItemsAttribute()
    {
        return $this->items()->sum('quantity');
    }

    /**
     * Hitung total harga di keranjang
     */
    public function getTotalPriceAttribute()
    {
        return $this->items()
            ->join('books', 'cart_items.book_id', '=', 'books.id')
            ->selectRaw('SUM(books.price * cart_items.quantity) as total')
            ->value('total') ?? 0;
    }

    /**
     * Kosongkan keranjang
     */
    public function clear()
    {
        $this->items()->delete();
    }
}
