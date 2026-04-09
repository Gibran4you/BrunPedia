<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    /**
     * Kolom yang boleh di-assign secara massal
     */
    protected $fillable = [
        'user_id',
        'book_id',
    ];

    /**
     * Relasi: Satu wishlist milik satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Satu wishlist merujuk ke satu book
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
