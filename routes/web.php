<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuctionController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FlashSaleController;
use App\Http\Controllers\SellerProController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/auctions', [AuctionController::class, 'index'])->name('auctions.index');
Route::get('/auctions/{id}', [AuctionController::class, 'show'])->name('auctions.show');
Route::get('/flash-sales', [FlashSaleController::class, 'index'])->name('flash-sales.index');
Route::get('/profile/{id}', [ProfileController::class, 'show'])->name('profile.show');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products (seller)
    Route::middleware('seller')->group(function () {
        Route::get('/products/create/new', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::post('/products/{id}/boost', [ProductController::class, 'boost'])->name('products.boost');
    });

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/checkout/{product}', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout/{product}', [OrderController::class, 'store'])->name('checkout.store');
    Route::post('/orders/{id}/confirm', [OrderController::class, 'confirm'])->name('orders.confirm');
    Route::post('/orders/{id}/ship', [OrderController::class, 'ship'])->name('orders.ship');

    // Shipping Tracking (buyer)
    Route::get('/tracking', [ReportController::class, 'tracking'])->name('tracking.index');
    Route::get('/tracking/{id}', [ReportController::class, 'trackingDetail'])->name('tracking.detail');

    // Auctions
    Route::post('/auctions/{id}/bid', [AuctionController::class, 'bid'])->name('auctions.bid');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // Chat
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'store'])->name('chat.store');

    // Chat Bot
    Route::get('/chatbot', [ChatController::class, 'bot'])->name('chatbot.index');
    Route::post('/chatbot', [ChatController::class, 'botStore'])->name('chatbot.store');

    // Seller Reports (financial & sales)
    Route::middleware('seller')->group(function () {
        Route::get('/reports/financial', [ReportController::class, 'financial'])->name('reports.financial');
        Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    });

    // Seller Pro
    Route::post('/seller-pro/subscribe', [SellerProController::class, 'subscribe'])->name('seller-pro.subscribe');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::post('/products/{id}/verify', [AdminController::class, 'verifyProduct'])->name('products.verify');
    Route::post('/products/{id}/reject', [AdminController::class, 'rejectProduct'])->name('products.reject');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/flash-sales', [AdminController::class, 'flashSales'])->name('flash-sales');
    Route::post('/flash-sales', [AdminController::class, 'createFlashSale'])->name('flash-sales.store');
});
