<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'description', 'price',
        'original_price', 'grade', 'brand', 'condition_detail', 'status',
        'is_verified', 'is_boosted', 'boost_until', 'views', 'location',
        'weight', 'defects', 'history',
    ];

    protected function casts(): array
    {
        return [
            'boost_until' => 'datetime',
            'is_verified' => 'boolean',
            'is_boosted' => 'boolean',
            'price' => 'decimal:2',
            'original_price' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function auction()
    {
        return $this->hasOne(Auction::class);
    }

    public function flashSaleProducts()
    {
        return $this->hasMany(FlashSaleProduct::class);
    }

    public function gradeLabel(): string
    {
        return match ($this->grade) {
            'A' => 'Seperti Baru',
            'B' => 'Kondisi Baik',
            'C' => 'Cukup Layak',
            default => 'Unknown',
        };
    }

    public function gradeColor(): string
    {
        return match ($this->grade) {
            'A' => '#10B981',
            'B' => '#F59E0B',
            'C' => '#EF4444',
            default => '#6B7280',
        };
    }

    public function isBoosted(): bool
    {
        return $this->is_boosted && $this->boost_until && $this->boost_until->isFuture();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeBoosted($query)
    {
        return $query->where('is_boosted', true)->where('boost_until', '>', now());
    }
}
