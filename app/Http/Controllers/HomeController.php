<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\FlashSale;
use App\Models\Auction;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['images', 'user', 'category'])
            ->active()
            ->where('is_verified', true);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by grade
        if ($request->filled('grade')) {
            $query->where('grade', $request->grade);
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        $query = match ($sort) {
            'price_low' => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            'popular' => $query->orderBy('views', 'desc'),
            default => $query->orderByDesc('is_boosted')->latest(),
        };

        $products = $query->paginate(12);
        $categories = Category::withCount('products')->get();

        // Featured products (boosted + high grade)
        $featuredProducts = Product::with(['images', 'user'])
            ->active()
            ->where('is_verified', true)
            ->where(function ($q) {
                $q->where('is_boosted', true)
                  ->orWhere('grade', 'A');
            })
            ->limit(8)
            ->get();

        // Active flash sale
        $activeFlashSale = FlashSale::with(['products.product.images'])
            ->where('status', 'active')
            ->where('end_time', '>', now())
            ->first();

        // Active auctions
        $activeAuctions = Auction::with(['product.images', 'seller', 'highestBidder'])
            ->where('status', 'active')
            ->where('end_time', '>', now())
            ->limit(4)
            ->get();

        return view('pages.home', compact(
            'products', 'categories', 'featuredProducts',
            'activeFlashSale', 'activeAuctions'
        ));
    }
}
