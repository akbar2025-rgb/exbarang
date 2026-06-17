<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class SellerProController extends Controller
{
    public function subscribe(Request $request)
    {
        $user = auth()->user();

        if ($user->role !== 'seller') {
            return back()->with('error', 'Hanya penjual yang dapat berlangganan Seller Pro.');
        }

        $plan = $request->get('plan', 'basic'); // basic: 50k, pro: 100k, premium: 150k

        $months = match ($plan) {
            'pro' => 3,
            'premium' => 6,
            default => 1,
        };

        $user->update([
            'is_seller_pro' => true,
            'is_verified_seller' => true,
            'seller_pro_until' => now()->addMonths($months),
        ]);

        return back()->with('success', "Selamat! Anda sekarang Seller Pro selama {$months} bulan.");
    }
}
