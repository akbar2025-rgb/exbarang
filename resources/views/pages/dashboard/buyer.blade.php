@extends('layouts.app')
@section('title', 'Dashboard Pembeli — exbarang.id')
@section('content')
<div class="dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>👋 Halo, {{ $user->name }}!</h1>
            <div><span class="badge badge-verified" style="font-size:0.8rem;padding:0.4rem 0.8rem;"><i class="fas fa-coins"></i> {{ number_format($user->loyalty_points) }} Poin</span></div>
        </div>
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon emerald"><i class="fas fa-box"></i></div><div class="stat-value">{{ $totalOrders }}</div><div class="stat-label">Total Pesanan</div></div>
            <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-check-circle"></i></div><div class="stat-value">{{ $completedOrders }}</div><div class="stat-label">Selesai</div></div>
            <div class="stat-card"><div class="stat-icon pink"><i class="fas fa-heart"></i></div><div class="stat-value">{{ $wishlistCount }}</div><div class="stat-label">Wishlist</div></div>
            <div class="stat-card"><div class="stat-icon gold"><i class="fas fa-coins"></i></div><div class="stat-value">{{ number_format($user->loyalty_points) }}</div><div class="stat-label">Poin Loyalitas</div></div>
        </div>

        <h2 class="section-title" style="margin-bottom:1rem;"><i class="fas fa-receipt"></i> Pesanan Terbaru</h2>
        @forelse($orders as $order)
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-md);padding:1rem;margin-bottom:0.75rem;display:flex;align-items:center;gap:1rem;">
            @if($order->product->images->first())<img src="{{ asset($order->product->images->first()->image_path) }}" style="width:60px;height:60px;object-fit:cover;border-radius:var(--radius-sm);">@endif
            <div style="flex:1;"><div style="font-weight:600;">{{ Str::limit($order->product->title, 40) }}</div><div style="font-size:0.8rem;color:var(--text-muted);">{{ $order->created_at->format('d M Y') }}</div></div>
            <span class="status-badge status-{{ $order->order_status }}">{{ $order->statusLabel() }}</span>
            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-ghost btn-sm">Detail</a>
        </div>
        @empty
        <div class="empty-state"><i class="fas fa-box-open"></i><h3>Belum ada pesanan</h3></div>
        @endforelse
    </div>
</div>
@endsection
