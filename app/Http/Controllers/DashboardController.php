<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isSeller() && $user->role === 'seller') {
            return $this->sellerDashboard();
        }

        return $this->buyerDashboard();
    }

    private function buyerDashboard()
    {
        $user = auth()->user();

        $orders = Order::with(['product.images', 'seller'])
            ->where('buyer_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $wishlistCount = $user->wishlists()->count();
        $totalOrders = $user->orders()->count();
        $completedOrders = $user->orders()->where('order_status', 'completed')->count();

        return view('pages.dashboard.buyer', compact('user', 'orders', 'wishlistCount', 'totalOrders', 'completedOrders'));
    }

    private function sellerDashboard()
    {
        $user = auth()->user();

        $products = Product::where('user_id', $user->id)->latest()->limit(10)->get();
        $totalProducts = Product::where('user_id', $user->id)->count();
        $activeProducts = Product::where('user_id', $user->id)->active()->count();

        $sales = Order::with(['product.images', 'buyer'])
            ->where('seller_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $totalRevenue = Order::where('seller_id', $user->id)
            ->where('order_status', 'completed')
            ->sum('amount');

        $totalSales = Order::where('seller_id', $user->id)
            ->where('order_status', 'completed')
            ->count();

        $pendingOrders = Order::where('seller_id', $user->id)
            ->where('order_status', 'processing')
            ->count();

        $avgRating = $user->averageRating();
        $totalReviews = $user->reviews()->count();

        return view('pages.dashboard.seller', compact(
            'user', 'products', 'totalProducts', 'activeProducts',
            'sales', 'totalRevenue', 'totalSales', 'pendingOrders',
            'avgRating', 'totalReviews'
        ));
    }
}
