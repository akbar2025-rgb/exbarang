@extends('layouts.app')
@section('title', 'Admin Dashboard — exbarang.id')
@section('content')
<div class="dashboard">
    <div class="container">
        <div class="dashboard-header"><h1>🛡️ Admin Dashboard</h1></div>
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-icon emerald"><i class="fas fa-users"></i></div><div class="stat-value">{{ $totalUsers }}</div><div class="stat-label">Total User</div></div>
            <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-box"></i></div><div class="stat-value">{{ $totalProducts }}</div><div class="stat-label">Total Produk</div></div>
            <div class="stat-card"><div class="stat-icon gold"><i class="fas fa-shopping-cart"></i></div><div class="stat-value">{{ $totalOrders }}</div><div class="stat-label">Total Order</div></div>
            <div class="stat-card"><div class="stat-icon purple"><i class="fas fa-money-bill-wave"></i></div><div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div><div class="stat-label">Revenue</div></div>
            <div class="stat-card" style="border-color:var(--accent-gold);"><div class="stat-icon pink"><i class="fas fa-exclamation-circle"></i></div><div class="stat-value" style="color:var(--accent-gold);">{{ $pendingProducts }}</div><div class="stat-label">Perlu Verifikasi</div></div>
        </div>
        <div style="display:flex;gap:0.75rem;margin-bottom:2rem;">
            <a href="{{ route('admin.products') }}" class="btn btn-primary"><i class="fas fa-box"></i> Kelola Produk</a>
            <a href="{{ route('admin.users') }}" class="btn btn-ghost"><i class="fas fa-users"></i> Kelola User</a>
            <a href="{{ route('admin.flash-sales') }}" class="btn btn-ghost"><i class="fas fa-bolt"></i> Flash Sales</a>
        </div>
        <h2 class="section-title" style="margin-bottom:1rem;"><i class="fas fa-receipt"></i> Order Terbaru</h2>
        <div class="table-container">
            <table class="data-table">
                <thead><tr><th>Order</th><th>Pembeli</th><th>Penjual</th><th>Produk</th><th>Jumlah</th><th>Status</th></tr></thead>
                <tbody>
                @foreach($recentOrders as $order)
                <tr>
                    <td style="font-size:0.8rem;">{{ $order->order_number }}</td>
                    <td>{{ $order->buyer->name }}</td>
                    <td>{{ $order->seller->name }}</td>
                    <td>{{ Str::limit($order->product->title, 30) }}</td>
                    <td style="font-weight:600;">Rp {{ number_format($order->amount, 0, ',', '.') }}</td>
                    <td><span class="status-badge status-{{ $order->order_status }}">{{ $order->statusLabel() }}</span></td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
