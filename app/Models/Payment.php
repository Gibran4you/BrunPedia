<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    /**
     * Kolom yang boleh di-assign secara massal
     */
    protected $fillable = [
        'order_id',
        'method',
        'status',
        'transaction_id',
        'amount',
        'proof_path',
        'verified_at',
        'verified_by',
        'notes',
    ];

    /**
     * Cast atribut ke tipe data tertentu
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    /**
     * Relasi: Satu payment untuk satu order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Scope untuk payment yang berhasil
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope untuk payment yang pending
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope untuk payment yang gagal
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Cek apakah payment sudah selesai
     */
    public function isCompleted()
    {
        return $this->status === 'completed';
    }
}
