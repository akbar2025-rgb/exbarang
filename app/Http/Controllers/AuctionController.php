<?php

namespace App\Http\Controllers;

use App\Models\Auction;
use App\Models\AuctionBid;
use Illuminate\Http\Request;

class AuctionController extends Controller
{
    public function index()
    {
        $auctions = Auction::with(['product.images', 'seller', 'highestBidder'])
            ->where('status', 'active')
            ->where('end_time', '>', now())
            ->latest()
            ->paginate(12);

        $endedAuctions = Auction::with(['product.images', 'seller', 'highestBidder'])
            ->where('status', 'ended')
            ->latest()
            ->limit(6)
            ->get();

        return view('pages.auctions.index', compact('auctions', 'endedAuctions'));
    }

    public function show($id)
    {
        $auction = Auction::with(['product.images', 'product.user', 'seller', 'bids.user', 'highestBidder'])
            ->findOrFail($id);

        return view('pages.auctions.show', compact('auction'));
    }

    public function bid(Request $request, $id)
    {
        $auction = Auction::findOrFail($id);

        if (!$auction->isActive()) {
            return back()->with('error', 'Lelang sudah berakhir.');
        }

        if ($auction->seller_id === auth()->id()) {
            return back()->with('error', 'Tidak dapat bid pada lelang sendiri.');
        }

        $minBid = ($auction->current_bid ?? $auction->start_price) + $auction->min_increment;

        $request->validate([
            'bid_amount' => 'required|numeric|min:' . $minBid,
        ]);

        AuctionBid::create([
            'auction_id' => $auction->id,
            'user_id' => auth()->id(),
            'bid_amount' => $request->bid_amount,
        ]);

        $auction->update([
            'current_bid' => $request->bid_amount,
            'highest_bidder_id' => auth()->id(),
            'total_bids' => $auction->total_bids + 1,
        ]);

        return back()->with('success', 'Bid berhasil! Anda sekarang penawar tertinggi.');
    }
}
