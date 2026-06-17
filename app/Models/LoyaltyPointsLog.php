<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoyaltyPointsLog extends Model
{
    protected $table = 'loyalty_points_log';

    protected $fillable = ['user_id', 'type', 'points', 'description', 'order_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
