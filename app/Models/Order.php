<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'buyer_id', 'seller_id', 'product_id', 'amount',
        'commission', 'shipping_cost', 'escrow_status', 'shipping_status',
        'order_status', 'shipping_courier', 'tracking_number', 'payment_method',
        'shipping_address', 'notes', 'paid_at', 'shipped_at', 'delivered_at', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function escrow()
    {
        return $this->hasOne(EscrowTransaction::class);
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public static function generateOrderNumber(): string
    {
        return 'EXB-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }

    public function statusLabel(): string
    {
        return match ($this->order_status) {
            'pending' => 'Menunggu Pembayaran',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'refunded' => 'Dikembalikan',
            default => 'Unknown',
        };
    }

    public function statusColor(): string
    {
        return match ($this->order_status) {
            'pending' => '#F59E0B',
            'processing' => '#3B82F6',
            'shipped' => '#8B5CF6',
            'completed' => '#10B981',
            'cancelled' => '#EF4444',
            'refunded' => '#EC4899',
            default => '#6B7280',
        };
    }
}
