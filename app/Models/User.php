<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'address', 'city',
        'avatar', 'loyalty_points', 'is_seller_pro', 'seller_pro_until',
        'is_verified_seller', 'bio',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'seller_pro_until' => 'datetime',
            'is_seller_pro' => 'boolean',
            'is_verified_seller' => 'boolean',
        ];
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    public function sales()
    {
        return $this->hasMany(Order::class, 'seller_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'seller_id');
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function chats()
    {
        return $this->hasMany(Chat::class, 'sender_id');
    }

    public function averageRating()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    public function totalSales()
    {
        return $this->sales()->where('order_status', 'completed')->count();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSeller(): bool
    {
        return $this->role === 'seller' || $this->role === 'admin';
    }

    public function isSellerPro(): bool
    {
        return $this->is_seller_pro && $this->seller_pro_until && $this->seller_pro_until->isFuture();
    }
}
