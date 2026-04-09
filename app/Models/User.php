<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi: User bisa punya banyak orders
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Relasi: User bisa punya banyak cart items
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<CartItem>
     */
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Relasi: User memiliki satu cart
     */
    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    /**
     * Relasi: User (seller) bisa punya banyak buku
     */
    public function books()
    {
        return $this->hasMany(Book::class, 'seller_id');
    }

    /**
     * Relasi: User bisa punya banyak wishlist
     */
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    /**
     * Relasi: User bisa punya banyak reviews
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Helper untuk cek apakah user adalah admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Helper untuk cek apakah user adalah seller/penjual
     */
    public function isSeller()
    {
        return $this->role === 'seller';
    }

    /**
     * Helper untuk cek apakah user adalah regular user/pembeli
     */
    public function isRegularUser()
    {
        return $this->role === 'user';
    }
}
