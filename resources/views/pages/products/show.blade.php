@extends('layouts.app')
@section('title', $product->title . ' — exbarang.id')
@section('content')
<div class="product-detail">
    <div class="container">
        <div class="product-detail-grid">
            {{-- Gallery --}}
            <div class="product-gallery">
                <div class="gallery-main" id="mainImage">
                    @if($product->images->first())
                    <img src="{{ asset($product->images->first()->image_path) }}" alt="{{ $product->title }}" id="mainImageSrc">
                    @endif
                </div>
                <div class="gallery-thumbs">
                    @foreach($product->images as $idx => $image)
                    <div class="gallery-thumb {{ $idx === 0 ? 'active' : '' }}" onclick="changeImage(this, '{{ asset($image->image_path) }}')">
                        <img src="{{ asset($image->image_path) }}" alt="{{ $image->angle }}">
                    </div>
                    @endforeach
                </div>
                @if($product->images->count() > 1)
                <div class="gallery-360-label">
                    <i class="fas fa-camera"></i> Foto produk dari berbagai sudut — {{ $product->images->count() }} foto tersedia
                </div>
                @endif
            </div>

            {{-- Product Info --}}
            <div class="product-info">
                <div class="product-info-header">
                    <div class="product-info-category">{{ $product->category->name ?? '' }}</div>
                    <h1 class="product-info-title">{{ $product->title }}</h1>
                    <div>
                        <span class="product-info-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        @if($product->original_price)
                        <span class="product-info-original">Rp {{ number_format($product->original_price, 0, ',', '.') }}</span>
                        @php $disc = round((1 - $product->price / $product->original_price) * 100); @endphp
                        <span class="product-discount-badge">-{{ $disc }}%</span>
                        @endif
                    </div>
                </div>

                {{-- Grade Box --}}
                <div class="product-grade-box">
                    <div class="grade-circle grade-{{ strtolower($product->grade) }}">{{ $product->grade }}</div>
                    <div class="grade-info">
                        <h4>Grade {{ $product->grade }} — {{ $product->gradeLabel() }}</h4>
                        <p>Kondisi: {{ ucfirst(str_replace('_', ' ', $product->condition_detail)) }}</p>
                    </div>
                </div>

                {{-- Details --}}
                <div class="product-details-list">
                    @if($product->brand)
                    <div class="detail-item"><i class="fas fa-tag"></i><span>Brand</span><strong>{{ $product->brand }}</strong></div>
                    @endif
                    @if($product->location)
                    <div class="detail-item"><i class="fas fa-map-marker-alt"></i><span>Lokasi</span><strong>{{ $product->location }}</strong></div>
                    @endif
                    @if($product->weight)
                    <div class="detail-item"><i class="fas fa-weight-hanging"></i><span>Berat</span><strong>{{ $product->weight }} kg</strong></div>
                    @endif
                    <div class="detail-item"><i class="fas fa-eye"></i><span>Dilihat</span><strong>{{ number_format($product->views) }}x</strong></div>
                </div>

                {{-- Description --}}
                <div class="product-description">
                    <h3><i class="fas fa-info-circle"></i> Deskripsi Produk</h3>
                    <p>{{ $product->description }}</p>
                    @if($product->defects)
                    <h3 style="margin-top:1rem;"><i class="fas fa-exclamation-triangle" style="color:var(--accent-gold)"></i> Catatan Kondisi</h3>
                    <p>{{ $product->defects }}</p>
                    @endif
                    @if($product->history)
                    <h3 style="margin-top:1rem;"><i class="fas fa-history"></i> Riwayat Barang</h3>
                    <p>{{ $product->history }}</p>
                    @endif
                </div>

                {{-- Escrow Box --}}
                <div class="escrow-box">
                    <h4><i class="fas fa-shield-alt"></i> Proteksi Pembeli exbarang</h4>
                    <p>✅ Escrow Payment — Dana ditahan hingga barang diterima sesuai deskripsi.<br>
                    ✅ Garansi Retur 3 Hari — Tidak sesuai? Uang kembali 100%.<br>
                    ✅ Verifikasi Grading — Kondisi barang dicek oleh tim profesional.</p>
                </div>

                {{-- Action Buttons --}}
                @if($product->status === 'active')
                <div class="product-actions">
                    @auth
                        @if($product->user_id !== auth()->id())
                        <a href="{{ route('checkout', $product->id) }}" class="btn btn-primary btn-lg"><i class="fas fa-shopping-cart"></i> Beli Sekarang</a>
                        <form action="{{ route('wishlist.toggle') }}" method="POST" style="flex:0.4;">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn {{ $isWishlisted ? 'btn-danger' : 'btn-ghost' }} btn-lg btn-block">
                                <i class="fas fa-heart"></i>
                            </button>
                        </form>
                        <a href="{{ route('chat.index', ['user' => $product->user_id]) }}" class="btn btn-ghost btn-lg" style="flex:0.4;">
                            <i class="fas fa-comment-dots"></i>
                        </a>
                        @else
                        <span class="btn btn-ghost btn-lg" style="opacity:0.5;cursor:default;">Produk Anda sendiri</span>
                        @endif
                    @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg"><i class="fas fa-sign-in-alt"></i> Login untuk Membeli</a>
                    @endauth
                </div>
                @else
                <div class="product-actions">
                    <span class="btn btn-ghost btn-lg btn-block" style="opacity:0.5;">Produk Tidak Tersedia</span>
                </div>
                @endif

                {{-- Seller Card --}}
                <a href="{{ route('profile.show', $product->user->id) }}" class="seller-card">
                    <div class="seller-avatar">{{ strtoupper(substr($product->user->name, 0, 1)) }}</div>
                    <div class="seller-info">
                        <div class="seller-name">
                            {{ $product->user->name }}
                            @if($product->user->is_verified_seller)
                            <i class="fas fa-check-circle seller-verified"></i>
                            @endif
                            @if($product->user->isSellerPro())
                            <span class="badge badge-boosted" style="font-size:0.6rem;">PRO</span>
                            @endif
                        </div>
                        <div class="seller-stats">
                            <span class="seller-rating"><i class="fas fa-star"></i> {{ number_format($product->user->averageRating(), 1) }}</span>
                            <span>{{ $product->user->totalSales() }} terjual</span>
                            <span>{{ $product->user->city }}</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        {{-- Reviews --}}
        @if($product->reviews->count())
        <div class="reviews-section section">
            <h2 class="section-title"><i class="fas fa-star"></i> Review Pembeli</h2>
            @foreach($product->reviews as $review)
            <div class="review-card">
                <div class="review-header">
                    <div class="review-avatar">{{ strtoupper(substr($review->reviewer->name, 0, 1)) }}</div>
                    <div class="review-meta">
                        <div class="review-name">{{ $review->reviewer->name }}</div>
                        <div class="review-date">{{ $review->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="review-stars">
                        @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star" style="color: {{ $i <= $review->rating ? 'var(--accent-gold)' : 'var(--text-muted)' }}"></i>
                        @endfor
                    </div>
                </div>
                <div class="review-comment">{{ $review->comment }}</div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Related Products --}}
        @if($relatedProducts->count())
        <div class="section">
            <div class="section-header">
                <h2 class="section-title"><i class="fas fa-th-large"></i> Produk Serupa</h2>
            </div>
            <div class="products-grid">
                @foreach($relatedProducts as $rp)
                @include('components.product-card', ['product' => $rp])
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

@section('scripts')
<script>
function changeImage(thumb, src) {
    document.getElementById('mainImageSrc').src = src;
    document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
}
</script>
@endsection
@endsection
