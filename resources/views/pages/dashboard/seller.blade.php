@extends('layouts.app')
@section('title', 'Dashboard Penjual — exbarang.id')
@section('content')
<div class="dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>🏪 {{ $user->name }}</h1>
            <div style="display:flex;gap:0.5rem;">
                @if($user->isSellerPro())<span class="badge badge-boosted" style="font-size:0.8rem;padding:0.4rem 0.8rem;"><i class="fas fa-crown"></i> Seller Pro</span>@endif
                <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Jual Barang</a>
            </div>
        </div>

        @if(!$user->isSellerPro())
        <div class="seller-pro-banner">
            <i class="fas fa-crown"></i>
            <div style="flex:1;"><h3>Upgrade ke Seller Pro 🚀</h3><p>Dapatkan badge verified, boost listing, dan akses analytics. Mulai Rp 50.000/bulan.</p></div>
            <form action="{{ route('seller-pro.subscribe') }}" method="POST"><@csrf><button type="submit" class="btn btn-gold">Subscribe</button></form>
        </div>
        @endif

        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon emerald"><i class="fas fa-money-bill-wave"></i></div><div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div><div class="stat-label">Total Pendapatan</div></div>
            <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-shopping-cart"></i></div><div class="stat-value">{{ $totalSales }}</div><div class="stat-label">Terjual</div></div>
            <div class="stat-card"><div class="stat-icon purple"><i class="fas fa-box"></i></div><div class="stat-value">{{ $activeProducts }}/{{ $totalProducts }}</div><div class="stat-label">Produk Aktif</div></div>
            <div class="stat-card"><div class="stat-icon gold"><i class="fas fa-star"></i></div><div class="stat-value">{{ number_format($avgRating, 1) }}</div><div class="stat-label">Rating ({{ $totalReviews }} review)</div></div>
            <div class="stat-card"><div class="stat-icon pink"><i class="fas fa-clock"></i></div><div class="stat-value">{{ $pendingOrders }}</div><div class="stat-label">Perlu Diproses</div></div>
        </div>

        <h2 class="section-title" style="margin-bottom:1rem;"><i class="fas fa-receipt"></i> Penjualan Terbaru</h2>
        @forelse($sales as $order)
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-md);padding:1rem;margin-bottom:0.75rem;display:flex;align-items:center;gap:1rem;">
            @if($order->product->images->first())<img src="{{ asset($order->product->images->first()->image_path) }}" style="width:60px;height:60px;object-fit:cover;border-radius:var(--radius-sm);">@endif
            <div style="flex:1;"><div style="font-weight:600;">{{ Str::limit($order->product->title, 40) }}</div><div style="font-size:0.8rem;color:var(--text-muted);">Pembeli: {{ $order->buyer->name }}</div></div>
            <div style="font-weight:700;color:var(--accent-emerald);">Rp {{ number_format($order->amount, 0, ',', '.') }}</div>
            <span class="status-badge status-{{ $order->order_status }}">{{ $order->statusLabel() }}</span>
            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-ghost btn-sm">Detail</a>
        </div>
        @empty
        <div class="empty-state"><i class="fas fa-store"></i><h3>Belum ada penjualan</h3></div>
        @endforelse
    </div>
</div>
@endsection
