<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /**
     * Kolom yang boleh di-assign secara massal (mass assignment)
     */
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Relasi: Satu kategori bisa punya banyak buku
     */
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
