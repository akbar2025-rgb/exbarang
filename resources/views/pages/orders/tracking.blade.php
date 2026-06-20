@extends('layouts.app')
@section('title', 'Lacak Pengiriman — exbarang.id')
@section('content')
<div class="dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>🚚 Lacak Pengiriman</h1>
            <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm"><i class="fas fa-arrow-left"></i> Dashboard</a>
        </div>

        {{-- Search Bar --}}
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;margin-bottom:1.5rem;">
            <form method="GET" action="{{ route('tracking.index') }}" style="display:flex;gap:0.75rem;">
                <div class="form-group" style="flex:1;margin:0;">
                    <input type="text" name="order_number" class="form-input" placeholder="Masukkan nomor pesanan (contoh: EXB-20260101-ABC123)" value="{{ request('order_number') }}">
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Lacak</button>
            </form>
        </div>

        {{-- Trackable Orders --}}
        <h2 class="section-title" style="margin-bottom:1rem;"><i class="fas fa-box-open"></i> Pesanan Saya</h2>

        @if($trackableOrders->count())
        <div class="tracking-list">
            @foreach($trackableOrders as $order)
            <a href="{{ route('tracking.detail', $order->id) }}" class="tracking-card">
                <div class="tracking-card-image">
                    @if($order->product->images->first())
                    <img src="{{ asset($order->product->images->first()->image_path) }}" alt="{{ $order->product->title }}">
                    @else
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;background:var(--bg-secondary);"><i class="fas fa-image" style="color:var(--text-muted);font-size:1.5rem;"></i></div>
                    @endif
                </div>
                <div class="tracking-card-body">
                    <div class="tracking-card-header">
                        <span class="tracking-card-order">{{ $order->order_number }}</span>
                        <span class="status-badge status-{{ $order->order_status }}">{{ $order->statusLabel() }}</span>
                    </div>
                    <h3 class="tracking-card-title">{{ Str::limit($order->product->title, 50) }}</h3>
                    <div class="tracking-card-info">
                        @if($order->tracking_number)
                        <span><i class="fas fa-barcode"></i> {{ $order->tracking_number }}</span>
                        @endif
                        @if($order->shipping_courier)
                        <span><i class="fas fa-truck"></i> {{ $order->shipping_courier }}</span>
                        @endif
                        <span><i class="fas fa-calendar"></i> {{ $order->created_at->format('d M Y') }}</span>
                    </div>
                    @if($order->shipped_at)
                    <div class="tracking-progress-bar">
                        @php
                            $steps = ['order_placed','paid','shipped','in_transit','delivered'];
                            $currentStep = match($order->order_status) {
                                'pending' => 0,
                                'processing' => 1,
                                'shipped' => 2,
                                'completed' => 4,
                                default => 0,
                            };
                            $progressPct = ($currentStep / 4) * 100;
                        @endphp
                        <div class="tracking-progress-fill" style="width:{{ $progressPct }}%;"></div>
                    </div>
                    <div class="tracking-progress-steps">
                        <span class="{{ $currentStep >= 0 ? 'active' : '' }}"><i class="fas fa-shopping-cart"></i> Order</span>
                        <span class="{{ $currentStep >= 1 ? 'active' : '' }}"><i class="fas fa-shield-alt"></i> Bayar</span>
                        <span class="{{ $currentStep >= 2 ? 'active' : '' }}"><i class="fas fa-box"></i> Dikirim</span>
                        <span class="{{ $currentStep >= 3 ? 'active' : '' }}"><i class="fas fa-route"></i> Transit</span>
                        <span class="{{ $currentStep >= 4 ? 'active' : '' }}"><i class="fas fa-home"></i> Sampai</span>
                    </div>
                    @endif
                </div>
                <div class="tracking-card-arrow">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </a>
            @endforeach
        </div>
        {{ $trackableOrders->links() }}
        @else
        <div style="text-align:center;padding:3rem;background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);">
            <i class="fas fa-box-open" style="font-size:3rem;color:var(--text-muted);margin-bottom:1rem;"></i>
            <h3 style="color:var(--text-secondary);">Belum ada pesanan untuk dilacak</h3>
            <p style="color:var(--text-muted);margin-top:0.5rem;">Pesanan yang sudah dikirim akan muncul di sini</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary" style="margin-top:1rem;"><i class="fas fa-store"></i> Mulai Belanja</a>
        </div>
        @endif
    </div>
</div>
@endsection
