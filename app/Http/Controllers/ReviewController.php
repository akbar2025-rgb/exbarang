<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Order;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $order = Order::where('buyer_id', auth()->id())
            ->where('order_status', 'completed')
            ->findOrFail($request->order_id);

        if ($order->review) {
            return back()->with('error', 'Anda sudah memberikan review untuk pesanan ini.');
        }

        Review::create([
            'order_id' => $order->id,
            'reviewer_id' => auth()->id(),
            'seller_id' => $order->seller_id,
            'product_id' => $order->product_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Review berhasil dikirim!');
    }
}
