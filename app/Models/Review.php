<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    /**
     * Kolom yang boleh di-assign secara massal
     */
    protected $fillable = [
        'user_id',
        'book_id',
        'rating',
        'comment',
        'review_text', // alias untuk comment
    ];

    /**
     * Boot method untuk handle review_text -> comment mapping
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            // Jika review_text diberikan, gunakan sebagai comment
            if (isset($model->attributes['review_text']) && !isset($model->attributes['comment'])) {
                $model->attributes['comment'] = $model->attributes['review_text'];
                unset($model->attributes['review_text']);
            }
        });

        static::updating(function ($model) {
            // Same untuk update
            if (isset($model->attributes['review_text']) && !isset($model->attributes['comment'])) {
                $model->attributes['comment'] = $model->attributes['review_text'];
                unset($model->attributes['review_text']);
            }
        });
    }

    /**
     * Cast atribut ke tipe data tertentu
     */
    protected $casts = [
        'rating' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Accessor untuk review_text (alias dari comment)
     */
    protected function review_text(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: fn($value) => $this->comment ?? $value,
        );
    }

    /**
     * Relasi: Satu review milik satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Satu review untuk satu book
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Scope untuk filter review dengan rating tertentu
     */
    public function scopeByRating($query, $rating)
    {
        if ($rating) {
            return $query->where('rating', '>=', $rating);
        }
        return $query;
    }

    /**
     * Scope untuk review yang baru-baru ini dibuat
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }
}
