@extends('layouts.app')
@section('title', 'Lelang Premium — exbarang.id')
@section('content')
<div class="section">
    <div class="container">
        <div class="section-header">
            <h1 class="section-title"><i class="fas fa-gavel"></i> Lelang Premium</h1>
        </div>
        <div class="products-grid">
            @forelse($auctions as $auction)
            <div class="auction-card animate-on-scroll">
                <div class="product-card-image">
                    @if($auction->product->images->first())
                    <a href="{{ route('auctions.show', $auction->id) }}">
                        <img src="{{ asset($auction->product->images->first()->image_path) }}" alt="{{ $auction->product->title }}">
                    </a>
                    @endif
                    <div class="product-badges">
                        <span class="badge badge-boosted"><i class="fas fa-gavel"></i> LELANG</span>
                        <span class="badge badge-grade-{{ strtolower($auction->product->grade) }}">Grade {{ $auction->product->grade }}</span>
                    </div>
                </div>
                <div class="auction-timer" data-end="{{ $auction->end_time->toISOString() }}">
                    <div class="timer-block"><div class="timer-value timer-hours">--</div><div class="timer-label">Jam</div></div>
                    <div class="timer-block"><div class="timer-value timer-mins">--</div><div class="timer-label">Menit</div></div>
                    <div class="timer-block"><div class="timer-value timer-secs">--</div><div class="timer-label">Detik</div></div>
                </div>
                <div class="auction-info">
                    <div class="product-card-title"><a href="{{ route('auctions.show', $auction->id) }}">{{ $auction->product->title }}</a></div>
                    <div class="auction-current-bid">Bid Tertinggi</div>
                    <div class="auction-bid-amount">Rp {{ number_format($auction->current_bid ?? $auction->start_price, 0, ',', '.') }}</div>
                    <div class="auction-bids-count"><i class="fas fa-users"></i> {{ $auction->total_bids }} bid</div>
                    <a href="{{ route('auctions.show', $auction->id) }}" class="btn btn-gold btn-sm btn-block" style="margin-top:0.75rem;"><i class="fas fa-gavel"></i> Bid Sekarang</a>
                </div>
            </div>
            @empty
            <div class="empty-state" style="grid-column:1/-1;">
                <i class="fas fa-gavel"></i>
                <h3>Belum ada lelang aktif</h3>
                <p>Nantikan event lelang premium berikutnya!</p>
            </div>
            @endforelse
        </div>
        <div class="pagination">{{ $auctions->links('components.pagination') }}</div>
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
