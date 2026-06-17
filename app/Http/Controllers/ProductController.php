<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['images', 'user', 'category'])
            ->active()
            ->where('is_verified', true);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('grade')) {
            $query->where('grade', $request->grade);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $sort = $request->get('sort', 'latest');
        $query = match ($sort) {
            'price_low' => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            'popular' => $query->orderBy('views', 'desc'),
            default => $query->orderByDesc('is_boosted')->latest(),
        };

        $products = $query->paginate(12);
        $categories = Category::all();

        return view('pages.products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with(['images', 'user.reviews', 'category', 'reviews.reviewer'])
            ->findOrFail($id);

        $product->increment('views');

        $relatedProducts = Product::with(['images', 'user'])
            ->active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        $isWishlisted = false;
        if (auth()->check()) {
            $isWishlisted = auth()->user()->wishlists()->where('product_id', $id)->exists();
        }

        return view('pages.products.show', compact('product', 'relatedProducts', 'isWishlisted'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('pages.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:1000',
            'original_price' => 'nullable|numeric',
            'grade' => 'required|in:A,B,C',
            'brand' => 'nullable|string|max:100',
            'condition_detail' => 'required|in:like_new,good,fair',
            'location' => 'nullable|string|max:255',
            'weight' => 'nullable|numeric',
            'defects' => 'nullable|string',
            'history' => 'nullable|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $product = Product::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5),
            'description' => $request->description,
            'price' => $request->price,
            'original_price' => $request->original_price,
            'grade' => $request->grade,
            'brand' => $request->brand,
            'condition_detail' => $request->condition_detail,
            'status' => 'pending',
            'location' => $request->location,
            'weight' => $request->weight,
            'defects' => $request->defects,
            'history' => $request->history,
        ]);

        if ($request->hasFile('images')) {
            $angles = ['front', 'back', 'left', 'right', 'top', 'detail'];
            foreach ($request->file('images') as $index => $image) {
                $filename = 'product_' . $product->id . '_' . ($angles[$index] ?? 'extra_' . $index) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images/products'), $filename);

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'images/products/' . $filename,
                    'angle' => $angles[$index] ?? null,
                    'is_primary' => $index === 0,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()->route('products.show', $product->id)
            ->with('success', 'Produk berhasil ditambahkan! Menunggu verifikasi admin.');
    }

    public function boost($id)
    {
        $product = Product::where('user_id', auth()->id())->findOrFail($id);

        if (!auth()->user()->isSellerPro()) {
            return back()->with('error', 'Fitur boost hanya tersedia untuk Seller Pro.');
        }

        $product->update([
            'is_boosted' => true,
            'boost_until' => now()->addDays(7),
        ]);

        return back()->with('success', 'Produk berhasil di-boost selama 7 hari!');
    }
}
