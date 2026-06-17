@extends('layouts.app')
@section('title', $auction->product->title . ' — Lelang exbarang.id')
@section('content')
<div class="section">
    <div class="container">
        <div class="product-detail-grid">
            <div class="product-gallery">
                <div class="gallery-main">
                    @if($auction->product->images->first())
                    <img src="{{ asset($auction->product->images->first()->image_path) }}" alt="{{ $auction->product->title }}">
                    @endif
                </div>
            </div>
            <div class="product-info">
                <div class="product-info-category">LELANG PREMIUM</div>
                <h1 class="product-info-title">{{ $auction->product->title }}</h1>

                <div class="auction-timer" data-end="{{ $auction->end_time->toISOString() }}" style="justify-content:flex-start;background:rgba(245,158,11,0.1);border-radius:var(--radius-md);margin:1rem 0;">
                    <div class="timer-block"><div class="timer-value timer-hours" style="font-size:1.5rem;">--</div><div class="timer-label">Jam</div></div>
                    <div class="timer-block"><div class="timer-value timer-mins" style="font-size:1.5rem;">--</div><div class="timer-label">Menit</div></div>
                    <div class="timer-block"><div class="timer-value timer-secs" style="font-size:1.5rem;">--</div><div class="timer-label">Detik</div></div>
                </div>

                <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-md);padding:1.25rem;margin-bottom:1rem;">
                    <div style="font-size:0.85rem;color:var(--text-muted);">Bid Tertinggi Saat Ini</div>
                    <div style="font-size:2rem;font-weight:800;color:var(--accent-gold);">Rp {{ number_format($auction->current_bid ?? $auction->start_price, 0, ',', '.') }}</div>
                    <div style="font-size:0.85rem;color:var(--text-muted);margin-top:0.3rem;">
                        <i class="fas fa-users"></i> {{ $auction->total_bids }} bid
                        @if($auction->highestBidder)
                        — Tertinggi oleh <strong>{{ $auction->highestBidder->name }}</strong>
                        @endif
                    </div>
                </div>

                @auth
                @if($auction->isActive() && $auction->seller_id !== auth()->id())
                <form action="{{ route('auctions.bid', $auction->id) }}" method="POST" style="margin-bottom:1.5rem;">
                    @csrf
                    @php $minBid = ($auction->current_bid ?? $auction->start_price) + $auction->min_increment; @endphp
                    <div class="form-group">
                        <label class="form-label">Masukkan Bid Anda (Min: Rp {{ number_format($minBid, 0, ',', '.') }})</label>
                        <input type="number" name="bid_amount" class="form-input" min="{{ $minBid }}" value="{{ $minBid }}" required style="font-size:1.1rem;">
                        @error('bid_amount')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-gold btn-lg btn-block"><i class="fas fa-gavel"></i> Pasang Bid</button>
                </form>
                @endif
                @else
                <a href="{{ route('login') }}" class="btn btn-gold btn-lg btn-block" style="margin-bottom:1.5rem;"><i class="fas fa-sign-in-alt"></i> Login untuk Bid</a>
                @endauth

                <div class="product-description">
                    <h3><i class="fas fa-info-circle"></i> Deskripsi</h3>
                    <p>{{ $auction->product->description }}</p>
                </div>

                {{-- Bid History --}}
                @if($auction->bids->count())
                <div style="margin-top:1.5rem;">
                    <h3 style="margin-bottom:0.75rem;"><i class="fas fa-history" style="color:var(--accent-gold)"></i> Riwayat Bid</h3>
                    @foreach($auction->bids->take(10) as $bid)
                    <div style="display:flex;justify-content:space-between;padding:0.6rem 0.8rem;background:var(--bg-card);border-radius:var(--radius-sm);margin-bottom:0.3rem;font-size:0.85rem;">
                        <span>{{ $bid->user->name }}</span>
                        <span style="font-weight:700;color:var(--accent-gold);">Rp {{ number_format($bid->bid_amount, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@section('scripts')
<script>
document.querySelectorAll('.auction-timer').forEach(timer => {
    const end = new Date(timer.dataset.end);
    setInterval(() => {
        const diff = end - new Date();
        if (diff <= 0) return;
        timer.querySelector('.timer-hours').textContent = String(Math.floor(diff/3600000)).padStart(2,'0');
        timer.querySelector('.timer-mins').textContent = String(Math.floor((diff%3600000)/60000)).padStart(2,'0');
        timer.querySelector('.timer-secs').textContent = String(Math.floor((diff%60000)/1000)).padStart(2,'0');
    }, 1000);
});
</script>
@endsection
@endsection
