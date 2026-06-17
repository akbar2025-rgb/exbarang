@extends('layouts.app')
@section('title', 'Pesanan Saya — exbarang.id')
@section('content')
<div class="section">
    <div class="container">
        <h1 class="section-title" style="margin-bottom:2rem;"><i class="fas fa-box"></i> Pesanan Saya</h1>
        @forelse($orders as $order)
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-md);padding:1.25rem;margin-bottom:1rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
                <div>
                    <span style="font-size:0.8rem;color:var(--text-muted);">{{ $order->order_number }}</span>
                    <span class="status-badge status-{{ $order->order_status }}">{{ $order->statusLabel() }}</span>
                </div>
                <span style="font-size:0.8rem;color:var(--text-muted);">{{ $order->created_at->format('d M Y') }}</span>
            </div>
            <div style="display:flex;gap:1rem;align-items:center;">
                @if($order->product->images->first())
                <img src="{{ asset($order->product->images->first()->image_path) }}" alt="" style="width:80px;height:80px;object-fit:cover;border-radius:var(--radius-sm);">
                @endif
                <div style="flex:1;">
                    <div style="font-weight:600;">{{ $order->product->title }}</div>
                    <div style="font-size:0.85rem;color:var(--text-muted);">
                        {{ $order->buyer_id === auth()->id() ? 'Penjual: ' . $order->seller->name : 'Pembeli: ' . $order->buyer->name }}
                    </div>
                </div>
                <div style="text-align:right;">
                    <div style="font-weight:700;color:var(--accent-emerald);">Rp {{ number_format($order->amount, 0, ',', '.') }}</div>
                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-ghost btn-sm" style="margin-top:0.5rem;">Detail</a>
                </div>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <i class="fas fa-box-open"></i>
            <h3>Belum ada pesanan</h3>
            <p>Mulai belanja di <a href="{{ route('products.index') }}">marketplace</a>.</p>
        </div>
        @endforelse
        <div class="pagination">{{ $orders->links('components.pagination') }}</div>
    </div>
</div>
@endsection
