<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /**
     * Kolom yang boleh di-assign secara massal
     */
    protected $fillable = [
        'user_id',
        'order_number',
        'total_amount',
        'total_price', // backward compatibility
        'subtotal',
        'status',
        'payment_status',
        'payment_method',
        'recipient_name',
        'customer_name', // backward compatibility
        'phone',
        'customer_phone', // backward compatibility
        'address',
        'shipping_address', // backward compatibility
        'city',
        'province',
        'postal_code',
        'notes',
        'processing_date',
        'shipped_date',
        'delivered_date',
    ];

    /**
     * Cast atribut ke tipe data tertentu
     */
    protected $casts = [
        'total_amount' => 'decimal:2',
        'total_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'processing_date' => 'datetime',
        'shipped_date' => 'datetime',
        'delivered_date' => 'datetime',
    ];

    /**
     * Relasi: Satu order milik satu user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Satu order bisa punya banyak order items
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relasi: Satu order bisa punya banyak order items (alias)
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Relasi: Satu order bisa punya payment
     */
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Relasi: Satu order bisa punya banyak payments
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Relasi: Satu order bisa punya shipment
     */
    public function shipment()
    {
        return $this->hasOne(Shipment::class);
    }

    /**
     * Relasi: Satu order bisa punya satu/banyak shipments
     */
    public function shipments()
    {
        return $this->hasMany(Shipment::class);
    }

    /**
     * Dapatkan payment terbaru/terakhir
     */
    public function getLatestPaymentAttribute()
    {
        return $this->payments()->latest()->first();
    }

    /**
     * Dapatkan shipment terbaru/terakhir
     */
    public function getLatestShipmentAttribute()
    {
        return $this->shipments()->latest()->first();
    }

    /**
     * Scope untuk filter order berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }

    /**
     * Cek apakah order sudah dibayar
     */
    public function isPaid()
    {
        return $this->getLatestPaymentAttribute()?->isCompleted() ?? false;
    }

    /**
     * Cek apakah order sudah dikirim
     */
    public function isShipped()
    {
        return $this->shipments()->exists();
    }

    /**
     * Cek apakah order sudah diterima
     */
    public function isDelivered()
    {
        return $this->getLatestShipmentAttribute()?->isDelivered() ?? false;
    }
}
