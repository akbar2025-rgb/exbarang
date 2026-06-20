@extends('layouts.app')
@section('title', 'Laporan Keuangan — exbarang.id')
@section('content')
<div class="dashboard">
    <div class="container">
        <div class="dashboard-header">
            <h1>📊 Laporan Keuangan</h1>
            <div style="display:flex;gap:0.5rem;">
                <a href="{{ route('reports.sales') }}" class="btn btn-ghost btn-sm"><i class="fas fa-file-invoice-dollar"></i> Laporan Penjualan</a>
                <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm"><i class="fas fa-arrow-left"></i> Dashboard</a>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon emerald"><i class="fas fa-money-bill-wave"></i></div>
                <div class="stat-value">Rp {{ number_format($grossRevenue, 0, ',', '.') }}</div>
                <div class="stat-label">Pendapatan Kotor</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon gold"><i class="fas fa-percentage"></i></div>
                <div class="stat-value">Rp {{ number_format($totalCommission, 0, ',', '.') }}</div>
                <div class="stat-label">Komisi Platform (7%)</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-wallet"></i></div>
                <div class="stat-value" style="color:var(--accent-emerald);">Rp {{ number_format($netIncome, 0, ',', '.') }}</div>
                <div class="stat-label">Pendapatan Bersih</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fas fa-truck"></i></div>
                <div class="stat-value">Rp {{ number_format($totalShipping, 0, ',', '.') }}</div>
                <div class="stat-label">Ongkir Diterima</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon pink"><i class="fas fa-clock"></i></div>
                <div class="stat-value" style="color:var(--accent-gold);">Rp {{ number_format($pendingFunds, 0, ',', '.') }}</div>
                <div class="stat-label">Dana Tertahan (Escrow)</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon emerald"><i class="fas fa-check-circle"></i></div>
                <div class="stat-value" style="color:var(--accent-emerald);">Rp {{ number_format($releasedFunds, 0, ',', '.') }}</div>
                <div class="stat-label">Dana Dirilis</div>
            </div>
        </div>

        {{-- Chart --}}
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;margin-bottom:1.5rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                <h2 class="section-title" style="margin:0;"><i class="fas fa-chart-line"></i> Grafik Keuangan Bulanan {{ $year }}</h2>
                <form method="GET" style="display:flex;gap:0.5rem;">
                    <select name="year" class="form-select" style="width:auto;" onchange="this.form.submit()">
                        @for($y = now()->year; $y >= now()->year - 2; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </form>
            </div>
            <div class="chart-container">
                <canvas id="financeChart" height="250"></canvas>
            </div>
        </div>

        {{-- Escrow Status --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
            <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;">
                <h3 style="margin-bottom:1rem;"><i class="fas fa-shield-alt" style="color:var(--accent-blue);"></i> Status Escrow</h3>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
                    <span style="color:var(--text-muted);">Dana Tertahan</span>
                    <strong style="color:var(--accent-gold);">Rp {{ number_format($pendingFunds, 0, ',', '.') }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
                    <span style="color:var(--text-muted);">Dana Dirilis</span>
                    <strong style="color:var(--accent-emerald);">Rp {{ number_format($releasedFunds, 0, ',', '.') }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding-top:0.75rem;border-top:1px solid var(--border-color);">
                    <span style="color:var(--text-secondary);">Total Transaksi</span>
                    <strong>Rp {{ number_format($pendingFunds + $releasedFunds, 0, ',', '.') }}</strong>
                </div>
            </div>
            <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;">
                <h3 style="margin-bottom:1rem;"><i class="fas fa-coins" style="color:var(--accent-gold);"></i> Ringkasan Pendapatan</h3>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
                    <span style="color:var(--text-muted);">Pendapatan Kotor</span>
                    <strong>Rp {{ number_format($grossRevenue, 0, ',', '.') }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.75rem;">
                    <span style="color:var(--text-muted);">Komisi (7%)</span>
                    <strong style="color:var(--accent-red);">- Rp {{ number_format($totalCommission, 0, ',', '.') }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding-top:0.75rem;border-top:1px solid var(--border-color);">
                    <span style="color:var(--text-secondary);font-weight:600;">Pendapatan Bersih</span>
                    <strong style="color:var(--accent-emerald);font-size:1.1rem;">Rp {{ number_format($netIncome, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        {{-- Transaction History --}}
        <h2 class="section-title" style="margin-bottom:1rem;"><i class="fas fa-list"></i> Riwayat Transaksi</h2>
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);overflow:hidden;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="border-bottom:1px solid var(--border-color);background:var(--bg-secondary);">
                        <th style="padding:0.75rem 1rem;text-align:left;font-size:0.85rem;color:var(--text-muted);">No. Pesanan</th>
                        <th style="padding:0.75rem 1rem;text-align:left;font-size:0.85rem;color:var(--text-muted);">Produk</th>
                        <th style="padding:0.75rem 1rem;text-align:left;font-size:0.85rem;color:var(--text-muted);">Tanggal</th>
                        <th style="padding:0.75rem 1rem;text-align:right;font-size:0.85rem;color:var(--text-muted);">Jumlah</th>
                        <th style="padding:0.75rem 1rem;text-align:right;font-size:0.85rem;color:var(--text-muted);">Komisi</th>
                        <th style="padding:0.75rem 1rem;text-align:right;font-size:0.85rem;color:var(--text-muted);">Bersih</th>
                        <th style="padding:0.75rem 1rem;text-align:center;font-size:0.85rem;color:var(--text-muted);">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $order)
                    <tr style="border-bottom:1px solid var(--border-color);">
                        <td style="padding:0.75rem 1rem;font-size:0.85rem;">{{ $order->order_number }}</td>
                        <td style="padding:0.75rem 1rem;font-size:0.85rem;">{{ Str::limit($order->product->title, 30) }}</td>
                        <td style="padding:0.75rem 1rem;font-size:0.8rem;color:var(--text-muted);">{{ $order->created_at->format('d M Y') }}</td>
                        <td style="padding:0.75rem 1rem;text-align:right;font-weight:600;">Rp {{ number_format($order->amount, 0, ',', '.') }}</td>
                        <td style="padding:0.75rem 1rem;text-align:right;color:var(--accent-red);">- Rp {{ number_format($order->commission, 0, ',', '.') }}</td>
                        <td style="padding:0.75rem 1rem;text-align:right;color:var(--accent-emerald);font-weight:600;">Rp {{ number_format($order->amount - $order->commission, 0, ',', '.') }}</td>
                        <td style="padding:0.75rem 1rem;text-align:center;"><span class="status-badge status-{{ $order->order_status }}">{{ $order->statusLabel() }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="padding:2rem;text-align:center;color:var(--text-muted);">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $transactions->links() }}
    </div>
</div>

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
var ctx = document.getElementById('financeChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($months),
        datasets: [
            {
                label: 'Pendapatan',
                data: @json($revenueData),
                backgroundColor: 'rgba(16, 185, 129, 0.7)',
                borderColor: '#10B981',
                borderWidth: 1,
                borderRadius: 6,
            },
            {
                label: 'Komisi',
                data: @json($commissionData),
                backgroundColor: 'rgba(239, 68, 68, 0.7)',
                borderColor: '#EF4444',
                borderWidth: 1,
                borderRadius: 6,
            },
            {
                label: 'Pendapatan Bersih',
                data: @json($netData),
                type: 'line',
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.3,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { labels: { color: '#5a5a72' } }
        },
        scales: {
            x: { ticks: { color: '#9a9ab0' }, grid: { color: 'rgba(0,0,0,0.05)' } },
            y: { ticks: { color: '#9a9ab0', callback: v => 'Rp ' + (v/1000000) + 'M' }, grid: { color: 'rgba(0,0,0,0.05)' } }
        }
    }
});
</script>
@endsection
@endsection
