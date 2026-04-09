<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    /**
     * Kolom yang boleh di-assign secara massal
     */
    protected $fillable = [
        'order_id',
        'courier',
        'tracking_number',
        'status',
        'address',
        'shipped_at',
        'delivered_at',
    ];

    /**
     * Cast atribut ke tipe data tertentu
     */
    protected $casts = [
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi: Satu shipment untuk satu order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Scope untuk shipment yang sudah dikirim
     */
    public function scopeShipped($query)
    {
        return $query->whereNotNull('shipped_at');
    }

    /**
     * Scope untuk shipment yang sudah diterima
     */
    public function scopeDelivered($query)
    {
        return $query->where('status', 'delivered');
    }

    /**
     * Scope untuk shipment yang dalam perjalanan
     */
    public function scopeInTransit($query)
    {
        return $query->where('status', 'in_transit');
    }

    /**
     * Cek apakah shipment sudah diterima
     */
    public function isDelivered()
    {
        return $this->status === 'delivered';
    }

    /**
     * Cek apakah shipment dalam perjalanan
     */
    public function isInTransit()
    {
        return $this->status === 'in_transit';
    }
}
