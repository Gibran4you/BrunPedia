<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    /**
     * Kolom yang boleh di-assign secara massal
     */
    protected $fillable = [
        'order_id',
        'book_id',
        'quantity',
        'price_per_item',
    ];

    /**
     * Cast atribut ke tipe data tertentu
     */
    protected $casts = [
        'price_per_item' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi: Satu order item termasuk dalam satu order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Relasi: Satu order item untuk satu buku
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Hitung subtotal (quantity * harga per item)
     */
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->price_per_item;
    }
}
