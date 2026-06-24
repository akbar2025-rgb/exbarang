@extends('layouts.app')
@section('title', 'Laporan Keuangan — exbarang.id')
@section('content')
<div class="dashboard">
    <div class="container">

        {{-- Header --}}
        <div class="dashboard-header">
            <div>
                <h1>📊 Laporan Keuangan</h1>
                @if($isDummy)
                @endif
            </div>
            <div style="display:flex;gap:0.5rem;">
                <a href="{{ route('reports.sales') }}" class="btn btn-ghost btn-sm"><i class="fas fa-file-invoice-dollar"></i> Lap. Penjualan</a>
                <a href="{{ route('dashboard') }}" class="btn btn-ghost btn-sm"><i class="fas fa-arrow-left"></i> Dashboard</a>
            </div>
        </div>

        {{-- KPI Summary Cards --}}
        <div class="stats-grid" style="grid-template-columns:repeat(3,1fr);">
            <div class="stat-card" style="grid-column:1/2;">
                <div class="stat-icon emerald"><i class="fas fa-money-bill-wave"></i></div>
                <div class="stat-value">Rp {{ number_format($grossRevenue, 0, ',', '.') }}</div>
                <div class="stat-label">Pendapatan Kotor</div>
                @if($isDummy)<div style="font-size:0.7rem;color:var(--text-muted);margin-top:0.2rem;">total semua pesanan selesai</div>@endif
            </div>
            <div class="stat-card">
                <div class="stat-icon gold"><i class="fas fa-percentage"></i></div>
                <div class="stat-value">Rp {{ number_format($totalCommission, 0, ',', '.') }}</div>
                <div class="stat-label">Komisi Platform (7%)</div>
                @if($isDummy)<div style="font-size:0.7rem;color:var(--text-muted);margin-top:0.2rem;">dipotong otomatis</div>@endif
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-wallet"></i></div>
                <div class="stat-value" style="color:var(--accent-emerald);">Rp {{ number_format($netIncome, 0, ',', '.') }}</div>
                <div class="stat-label">Pendapatan Bersih</div>
                @if($isDummy)<div style="font-size:0.7rem;color:var(--accent-emerald);margin-top:0.2rem;">setelah komisi</div>@endif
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


        {{-- Profitability Indicator --}}
        @php
            $marginPct = $grossRevenue > 0 ? round(($netIncome / $grossRevenue) * 100, 1) : 93.0;
            $completedCount = $isDummy ? 12 : \App\Models\Order::where('seller_id', $user->id)->where('order_status','completed')->count();
            $cancelledCount = $isDummy ? 1  : \App\Models\Order::where('seller_id', $user->id)->where('order_status','cancelled')->count();
            $pendingCount   = $isDummy ? 2  : \App\Models\Order::where('seller_id', $user->id)->whereIn('order_status',['processing','shipped'])->count();
            $totalOrders    = $completedCount + $cancelledCount + $pendingCount;
            $avgOrderVal    = $totalOrders > 0 ? $grossRevenue / max($completedCount, 1) : 0;
        @endphp
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:1rem;margin-bottom:1.5rem;">

            {{-- Income Breakdown --}}
            <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;">
                <h3 style="margin-bottom:1.25rem;"><i class="fas fa-coins" style="color:var(--accent-gold);"></i> Rincian Pendapatan</h3>
                <div style="display:flex;flex-direction:column;gap:0.65rem;">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="color:var(--text-muted);">Pendapatan Kotor</span>
                        <strong>Rp {{ number_format($grossRevenue, 0, ',', '.') }}</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="color:var(--text-muted);">Komisi Platform (7%)</span>
                        <strong style="color:var(--accent-red);">&minus; Rp {{ number_format($totalCommission, 0, ',', '.') }}</strong>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="color:var(--text-muted);">Ongkos Kirim</span>
                        <strong style="color:var(--accent-blue);">+ Rp {{ number_format($totalShipping, 0, ',', '.') }}</strong>
                    </div>
                    <div style="border-top:1px solid var(--border-color);padding-top:0.65rem;display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-weight:700;">Pendapatan Bersih</span>
                        <strong style="color:var(--accent-emerald);font-size:1.15rem;">Rp {{ number_format($netIncome, 0, ',', '.') }}</strong>
                    </div>
                </div>
                {{-- Progress bar --}}
                <div style="margin-top:1.25rem;">
                    <div style="display:flex;justify-content:space-between;font-size:0.78rem;color:var(--text-muted);margin-bottom:0.35rem;">
                        <span>Margin Bersih</span><span style="font-weight:700;color:var(--accent-emerald);">{{ $marginPct }}%</span>
                    </div>
                    <div style="background:var(--bg-secondary);border-radius:var(--radius-full);height:8px;overflow:hidden;">
                        <div style="width:{{ min($marginPct,100) }}%;height:100%;background:linear-gradient(90deg,#10B981,#34D399);border-radius:var(--radius-full);"></div>
                    </div>
                </div>
            </div>

            {{-- Order Stats --}}
            <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;">
                <h3 style="margin-bottom:1.25rem;"><i class="fas fa-box-open" style="color:var(--accent-blue);"></i> Statistik Order</h3>
                <div style="display:flex;flex-direction:column;gap:0.9rem;">
                    <div style="text-align:center;padding:0.75rem;background:rgba(16,185,129,0.08);border-radius:var(--radius-md);border:1px solid rgba(16,185,129,0.2);">
                        <div style="font-size:1.6rem;font-weight:800;color:var(--accent-emerald);">{{ $completedCount }}</div>
                        <div style="font-size:0.75rem;color:var(--text-muted);">Order Selesai</div>
                    </div>
                    <div style="text-align:center;padding:0.75rem;background:rgba(245,158,11,0.08);border-radius:var(--radius-md);border:1px solid rgba(245,158,11,0.2);">
                        <div style="font-size:1.6rem;font-weight:800;color:var(--accent-gold);">{{ $pendingCount }}</div>
                        <div style="font-size:0.75rem;color:var(--text-muted);">Sedang Berjalan</div>
                    </div>
                    <div style="text-align:center;padding:0.75rem;background:var(--bg-secondary);border-radius:var(--radius-md);">
                        <div style="font-size:1.1rem;font-weight:800;">Rp {{ number_format($avgOrderVal, 0, ',', '.') }}</div>
                        <div style="font-size:0.75rem;color:var(--text-muted);">Rata-rata per Order</div>
                    </div>
                </div>
            </div>
        </div>


        {{-- Monthly Chart --}}
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;margin-bottom:1.5rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                <h2 class="section-title" style="margin:0;"><i class="fas fa-chart-line"></i> Grafik Keuangan Bulanan {{ $year }}</h2>
                @if(!$isDummy)
                <form method="GET" style="display:flex;gap:0.5rem;">
                    <select name="year" class="form-select" style="width:auto;" onchange="this.form.submit()">
                        @for($y = now()->year; $y >= now()->year - 2; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </form>
                @endif
            </div>
            <div class="chart-container" style="position:relative;height:260px;">
                <canvas id="financeChart"></canvas>
            </div>
        </div>

        {{-- Escrow Status --}}
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;margin-bottom:1.5rem;">
            <h3 style="margin-bottom:1rem;"><i class="fas fa-shield-alt" style="color:var(--accent-blue);"></i> Status Escrow</h3>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;">
                <div style="text-align:center;padding:1rem;background:rgba(245,158,11,0.07);border-radius:var(--radius-md);border:1px solid rgba(245,158,11,0.2);">
                    <i class="fas fa-hourglass-half" style="color:var(--accent-gold);font-size:1.4rem;margin-bottom:0.5rem;display:block;"></i>
                    <div style="font-weight:700;color:var(--accent-gold);">Rp {{ number_format($pendingFunds, 0, ',', '.') }}</div>
                    <div style="font-size:0.75rem;color:var(--text-muted);margin-top:0.2rem;">Tertahan di Escrow</div>
                </div>
                <div style="text-align:center;padding:1rem;background:rgba(16,185,129,0.07);border-radius:var(--radius-md);border:1px solid rgba(16,185,129,0.2);">
                    <i class="fas fa-check-double" style="color:var(--accent-emerald);font-size:1.4rem;margin-bottom:0.5rem;display:block;"></i>
                    <div style="font-weight:700;color:var(--accent-emerald);">Rp {{ number_format($releasedFunds, 0, ',', '.') }}</div>
                    <div style="font-size:0.75rem;color:var(--text-muted);margin-top:0.2rem;">Dana Dirilis</div>
                </div>
                <div style="text-align:center;padding:1rem;background:var(--bg-secondary);border-radius:var(--radius-md);">
                    <i class="fas fa-coins" style="color:var(--accent-blue);font-size:1.4rem;margin-bottom:0.5rem;display:block;"></i>
                    <div style="font-weight:700;">Rp {{ number_format($pendingFunds + $releasedFunds, 0, ',', '.') }}</div>
                    <div style="font-size:0.75rem;color:var(--text-muted);margin-top:0.2rem;">Total Perputaran</div>
                </div>
            </div>
        </div>


        {{-- Transaction History Table --}}
        <h2 class="section-title" style="margin-bottom:1rem;"><i class="fas fa-list-alt"></i> Riwayat Transaksi
            @if($isDummy)<span style="font-size:0.7rem;font-weight:500;color:var(--text-muted);margin-left:0.5rem;">(data contoh)</span>@endif
        </h2>
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);overflow:hidden;margin-bottom:1.5rem;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="border-bottom:1px solid var(--border-color);background:var(--bg-secondary);">
                        <th style="padding:0.75rem 1rem;text-align:left;font-size:0.8rem;color:var(--text-muted);">No. Pesanan</th>
                        <th style="padding:0.75rem 1rem;text-align:left;font-size:0.8rem;color:var(--text-muted);">Produk</th>
                        <th style="padding:0.75rem 1rem;text-align:left;font-size:0.8rem;color:var(--text-muted);">Pembeli</th>
                        <th style="padding:0.75rem 1rem;text-align:left;font-size:0.8rem;color:var(--text-muted);">Tanggal</th>
                        <th style="padding:0.75rem 1rem;text-align:right;font-size:0.8rem;color:var(--text-muted);">Jumlah</th>
                        <th style="padding:0.75rem 1rem;text-align:right;font-size:0.8rem;color:var(--text-muted);">Komisi</th>
                        <th style="padding:0.75rem 1rem;text-align:right;font-size:0.8rem;color:var(--text-muted);">Bersih</th>
                        <th style="padding:0.75rem 1rem;text-align:center;font-size:0.8rem;color:var(--text-muted);">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @if($isDummy)
                        @foreach($transactions as $order)
                        <tr style="border-bottom:1px solid var(--border-color);">
                            <td style="padding:0.7rem 1rem;font-size:0.8rem;font-family:monospace;">{{ $order->order_number }}</td>
                            <td style="padding:0.7rem 1rem;font-size:0.82rem;">{{ Str::limit($order->product_title, 32) }}</td>
                            <td style="padding:0.7rem 1rem;font-size:0.82rem;color:var(--text-muted);">{{ $order->buyer_name }}</td>
                            <td style="padding:0.7rem 1rem;font-size:0.78rem;color:var(--text-muted);">{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}</td>
                            <td style="padding:0.7rem 1rem;text-align:right;font-weight:600;">Rp {{ number_format($order->amount, 0, ',', '.') }}</td>
                            <td style="padding:0.7rem 1rem;text-align:right;color:var(--accent-red);font-size:0.82rem;">&minus; Rp {{ number_format($order->commission, 0, ',', '.') }}</td>
                            <td style="padding:0.7rem 1rem;text-align:right;color:var(--accent-emerald);font-weight:600;">Rp {{ number_format($order->net, 0, ',', '.') }}</td>
                            <td style="padding:0.7rem 1rem;text-align:center;">
                                <span class="status-badge status-{{ $order->order_status }}">{{ $order->status_label }}</span>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        @forelse($transactions as $order)
                        <tr style="border-bottom:1px solid var(--border-color);">
                            <td style="padding:0.7rem 1rem;font-size:0.8rem;font-family:monospace;">{{ $order->order_number }}</td>
                            <td style="padding:0.7rem 1rem;font-size:0.82rem;">{{ Str::limit($order->product->title, 32) }}</td>
                            <td style="padding:0.7rem 1rem;font-size:0.82rem;color:var(--text-muted);">{{ $order->buyer->name }}</td>
                            <td style="padding:0.7rem 1rem;font-size:0.78rem;color:var(--text-muted);">{{ $order->created_at->format('d M Y') }}</td>
                            <td style="padding:0.7rem 1rem;text-align:right;font-weight:600;">Rp {{ number_format($order->amount, 0, ',', '.') }}</td>
                            <td style="padding:0.7rem 1rem;text-align:right;color:var(--accent-red);font-size:0.82rem;">&minus; Rp {{ number_format($order->commission, 0, ',', '.') }}</td>
                            <td style="padding:0.7rem 1rem;text-align:right;color:var(--accent-emerald);font-weight:600;">Rp {{ number_format($order->amount - $order->commission, 0, ',', '.') }}</td>
                            <td style="padding:0.7rem 1rem;text-align:center;">
                                <span class="status-badge status-{{ $order->order_status }}">{{ $order->statusLabel() }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="8" style="padding:2.5rem;text-align:center;color:var(--text-muted);">Belum ada transaksi</td></tr>
                        @endforelse
                        <tr><td colspan="8" style="padding:0.5rem 1rem;">{{ $transactions->links() }}</td></tr>
                    @endif
                </tbody>
            </table>
        </div>


        {{-- Payment Method Breakdown (dummy) --}}
        @if($isDummy)
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
            <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;">
                <h3 style="margin-bottom:1rem;"><i class="fas fa-credit-card" style="color:var(--accent-purple,#8B5CF6);"></i> Metode Pembayaran</h3>
                @php
                    $payBreakdown = [
                        ['label'=>'Transfer Bank','pct'=>52,'color'=>'#3B82F6'],
                        ['label'=>'Dompet Digital','pct'=>35,'color'=>'#10B981'],
                        ['label'=>'Kartu Kredit','pct'=>13,'color'=>'#8B5CF6'],
                    ];
                @endphp
                @foreach($payBreakdown as $pb)
                <div style="margin-bottom:0.9rem;">
                    <div style="display:flex;justify-content:space-between;font-size:0.82rem;margin-bottom:0.25rem;">
                        <span>{{ $pb['label'] }}</span><span style="font-weight:600;">{{ $pb['pct'] }}%</span>
                    </div>
                    <div style="background:var(--bg-secondary);border-radius:var(--radius-full);height:7px;overflow:hidden;">
                        <div style="width:{{ $pb['pct'] }}%;height:100%;background:{{ $pb['color'] }};border-radius:var(--radius-full);"></div>
                    </div>
                </div>
                @endforeach
            </div>
            <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;">
                <h3 style="margin-bottom:1rem;"><i class="fas fa-shipping-fast" style="color:var(--accent-emerald);"></i> Kurir Terpakai</h3>
                @php
                    $courierBreakdown = [
                        ['label'=>'J&T Express','pct'=>38,'color'=>'#EF4444'],
                        ['label'=>'JNE','pct'=>29,'color'=>'#F59E0B'],
                        ['label'=>'SiCepat','pct'=>22,'color'=>'#10B981'],
                        ['label'=>'Lainnya','pct'=>11,'color'=>'#6B7280'],
                    ];
                @endphp
                @foreach($courierBreakdown as $cb)
                <div style="margin-bottom:0.9rem;">
                    <div style="display:flex;justify-content:space-between;font-size:0.82rem;margin-bottom:0.25rem;">
                        <span>{{ $cb['label'] }}</span><span style="font-weight:600;">{{ $cb['pct'] }}%</span>
                    </div>
                    <div style="background:var(--bg-secondary);border-radius:var(--radius-full);height:7px;overflow:hidden;">
                        <div style="width:{{ $cb['pct'] }}%;height:100%;background:{{ $cb['color'] }};border-radius:var(--radius-full);"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- CTA Banner --}}
        <div style="background:linear-gradient(135deg,#10B981,#059669);border-radius:var(--radius-lg);padding:1.5rem 2rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;">
            <div>
                <div style="font-size:1.1rem;font-weight:800;color:#fff;margin-bottom:0.25rem;">🚀 Mulai jualan dan raih pendapatan nyata!</div>
                <div style="font-size:0.85rem;color:rgba(255,255,255,0.85);">Data di atas adalah contoh. Upload produk pertama Anda sekarang.</div>
            </div>
            <a href="{{ route('products.create') }}" class="btn" style="background:#fff;color:#059669;font-weight:700;white-space:nowrap;flex-shrink:0;">
                <i class="fas fa-plus"></i> Jual Barang
            </a>
        </div>
        @endif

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
                label: 'Pendapatan Kotor',
                data: @json($revenueData),
                backgroundColor: 'rgba(16,185,129,0.65)',
                borderColor: '#10B981',
                borderWidth: 1,
                borderRadius: 5,
                order: 2,
            },
            {
                label: 'Komisi (7%)',
                data: @json($commissionData),
                backgroundColor: 'rgba(239,68,68,0.55)',
                borderColor: '#EF4444',
                borderWidth: 1,
                borderRadius: 5,
                order: 2,
            },
            {
                label: 'Pendapatan Bersih',
                data: @json($netData),
                type: 'line',
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59,130,246,0.08)',
                fill: true,
                tension: 0.38,
                pointRadius: 4,
                pointBackgroundColor: '#3B82F6',
                borderWidth: 2.5,
                order: 1,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { labels: { color: '#9a9ab0', font: { size: 12 } } },
            tooltip: {
                callbacks: {
                    label: ctx => ' ' + ctx.dataset.label + ': Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                }
            }
        },
        scales: {
            x: { ticks: { color: '#9a9ab0' }, grid: { color: 'rgba(0,0,0,0.04)' } },
            y: {
                ticks: {
                    color: '#9a9ab0',
                    callback: v => v >= 1000000 ? 'Rp ' + (v/1000000).toFixed(1) + 'M' : 'Rp ' + (v/1000).toFixed(0) + 'K'
                },
                grid: { color: 'rgba(0,0,0,0.04)' }
            }
        }
    }
});
</script>
@endsection
@endsection
