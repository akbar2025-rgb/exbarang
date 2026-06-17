<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FlashSale extends Model
{
    protected $fillable = ['title', 'description', 'banner_image', 'discount_percent', 'status', 'start_time', 'end_time'];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
        ];
    }

    public function products()
    {
        return $this->hasMany(FlashSaleProduct::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && $this->end_time->isFuture();
    }
}
