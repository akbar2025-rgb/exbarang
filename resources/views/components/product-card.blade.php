<div class="product-card animate-on-scroll">
    <div class="product-card-image">
        @if($product->images->first())
        <a href="{{ route('products.show', $product->id) }}">
            <img src="{{ asset($product->images->first()->image_path) }}" alt="{{ $product->title }}" loading="lazy">
        </a>
        @else
        <div style="height:100%;display:flex;align-items:center;justify-content:center;color:var(--text-muted);">
            <i class="fas fa-image" style="font-size:2rem;"></i>
        </div>
        @endif
        <div class="product-badges">
            <span class="badge badge-grade-{{ strtolower($product->grade) }}">Grade {{ $product->grade }}</span>
            @if($product->isBoosted())
            <span class="badge badge-boosted"><i class="fas fa-rocket"></i> Boost</span>
            @endif
            @if($product->is_verified)
            <span class="badge badge-verified"><i class="fas fa-check"></i> Verified</span>
            @endif
        </div>
        @auth
        <form action="{{ route('wishlist.toggle') }}" method="POST" style="display:inline;">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button type="submit" class="product-wishlist-btn {{ auth()->user()->wishlists->where('product_id', $product->id)->count() ? 'active' : '' }}">
                <i class="fas fa-heart"></i>
            </button>
        </form>
        @endauth
    </div>
    <div class="product-card-body">
        <div class="product-card-category">{{ $product->category->name ?? '' }}</div>
        <div class="product-card-title">
            <a href="{{ route('products.show', $product->id) }}">{{ $product->title }}</a>
        </div>
        <div class="product-card-price-row">
            <div>
                <span class="product-card-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @if($product->original_price)
                <span class="product-card-original-price">Rp {{ number_format($product->original_price, 0, ',', '.') }}</span>
                @endif
            </div>
        </div>
        <div class="product-card-meta">
            <div class="product-card-seller">
                <div class="user-avatar-sm" style="width:20px;height:20px;font-size:0.6rem;">{{ strtoupper(substr($product->user->name ?? 'U', 0, 1)) }}</div>
                {{ Str::limit($product->user->name ?? 'Unknown', 15) }}
            </div>
            <div class="product-card-views"><i class="fas fa-eye"></i> {{ number_format($product->views) }}</div>
        </div>
    </div>
</div>
