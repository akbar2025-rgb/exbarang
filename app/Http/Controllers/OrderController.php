<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\EscrowTransaction;
use App\Models\LoyaltyPointsLog;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isSeller()) {
            $orders = Order::with(['product.images', 'buyer', 'seller'])
                ->where('buyer_id', $user->id)
                ->orWhere('seller_id', $user->id)
                ->latest()
                ->paginate(10);
        } else {
            $orders = Order::with(['product.images', 'buyer', 'seller'])
                ->where('buyer_id', $user->id)
                ->latest()
                ->paginate(10);
        }

        return view('pages.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['product.images', 'buyer', 'seller', 'escrow', 'review'])
            ->where(function ($q) {
                $q->where('buyer_id', auth()->id())
                  ->orWhere('seller_id', auth()->id());
            })
            ->findOrFail($id);

        return view('pages.orders.show', compact('order'));
    }

    public function checkout($productId)
    {
        $product = Product::with(['images', 'user'])->active()->findOrFail($productId);

        if ($product->user_id === auth()->id()) {
            return back()->with('error', 'Tidak dapat membeli produk sendiri.');
        }

        return view('pages.orders.checkout', compact('product'));
    }

    public function store(Request $request, $productId)
    {
        $product = Product::active()->findOrFail($productId);

        if ($product->user_id === auth()->id()) {
            return back()->with('error', 'Tidak dapat membeli produk sendiri.');
        }

        $request->validate([
            'shipping_address' => 'required|string',
            'payment_method' => 'required|string',
            'shipping_courier' => 'required|string',
        ]);

        $commission = $product->price * 0.07; // 7% commission
        $shippingCost = rand(15000, 35000); // Simulated shipping

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'buyer_id' => auth()->id(),
            'seller_id' => $product->user_id,
            'product_id' => $product->id,
            'amount' => $product->price,
            'commission' => $commission,
            'shipping_cost' => $shippingCost,
            'escrow_status' => 'held',
            'order_status' => 'processing',
            'payment_method' => $request->payment_method,
            'shipping_courier' => $request->shipping_courier,
            'shipping_address' => $request->shipping_address,
            'notes' => $request->notes,
            'paid_at' => now(),
        ]);

        // Create escrow hold
        EscrowTransaction::create([
            'order_id' => $order->id,
            'amount' => $product->price + $shippingCost,
            'status' => 'holding',
            'held_at' => now(),
        ]);

        // Mark product as sold
        $product->update(['status' => 'sold']);

        // Award loyalty points (1 point per 10000 spent)
        $points = (int) ($product->price / 10000);
        if ($points > 0) {
            auth()->user()->increment('loyalty_points', $points);
            LoyaltyPointsLog::create([
                'user_id' => auth()->id(),
                'type' => 'earned',
                'points' => $points,
                'description' => 'Pembelian: ' . $product->title,
                'order_id' => $order->id,
            ]);
        }

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pesanan berhasil! Dana ditahan di escrow.');
    }

    public function confirm($id)
    {
        $order = Order::with('escrow')
            ->where('buyer_id', auth()->id())
            ->findOrFail($id);

        if ($order->order_status !== 'shipped') {
            return back()->with('error', 'Pesanan belum dikirim.');
        }

        $order->update([
            'order_status' => 'completed',
            'escrow_status' => 'released',
            'delivered_at' => now(),
            'completed_at' => now(),
        ]);

        if ($order->escrow) {
            $order->escrow->update([
                'status' => 'released',
                'released_at' => now(),
            ]);
        }

        return back()->with('success', 'Pesanan dikonfirmasi! Dana telah dirilis ke penjual.');
    }

    public function ship(Request $request, $id)
    {
        $order = Order::where('seller_id', auth()->id())->findOrFail($id);

        $request->validate([
            'tracking_number' => 'required|string',
        ]);

        $order->update([
            'order_status' => 'shipped',
            'shipping_status' => 'shipped',
            'tracking_number' => $request->tracking_number,
            'shipped_at' => now(),
        ]);

        return back()->with('success', 'Resi berhasil diupdate! Barang sedang dikirim.');
    }
}
