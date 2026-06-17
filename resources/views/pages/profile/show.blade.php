@extends('layouts.app')
@section('title', $user->name . ' — exbarang.id')
@section('content')
<div class="section"><div class="container">
    <div class="profile-header">
        <div class="profile-avatar-lg">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <div>
            <div class="profile-name">{{ $user->name }} @if($user->is_verified_seller)<i class="fas fa-check-circle seller-verified"></i>@endif @if($user->isSellerPro())<span class="badge badge-boosted" style="font-size:0.65rem;">PRO</span>@endif</div>
            <div style="font-size:0.9rem;color:var(--text-muted);margin-top:0.25rem;">{{ $user->bio ?? 'Anggota exbarang.id' }}</div>
            <div class="profile-stats-row">
                <span class="profile-stat"><strong style="color:var(--accent-gold);"><i class="fas fa-star"></i> {{ number_format($avgRating, 1) }}</strong> rating</span>
                <span class="profile-stat"><strong>{{ $totalSales }}</strong> terjual</span>
                <span class="profile-stat"><i class="fas fa-map-marker-alt"></i> {{ $user->city ?? '-' }}</span>
                <span class="profile-stat">Bergabung {{ $user->created_at->format('M Y') }}</span>
            </div>
        </div>
    </div>

    @if($products->count())
    <h2 class="section-title" style="margin-bottom:1rem;"><i class="fas fa-store"></i> Produk</h2>
    <div class="products-grid">
        @foreach($products as $product)
        @include('components.product-card', ['product' => $product])
        @endforeach
    </div>
    <div class="pagination">{{ $products->links('components.pagination') }}</div>
    @endif

    @if($reviews->count())
    <div class="reviews-section" style="margin-top:2rem;">
        <h2 class="section-title" style="margin-bottom:1rem;"><i class="fas fa-star"></i> Review</h2>
        @foreach($reviews as $review)
        <div class="review-card">
            <div class="review-header">
                <div class="review-avatar">{{ strtoupper(substr($review->reviewer->name, 0, 1)) }}</div>
                <div class="review-meta"><div class="review-name">{{ $review->reviewer->name }}</div><div class="review-date">{{ $review->created_at->diffForHumans() }}</div></div>
                <div class="review-stars">@for($i=1;$i<=5;$i++)<i class="fas fa-star" style="color:{{ $i<=$review->rating ? 'var(--accent-gold)' : 'var(--text-muted)' }}"></i>@endfor</div>
            </div>
            <div class="review-comment">{{ $review->comment }}</div>
        </div>
        @endforeach
    </div>
    @endif
</div></div>
@endsection
