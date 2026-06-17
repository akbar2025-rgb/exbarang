<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Auction extends Model
{
    protected $fillable = [
        'product_id', 'seller_id', 'start_price', 'current_bid', 'min_increment',
        'highest_bidder_id', 'status', 'start_time', 'end_time', 'total_bids',
    ];

    protected function casts(): array
    {
        return [
            'start_time' => 'datetime',
            'end_time' => 'datetime',
        ];
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function highestBidder()
    {
        return $this->belongsTo(User::class, 'highest_bidder_id');
    }

    public function bids()
    {
        return $this->hasMany(AuctionBid::class)->orderByDesc('bid_amount');
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && $this->end_time->isFuture();
    }

    public function timeRemaining(): string
    {
        if ($this->end_time->isPast()) return 'Selesai';
        return $this->end_time->diffForHumans();
    }
}
