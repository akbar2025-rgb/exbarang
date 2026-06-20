<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        $products = Product::where('user_id', $user->id)->with('images')->latest()->limit(10)->get();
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
            ->whereIn('order_status', ['pending', 'processing'])
            ->count();

        $avgRating = $user->averageRating();
        $totalReviews = $user->reviews()->count();

        // Monthly sales data for chart (last 6 months)
        $monthlySales = [];
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $salesCount = Order::where('seller_id', $user->id)
                ->where('order_status', 'completed')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
            $revenue = Order::where('seller_id', $user->id)
                ->where('order_status', 'completed')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('amount');
            $monthlySales[] = $salesCount;
            $monthlyRevenue[] = $revenue;
        }
        $monthLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthLabels[] = now()->subMonths($i)->format('M');
        }

        // Order status breakdown
        $orderStatusCounts = [
            'pending' => Order::where('seller_id', $user->id)->where('order_status', 'pending')->count(),
            'processing' => Order::where('seller_id', $user->id)->where('order_status', 'processing')->count(),
            'shipped' => Order::where('seller_id', $user->id)->where('order_status', 'shipped')->count(),
            'completed' => $totalSales,
            'cancelled' => Order::where('seller_id', $user->id)->where('order_status', 'cancelled')->count(),
        ];

        // This month revenue
        $thisMonthRevenue = Order::where('seller_id', $user->id)
            ->where('order_status', 'completed')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('amount');

        // Top selling products
        $topProducts = Product::where('user_id', $user->id)
            ->withCount(['orders as sold_count' => function ($q) {
                $q->where('order_status', 'completed');
            }])
            ->with('images')
            ->having('sold_count', '>', 0)
            ->orderByDesc('sold_count')
            ->limit(5)
            ->get();

        // Rating distribution
        $ratingDist = [];
        for ($star = 5; $star >= 1; $star--) {
            $ratingDist[$star] = Review::where('seller_id', $user->id)->where('rating', $star)->count();
        }
        $totalRatings = array_sum($ratingDist);

        // Total views (sum of product views)
        $totalViews = Product::where('user_id', $user->id)->sum('views');

        // Recent reviews
        $recentReviews = Review::with(['reviewer', 'product'])
            ->where('seller_id', $user->id)
            ->latest()
            ->limit(3)
            ->get();

        // Active orders (pending, processing, shipped)
        $activeOrders = Order::with(['product.images', 'buyer'])
            ->where('seller_id', $user->id)
            ->whereIn('order_status', ['pending', 'processing', 'shipped'])
            ->latest()
            ->limit(5)
            ->get();

        // Active products list
        $activeProductsList = Product::where('user_id', $user->id)
            ->where('status', 'active')
            ->with('images')
            ->latest()
            ->limit(8)
            ->get();

        // Rating target calculation (progress toward 5.0)
        $ratingTarget = 4.5; // Target rating
        $ratingProgress = $avgRating > 0 ? min(($avgRating / $ratingTarget) * 100, 100) : 0;

        return view('pages.dashboard.seller', compact(
            'user', 'products', 'totalProducts', 'activeProducts',
            'sales', 'totalRevenue', 'totalSales', 'pendingOrders',
            'avgRating', 'totalReviews',
            'monthlySales', 'monthlyRevenue', 'monthLabels',
            'orderStatusCounts', 'thisMonthRevenue',
            'topProducts', 'ratingDist', 'totalRatings',
            'totalViews', 'recentReviews',
            'activeOrders', 'activeProductsList', 'ratingProgress', 'ratingTarget'
        ));
    }
}
