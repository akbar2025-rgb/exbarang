@extends('layouts.app')
@section('title', 'Laporan Penjualan — exbarang.id')
@section('content')
<div class="dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>📈 Laporan Penjualan</h1>
            <div style="display:flex;gap:0.5rem;">
                <a href="{{ route('reports.financial') }}" class="btn btn-ghost btn-sm"><i class="fas fa-chart-line"></i> Laporan Keuangan</a>
                <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm"><i class="fas fa-arrow-left"></i> Dashboard</a>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-shopping-bag"></i></div>
                <div class="stat-value">{{ $totalSales }}</div>
                <div class="stat-label">Total Penjualan</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon emerald"><i class="fas fa-money-bill-wave"></i></div>
                <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="stat-label">Total Pendapatan</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon gold"><i class="fas fa-calculator"></i></div>
                <div class="stat-value">Rp {{ number_format($avgOrderValue, 0, ',', '.') }}</div>
                <div class="stat-label">Rata-rata per Order</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fas fa-trophy"></i></div>
                <div class="stat-value">{{ $topProducts->count() }}</div>
                <div class="stat-label">Produk Terlaris</div>
            </div>
        </div>

        {{-- Sales Chart --}}
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;margin-bottom:1.5rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                <h2 class="section-title" style="margin:0;"><i class="fas fa-chart-bar"></i> Penjualan Bulanan {{ $year }}</h2>
                <form method="GET" style="display:flex;gap:0.5rem;">
                    <select name="year" class="form-select" style="width:auto;" onchange="this.form.submit()">
                        @for($y = now()->year; $y >= now()->year - 2; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </form>
            </div>
            <div class="chart-container">
                <canvas id="salesChart" height="250"></canvas>
            </div>
        </div>

        {{-- Two column: Top Products + Category Breakdown --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
            {{-- Top Products --}}
            <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;">
                <h3 style="margin-bottom:1rem;"><i class="fas fa-trophy" style="color:var(--accent-gold);"></i> Produk Terlaris</h3>
                @forelse($topProducts as $idx => $product)
                <div style="display:flex;align-items:center;gap:0.75rem;padding:0.6rem 0;border-bottom:1px solid var(--border-color);">
                    <div style="width:28px;height:28px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;background:{{ $idx === 0 ? 'var(--gradient-gold)' : 'var(--bg-secondary)' }};color:white;">
                        {{ $idx + 1 }}
                    </div>
                    @if($product->images->first())
                    <img src="{{ asset($product->images->first()->image_path) }}" alt="{{ $product->title }}" style="width:40px;height:40px;border-radius:var(--radius-sm);object-fit:cover;">
                    @endif
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:0.85rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $product->title }}</div>
                        <div style="font-size:0.75rem;color:var(--text-muted);">{{ $product->category->name ?? '' }} · {{ $product->orders_count }} terjual</div>
                    </div>
                    <div style="font-size:0.85rem;font-weight:600;color:var(--accent-emerald);">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                </div>
                @empty
                <p style="color:var(--text-muted);text-align:center;padding:1.5rem;">Belum ada produk terjual</p>
                @endforelse
            </div>

            {{-- Category Breakdown --}}
            <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;">
                <h3 style="margin-bottom:1rem;"><i class="fas fa-layer-group" style="color:var(--accent-purple);"></i> Penjualan per Kategori</h3>
                @forelse($salesByCategory as $cat)
                @php
                    $maxRev = $salesByCategory->max('revenue') ?: 1;
                    $pct = round(($cat->revenue / $maxRev) * 100);
                @endphp
                <div style="margin-bottom:0.75rem;">
                    <div style="display:flex;justify-content:space-between;font-size:0.85rem;margin-bottom:0.3rem;">
                        <span>{{ $cat->category }}</span>
                        <span style="color:var(--accent-emerald);font-weight:600;">Rp {{ number_format($cat->revenue, 0, ',', '.') }}</span>
                    </div>
                    <div style="height:6px;background:var(--bg-secondary);border-radius:var(--radius-full);overflow:hidden;">
                        <div style="height:100%;width:{{ $pct }}%;background:var(--gradient-primary);border-radius:var(--radius-full);"></div>
                    </div>
                    <div style="font-size:0.75rem;color:var(--text-muted);margin-top:0.2rem;">{{ $cat->count }} transaksi</div>
                </div>
                @empty
                <p style="color:var(--text-muted);text-align:center;padding:1.5rem;">Belum ada data kategori</p>
                @endforelse
            </div>
        </div>

        {{-- Order Status Distribution --}}
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;margin-bottom:1.5rem;">
            <h3 style="margin-bottom:1rem;"><i class="fas fa-chart-pie" style="color:var(--accent-blue);"></i> Distribusi Status Pesanan</h3>
            <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                @foreach(['pending' => ['Menunggu', 'var(--accent-gold)'], 'processing' => ['Diproses', 'var(--accent-blue)'], 'shipped' => ['Dikirim', 'var(--accent-purple)'], 'completed' => ['Selesai', 'var(--accent-emerald)'], 'cancelled' => ['Dibatalkan', 'var(--accent-red)']] as $status => [$label, $color])
                <div style="flex:1;min-width:120px;text-align:center;padding:1rem;background:var(--bg-secondary);border-radius:var(--radius-md);">
                    <div style="font-size:1.5rem;font-weight:800;color:{{ $color }};">{{ $statusDist->get($status, 0) }}</div>
                    <div style="font-size:0.8rem;color:var(--text-muted);margin-top:0.3rem;">{{ $label }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Orders --}}
        <h2 class="section-title" style="margin-bottom:1rem;"><i class="fas fa-receipt"></i> Pesanan Terbaru</h2>
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);overflow:hidden;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="border-bottom:1px solid var(--border-color);background:var(--bg-secondary);">
                        <th style="padding:0.75rem 1rem;text-align:left;font-size:0.85rem;color:var(--text-muted);">No. Pesanan</th>
                        <th style="padding:0.75rem 1rem;text-align:left;font-size:0.85rem;color:var(--text-muted);">Produk</th>
                        <th style="padding:0.75rem 1rem;text-align:left;font-size:0.85rem;color:var(--text-muted);">Pembeli</th>
                        <th style="padding:0.75rem 1rem;text-align:right;font-size:0.85rem;color:var(--text-muted);">Jumlah</th>
                        <th style="padding:0.75rem 1rem;text-align:center;font-size:0.85rem;color:var(--text-muted);">Status</th>
                        <th style="padding:0.75rem 1rem;text-align:left;font-size:0.85rem;color:var(--text-muted);">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr style="border-bottom:1px solid var(--border-color);">
                        <td style="padding:0.75rem 1rem;font-size:0.85rem;">{{ $order->order_number }}</td>
                        <td style="padding:0.75rem 1rem;font-size:0.85rem;">{{ Str::limit($order->product->title, 25) }}</td>
                        <td style="padding:0.75rem 1rem;font-size:0.85rem;">{{ $order->buyer->name }}</td>
                        <td style="padding:0.75rem 1rem;text-align:right;font-weight:600;">Rp {{ number_format($order->amount, 0, ',', '.') }}</td>
                        <td style="padding:0.75rem 1rem;text-align:center;"><span class="status-badge status-{{ $order->order_status }}">{{ $order->statusLabel() }}</span></td>
                        <td style="padding:0.75rem 1rem;font-size:0.8rem;color:var(--text-muted);">{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="padding:2rem;text-align:center;color:var(--text-muted);">Belum ada pesanan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
var ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($salesMonths),
        datasets: [
            {
                type: 'bar',
                label: 'Jumlah Penjualan',
                data: @json($salesCountData),
                backgroundColor: 'rgba(59, 130, 246, 0.7)',
                borderColor: '#3B82F6',
                borderWidth: 1,
                borderRadius: 6,
                yAxisID: 'y',
            },
            {
                type: 'line',
                label: 'Pendapatan (Rp)',
                data: @json($salesRevenueData),
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                fill: true,
                tension: 0.3,
                yAxisID: 'y1',
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { labels: { color: '#5a5a72' } }
        },
        scales: {
            x: { ticks: { color: '#9a9ab0' }, grid: { color: 'rgba(0,0,0,0.05)' } },
            y: {
                position: 'left',
                ticks: { color: '#9a9ab0', stepSize: 1 },
                grid: { color: 'rgba(0,0,0,0.05)' },
                title: { display: true, text: 'Penjualan', color: '#9a9ab0' }
            },
            y1: {
                position: 'right',
                ticks: { color: '#9a9ab0', callback: v => 'Rp ' + (v/1000000) + 'M' },
                grid: { drawOnChartArea: false },
                title: { display: true, text: 'Pendapatan', color: '#9a9ab0' }
            }
        }
    }
});
</script>
@endsection
@endsection
