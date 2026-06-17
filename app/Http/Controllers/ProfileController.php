<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show($id)
    {
        $user = User::findOrFail($id);

        $products = Product::with(['images'])
            ->where('user_id', $user->id)
            ->active()
            ->latest()
            ->paginate(8);

        $reviews = Review::with(['reviewer', 'product'])
            ->where('seller_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        $avgRating = $user->averageRating();
        $totalSales = $user->totalSales();

        return view('pages.profile.show', compact('user', 'products', 'reviews', 'avgRating', 'totalSales'));
    }
}
