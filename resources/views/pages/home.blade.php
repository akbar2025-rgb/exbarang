@extends('layouts.app')

@section('title', 'exbarang.id — Marketplace Barang Bekas Terpercaya')

@section('content')
{{-- Hero Section --}}
<section class="hero">
    <div class="hero-content">
        <div class="hero-text">
            <h1>Jual Beli <span class="hero-highlight">Barang Bekas</span> Lebih <span class="hero-gold">Aman</span> & Terpercaya</h1>
            <p>Marketplace khusus barang bekas dengan sistem grading terstandarisasi, escrow payment, dan garansi retur 3 hari. Belanja hemat, hidup sustainable! 🌿</p>
            <div class="hero-actions">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg"><i class="fas fa-store"></i> Jelajahi Produk</a>
                <a href="{{ route('auctions.index') }}" class="btn btn-gold btn-lg"><i class="fas fa-gavel"></i> Lelang Premium</a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="hero-stat-value">10K+</div>
                    <div class="hero-stat-label">Produk</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value">5K+</div>
                    <div class="hero-stat-label">Penjual</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value">99%</div>
                    <div class="hero-stat-label">Puas</div>
                </div>
                <div class="hero-stat">
                    <div class="hero-stat-value">24/7</div>
                    <div class="hero-stat-label">Support</div>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-features">
                <div class="hero-feature animate-on-scroll">
                    <div class="hero-feature-icon"><i class="fas fa-award"></i></div>
                    <h3>Grading A/B/C</h3>
                    <p>Kondisi barang dinilai transparan oleh tim grading profesional</p>
                </div>
                <div class="hero-feature animate-on-scroll">
                    <div class="hero-feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Escrow Payment</h3>
                    <p>Dana ditahan aman hingga barang diterima sesuai deskripsi</p>
                </div>
                <div class="hero-feature animate-on-scroll">
                    <div class="hero-feature-icon" style="background: var(--gradient-gold)"><i class="fas fa-undo"></i></div>
                    <h3>Garansi Retur 3 Hari</h3>
                    <p>Tidak sesuai? Kembalikan dalam 3 hari, uang kembali 100%</p>
                </div>
                <div class="hero-feature animate-on-scroll">
                    <div class="hero-feature-icon" style="background: linear-gradient(135deg, #8B5CF6, #7C3AED)"><i class="fas fa-star"></i></div>
                    <h3>Grading Transparan</h3>
                    <p>Setiap barang dinilai Grade A/B/C oleh tim profesional kami</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Categories Strip --}}
<section class="section" style="padding-bottom: 0">
    <div class="container">
        <div class="categories-strip">
            <a href="{{ route('products.index') }}" class="category-chip {{ !request('category') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('products.index', ['category' => $cat->id]) }}" class="category-chip {{ request('category') == $cat->id ? 'active' : '' }}">
                <i class="{{ $cat->icon }}"></i> {{ $cat->name }}
                <span class="count">{{ $cat->products_count }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Active Flash Sale --}}
@if($activeFlashSale)
<section class="section">
    <div class="container">
        <div class="flash-sale-banner animate-on-scroll">
            <div class="flash-sale-header">
                <div class="flash-sale-title">
                   <i class="fas fa-bolt"></i> {{ $activeFlashSale->title }}
                </div>
                <a href="{{ route('flash-sales.index') }}" class="btn btn-sm" style="background: var(--accent-red); color: white;">
                    Lihat Semua <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div class="products-grid" style="position:relative; z-index:1;">
                @foreach($activeFlashSale->products->take(4) as $fsp)
                <div class="product-card">
                    <div class="product-card-image">
                        @if($fsp->product->images->first())
                        <img src="{{ asset($fsp->product->images->first()->image_path) }}" alt="{{ $fsp->product->title }}">
                        @endif
                        <div class="product-badges">
                            <span class="badge badge-flash"><i class="fas fa-bolt"></i> -{{ $activeFlashSale->discount_percent }}%</span>
                        </div>
                    </div>
                    <div class="product-card-body">
                        <div class="product-card-title">
                            <a href="{{ route('products.show', $fsp->product->id) }}">{{ $fsp->product->title }}</a>
                        </div>
                        <div class="product-card-price-row">
                            <span class="product-card-price">Rp {{ number_format($fsp->flash_price, 0, ',', '.') }}</span>
                            <span class="product-card-original-price">Rp {{ number_format($fsp->product->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- Active Auctions --}}
@if($activeAuctions->count())
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><i class="fas fa-gavel"></i> Lelang Premium Aktif</h2>
            <a href="{{ route('auctions.index') }}" class="btn btn-ghost btn-sm">Lihat Semua <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="products-grid">
            @foreach($activeAuctions as $auction)
            <div class="auction-card animate-on-scroll">
                <div class="product-card-image">
                    @if($auction->product->images->first())
                    <img src="{{ asset($auction->product->images->first()->image_path) }}" alt="{{ $auction->product->title }}">
                    @endif
                    <div class="product-badges">
                        <span class="badge badge-boosted"><i class="fas fa-gavel"></i> LELANG</span>
                    </div>
                </div>
                <div class="auction-timer" data-end="{{ $auction->end_time->toISOString() }}">
                    <div class="timer-block"><div class="timer-value timer-hours">--</div><div class="timer-label">Jam</div></div>
                    <div class="timer-block"><div class="timer-value timer-mins">--</div><div class="timer-label">Menit</div></div>
                    <div class="timer-block"><div class="timer-value timer-secs">--</div><div class="timer-label">Detik</div></div>
                </div>
                <div class="auction-info">
                    <div class="product-card-title">
                        <a href="{{ route('auctions.show', $auction->id) }}">{{ $auction->product->title }}</a>
                    </div>
                    <div class="auction-current-bid">Bid Tertinggi</div>
                    <div class="auction-bid-amount">Rp {{ number_format($auction->current_bid ?? $auction->start_price, 0, ',', '.') }}</div>
                    <div class="auction-bids-count"><i class="fas fa-users"></i> {{ $auction->total_bids }} bid</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Featured Products --}}
