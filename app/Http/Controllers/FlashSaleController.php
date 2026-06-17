<?php

namespace App\Http\Controllers;

use App\Models\FlashSale;
use Illuminate\Http\Request;

class FlashSaleController extends Controller
{
    public function index()
    {
        $activeFlashSale = FlashSale::with(['products.product.images', 'products.product.user'])
            ->where('status', 'active')
            ->where('end_time', '>', now())
            ->first();

        $upcomingFlashSales = FlashSale::where('status', 'upcoming')
            ->where('start_time', '>', now())
            ->get();

        return view('pages.flash-sales.index', compact('activeFlashSale', 'upcomingFlashSales'));
    }
}
