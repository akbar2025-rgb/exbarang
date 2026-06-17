<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\FlashSale;
use App\Models\FlashSaleProduct;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('order_status', 'completed')->sum('amount');
        $pendingProducts = Product::where('status', 'pending')->count();
        $recentOrders = Order::with(['buyer', 'seller', 'product'])->latest()->limit(10)->get();
        $recentUsers = User::latest()->limit(10)->get();

        return view('pages.admin.dashboard', compact(
            'totalUsers', 'totalProducts', 'totalOrders', 'totalRevenue',
            'pendingProducts', 'recentOrders', 'recentUsers'
        ));
    }

    public function products()
    {
        $products = Product::with(['user', 'images', 'category'])
            ->latest()
            ->paginate(20);

        return view('pages.admin.products', compact('products'));
    }

    public function verifyProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->update([
            'is_verified' => true,
            'status' => 'active',
        ]);

        return back()->with('success', 'Produk berhasil diverifikasi!');
    }

    public function rejectProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['status' => 'archived']);

        return back()->with('success', 'Produk ditolak.');
    }

    public function users()
    {
        $users = User::withCount(['products', 'orders'])
            ->latest()
            ->paginate(20);

        return view('pages.admin.users', compact('users'));
    }

    public function flashSales()
    {
        $flashSales = FlashSale::with('products.product')->latest()->paginate(10);
        return view('pages.admin.flash-sales', compact('flashSales'));
    }

    public function createFlashSale(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_percent' => 'required|integer|min:1|max:90',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        FlashSale::create([
            'title' => $request->title,
            'description' => $request->description,
            'discount_percent' => $request->discount_percent,
            'status' => now()->gte($request->start_time) ? 'active' : 'upcoming',
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        return back()->with('success', 'Flash sale berhasil dibuat!');
    }
}