@if($featuredProducts->count())
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><i class="fas fa-fire"></i> Produk Unggulan</h2>
            <a href="{{ route('products.index', ['sort' => 'popular']) }}" class="btn btn-ghost btn-sm">Lihat Semua <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="products-grid">
            @foreach($featuredProducts as $product)
            @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- All Products --}}
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title"><i class="fas fa-th-large"></i> Semua Produk</h2>
            <div style="display:flex; gap: 0.5rem;">
                <a href="{{ route('products.index', ['sort' => 'latest']) }}" class="btn btn-ghost btn-sm {{ request('sort', 'latest') === 'latest' ? 'btn-primary' : '' }}">Terbaru</a>
                <a href="{{ route('products.index', ['sort' => 'price_low']) }}" class="btn btn-ghost btn-sm {{ request('sort') === 'price_low' ? 'btn-primary' : '' }}">Termurah</a>
                <a href="{{ route('products.index', ['sort' => 'popular']) }}" class="btn btn-ghost btn-sm {{ request('sort') === 'popular' ? 'btn-primary' : '' }}">Populer</a>
            </div>
        </div>
        <div class="products-grid">
            @forelse($products as $product)
            @include('components.product-card', ['product' => $product])
            @empty
            <div class="empty-state" style="grid-column: 1/-1;">
                <i class="fas fa-box-open"></i>
                <h3>Belum ada produk</h3>
                <p>Produk yang sesuai dengan pencarian Anda belum tersedia.</p>
            </div>
            @endforelse
        </div>
        <div class="pagination">
            {{ $products->appends(request()->query())->links('components.pagination') }}
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="section" style="padding: 4rem 0;">
    <div class="container">
        <div style="text-align: center; max-width: 600px; margin: 0 auto;">
            <h2 style="font-size: 1.8rem; font-weight: 800; margin-bottom: 0.75rem;">Punya Barang Tak Terpakai? 💰</h2>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">Ubah barang tak terpakai menjadi uang. Jual di exbarang dengan keamanan escrow dan jutaan pembeli potensial.</p>
            <div style="display: flex; gap: 0.75rem; justify-content: center;">
                @auth
                    @if(auth()->user()->isSeller())
                    <a href="{{ route('products.create') }}" class="btn btn-primary btn-lg"><i class="fas fa-plus-circle"></i> Jual Sekarang</a>
                    @endif
                @else
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg"><i class="fas fa-user-plus"></i> Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
// Auction countdown timers
document.querySelectorAll('.auction-timer').forEach(timer => {
    const end = new Date(timer.dataset.end);
    const update = () => {
        const now = new Date();
        const diff = end - now;
        if (diff <= 0) {
            timer.querySelector('.timer-hours').textContent = '00';
            timer.querySelector('.timer-mins').textContent = '00';
            timer.querySelector('.timer-secs').textContent = '00';
            return;
        }
        const h = Math.floor(diff / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);
        timer.querySelector('.timer-hours').textContent = String(h).padStart(2, '0');
        timer.querySelector('.timer-mins').textContent = String(m).padStart(2, '0');
        timer.querySelector('.timer-secs').textContent = String(s).padStart(2, '0');
    };
    update();
    setInterval(update, 1000);
});
</script>
@endsection
