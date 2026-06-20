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
            <form action="{{ route('seller-pro.subscribe') }}" method="POST">@csrf<button type="submit" class="btn btn-gold">Subscribe</button></form>
        </div>
        @endif

        {{-- Clickable Stats Grid --}}
        <div class="stats-grid">
            <a href="{{ route('reports.financial') }}" class="stat-card stat-clickable">
                <div class="stat-icon emerald"><i class="fas fa-money-bill-wave"></i></div>
                <div class="stat-value">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="stat-label">Total Pendapatan</div>
                <div class="stat-sublabel"><i class="fas fa-arrow-up"></i> Rp {{ number_format($thisMonthRevenue, 0, ',', '.') }} bulan ini</div>
            </a>
            <a href="{{ route('reports.sales') }}" class="stat-card stat-clickable">
                <div class="stat-icon blue"><i class="fas fa-shopping-cart"></i></div>
                <div class="stat-value">{{ $totalSales }}</div>
                <div class="stat-label">Terjual</div>
                <div class="stat-sublabel">Lihat laporan penjualan →</div>
            </a>
            <a href="{{ route('profile.show', $user->id) }}" class="stat-card stat-clickable">
                <div class="stat-icon purple"><i class="fas fa-box"></i></div>
                <div class="stat-value">{{ $activeProducts }}/{{ $totalProducts }}</div>
                <div class="stat-label">Produk Aktif</div>
                <div class="stat-sublabel">Kelola produk toko →</div>
            </a>
            <a href="{{ route('profile.show', $user->id) }}" class="stat-card stat-clickable">
                <div class="stat-icon gold"><i class="fas fa-star"></i></div>
                <div class="stat-value">{{ number_format($avgRating, 1) }}</div>
                <div class="stat-label">Rating ({{ $totalReviews }} review)</div>
                <div class="stat-sublabel">{{ $totalRatings }} total rating diberikan</div>
            </a>
            <a href="{{ route('orders.index') }}" class="stat-card stat-clickable">
                <div class="stat-icon pink"><i class="fas fa-clock"></i></div>
                <div class="stat-value">{{ $pendingOrders }}</div>
                <div class="stat-label">Perlu Diproses</div>
                <div class="stat-sublabel">{{ $orderStatusCounts['shipped'] }} dalam pengiriman →</div>
            </a>
        </div>

        {{-- Sales Chart + Order Status --}}
        <div class="dashboard-grid-2col">
            <div class="dashboard-card">
                <h2 class="section-title" style="margin-bottom:1rem;font-size:1.1rem;"><i class="fas fa-chart-line"></i> Penjualan 6 Bulan</h2>
                <div class="chart-container" style="height:260px;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
            <div class="dashboard-card">
                <h2 class="section-title" style="margin-bottom:1rem;font-size:1.1rem;"><i class="fas fa-tasks"></i> Status Pesanan</h2>
                @php $totalOrders = array_sum($orderStatusCounts); @endphp
                @foreach($orderStatusCounts as $status => $count)
                <div class="status-bar-item">
                    <div class="status-bar-label">
                        <span class="status-badge status-{{ $status }}">{{ ucfirst($status == 'pending' ? 'Menunggu' : ($status == 'processing' ? 'Diproses' : ($status == 'shipped' ? 'Dikirim' : ($status == 'completed' ? 'Selesai' : 'Dibatalkan')))) }}</span>
                        <span class="status-bar-count">{{ $count }}</span>
                    </div>
                    <div class="status-bar-track">
                        <div class="status-bar-fill status-bar-{{ $status }}" style="width:{{ $totalOrders > 0 ? ($count / $totalOrders * 100) : 0 }}%;"></div>
                    </div>
                </div>
                @endforeach
                <div style="margin-top:1rem;padding:0.75rem;background:var(--bg-secondary);border-radius:var(--radius-sm);font-size:0.85rem;color:var(--text-secondary);">
                    <i class="fas fa-info-circle"></i> Total: <strong>{{ $totalOrders }} pesanan</strong>
                </div>
            </div>
        </div>

        {{-- Top Products + Rating Distribution --}}
        <div class="dashboard-grid-2col">
            <div class="dashboard-card">
                <h2 class="section-title" style="margin-bottom:1rem;font-size:1.1rem;"><i class="fas fa-trophy"></i> Produk Terlaris</h2>
                @forelse($topProducts as $product)
                <div class="top-product-item">
                    @if($product->images->first())<img src="{{ asset($product->images->first()->image_path) }}" alt="{{ $product->title }}">@endif
                    <div style="flex:1;">
                        <div style="font-weight:600;font-size:0.9rem;">{{ Str::limit($product->title, 35) }}</div>
                        <div style="font-size:0.8rem;color:var(--text-muted);">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    </div>
                    <div style="text-align:center;">
                        <div style="font-weight:800;color:var(--accent-emerald);font-size:1.1rem;">{{ $product->sold_count }}</div>
                        <div style="font-size:0.7rem;color:var(--text-muted);">terjual</div>
                    </div>
                </div>
                @empty
                <div style="text-align:center;padding:2rem;color:var(--text-muted);">
                    <i class="fas fa-box-open" style="font-size:2rem;margin-bottom:0.5rem;"></i>
                    <p>Belum ada produk terjual</p>
                </div>
                @endforelse
            </div>
            <div class="dashboard-card">
                <h2 class="section-title" style="margin-bottom:1rem;font-size:1.1rem;"><i class="fas fa-star-half-alt"></i> Distribusi Rating Toko</h2>
                <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;">
                    <div style="text-align:center;">
                        <div style="font-size:2.5rem;font-weight:800;color:var(--accent-gold);">{{ number_format($avgRating, 1) }}</div>
                        <div style="color:var(--accent-gold);">
                            @for($i = 1; $i <= 5; $i++)<i class="fas fa-star" style="font-size:0.7rem;{{ $i <= round($avgRating) ? '' : 'opacity:0.3;' }}"></i>@endfor
                        </div>
                        <div style="font-size:0.75rem;color:var(--text-muted);margin-top:0.25rem;">{{ $totalRatings }} rating</div>
                    </div>
                    <div style="flex:1;">
                        @foreach($ratingDist as $star => $count)
                        <div class="rating-bar-item">
                            <span style="font-size:0.8rem;color:var(--text-secondary);min-width:2.5rem;">{{ $star }} ★</span>
                            <div class="rating-bar-track">
                                <div class="rating-bar-fill" style="width:{{ $totalRatings > 0 ? ($count / $totalRatings * 100) : 0 }}%;"></div>
                            </div>
                            <span style="font-size:0.8rem;color:var(--text-muted);min-width:1.5rem;text-align:right;">{{ $count }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Orders --}}
        <h2 class="section-title" style="margin-bottom:1rem;margin-top:1.5rem;"><i class="fas fa-receipt"></i> Penjualan Terbaru</h2>
        @forelse($sales as $order)
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-md);padding:1rem;margin-bottom:0.75rem;display:flex;align-items:center;gap:1rem;">
            @if($order->product->images->first())<img src="{{ asset($order->product->images->first()->image_path) }}" style="width:60px;height:60px;object-fit:cover;border-radius:var(--radius-sm);">@endif
            <div style="flex:1;"><div style="font-weight:600;">{{ Str::limit($order->product->title, 40) }}</div><div style="font-size:0.8rem;color:var(--text-muted);">Pembeli: {{ $order->buyer->name }} · {{ $order->created_at->format('d M Y') }}</div></div>
            <div style="font-weight:700;color:var(--accent-emerald);">Rp {{ number_format($order->amount, 0, ',', '.') }}</div>
            <span class="status-badge status-{{ $order->order_status }}">{{ $order->statusLabel() }}</span>
            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-ghost btn-sm">Detail</a>
        </div>
        @empty
        <div class="empty-state"><i class="fas fa-store"></i><h3>Belum ada penjualan</h3></div>
        @endforelse

        {{-- Recent Reviews --}}
        @if($recentReviews->count())
        <h2 class="section-title" style="margin-bottom:1rem;margin-top:1.5rem;"><i class="fas fa-comments"></i> Review Terbaru</h2>
        @foreach($recentReviews as $review)
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-md);padding:1rem;margin-bottom:0.75rem;">
            <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.5rem;">
                <div style="width:36px;height:36px;border-radius:50%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:0.9rem;">{{ strtoupper(substr($review->reviewer->name, 0, 1)) }}</div>
                <div>
                    <div style="font-weight:600;font-size:0.9rem;">{{ $review->reviewer->name }}</div>
                    <div style="color:var(--accent-gold);font-size:0.75rem;">
                        @for($i = 1; $i <= 5; $i++)<i class="fas fa-star" style="{{ $i <= $review->rating ? '' : 'opacity:0.3;'}}"></i>@endfor
                    </div>
                </div>
                <div style="margin-left:auto;font-size:0.75rem;color:var(--text-muted);">{{ $review->created_at->diffForHumans() }}</div>
            </div>
            <p style="font-size:0.9rem;color:var(--text-secondary);">{{ $review->comment }}</p>
        </div>
        @endforeach
        @endif

        {{-- Active Orders (need attention) --}}
        @if($activeOrders->count())
        <h2 class="section-title" style="margin-bottom:1rem;margin-top:1.5rem;"><i class="fas fa-bell"></i> Pesanan Aktif <span style="font-size:0.75rem;background:var(--accent-red);color:white;padding:0.2rem 0.5rem;border-radius:20px;margin-left:0.5rem;">{{ $activeOrders->count() }}</span></h2>
        <div class="active-orders-list">
            @foreach($activeOrders as $order)
            <a href="{{ route('orders.show', $order->id) }}" class="active-order-item" style="text-decoration:none;color:inherit;">
                @if($order->product->images->first())
                <img src="{{ asset($order->product->images->first()->image_path) }}" alt="" class="active-order-img">
                @else
                <div class="active-order-img" style="display:flex;align-items:center;justify-content:center;background:var(--bg-secondary);"><i class="fas fa-image" style="color:var(--text-muted);"></i></div>
                @endif
                <div class="active-order-info">
                    <h4>{{ Str::limit($order->product->title, 40) }}</h4>
                    <p>Pembeli: {{ $order->buyer->name }} · {{ $order->created_at->diffForHumans() }}</p>
                </div>
                <div style="text-align:right;">
                    <div style="font-weight:700;color:var(--accent-emerald);font-size:0.95rem;">Rp {{ number_format($order->amount, 0, ',', '.') }}</div>
                    <span class="status-badge status-{{ $order->order_status }}" style="font-size:0.7rem;">{{ $order->statusLabel() }}</span>
                </div>
            </a>
            @endforeach
        </div>
        @endif

        {{-- Rating Progress + Active Products --}}
        <div class="dashboard-grid-2col">
            {{-- Rating Progress --}}
            <div class="rating-progress">
                <div class="rating-progress-header">
                    <div>
                        <h2 class="section-title" style="font-size:1.1rem;"><i class="fas fa-chart-line"></i> Progres Rating Toko</h2>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:1.5rem;">
                    <div style="text-align:center;">
                        <div class="rating-progress-score">{{ number_format($avgRating, 1) }}</div>
                        <div class="rating-progress-stars">
                            @for($i = 1; $i <= 5; $i++)<i class="fas fa-star" style="{{ $i <= round($avgRating) ? '' : 'opacity:0.3;' }}"></i>@endfor
                        </div>
                        <div style="font-size:0.75rem;color:var(--text-muted);margin-top:0.3rem;">{{ $totalRatings }} rating</div>
                    </div>
                    <div style="flex:1;">
                        <div style="font-size:0.85rem;color:var(--text-secondary);margin-bottom:0.5rem;">
                            Progress menuju target <strong>{{ number_format($ratingTarget, 1) }}</strong> ⭐
                        </div>
                        <div class="rating-progress-bar">
                            <div class="rating-progress-fill" style="width:{{ $ratingProgress }}%;"></div>
                        </div>
                        <div style="font-size:0.8rem;color:var(--text-muted);margin-top:0.3rem;">
                            {{ number_format($ratingProgress, 0) }}% tercapai
                        </div>
                    </div>
                </div>
                <div class="rating-progress-target">
                    <i class="fas fa-lightbulb"></i>
                    <span>
                        @if($avgRating >= $ratingTarget)
                        🎉 Selamat! Rating Anda sudah mencapai target!
                        @elseif($avgRating >= 4.0)
                        Hampir sampai! Terus tingkatkan kualitas layanan.
                        @elseif($avgRating >= 3.0)
                        Respons cepat + foto jelas = rating lebih tinggi! 📸
                        @else
                        Mulai dari deskripsi jujur & pengiriman tepat waktu.
                        @endif
                    </span>
                </div>
            </div>

            {{-- Active Products --}}
            <div class="dashboard-card">
                <h2 class="section-title" style="margin-bottom:0.5rem;font-size:1.1rem;"><i class="fas fa-store"></i> Produk Aktif ({{ $activeProducts }})</h2>
                <p style="font-size:0.8rem;color:var(--text-muted);margin-bottom:0.75rem;">Produk yang sedang dijual di toko Anda</p>
                @if($activeProductsList->count())
                <div class="seller-products-mini">
                    @foreach($activeProductsList as $prod)
                    <a href="{{ route('products.show', $prod->id) }}" class="seller-product-mini" style="text-decoration:none;">
                        @if($prod->images->first())
                        <img src="{{ asset($prod->images->first()->image_path) }}" alt="{{ $prod->title }}">
                        @else
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><i class="fas fa-image" style="color:var(--text-muted);"></i></div>
                        @endif
                        <div class="seller-product-mini-overlay">
                            Rp {{ number_format($prod->price, 0, ',', '.') }}
                        </div>
                    </a>
                    @endforeach
                </div>
                @else
                <div style="text-align:center;padding:2rem;color:var(--text-muted);">
                    <i class="fas fa-box-open" style="font-size:2rem;margin-bottom:0.5rem;"></i>
                    <p>Belum ada produk aktif</p>
                    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm" style="margin-top:0.5rem;"><i class="fas fa-plus"></i> Jual Barang</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('salesChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($monthLabels),
        datasets: [{
            label: 'Penjualan',
            data: @json($monthlySales),
            backgroundColor: 'rgba(16, 185, 129, 0.7)',
            borderColor: '#10B981',
            borderWidth: 2,
            borderRadius: 6,
            yAxisID: 'y',
        }, {
            label: 'Pendapatan (Rp)',
            data: @json($monthlyRevenue),
            type: 'line',
            borderColor: '#F59E0B',
            backgroundColor: 'rgba(245, 158, 11, 0.1)',
            borderWidth: 2.5,
            tension: 0.4,
            pointRadius: 5,
            pointBackgroundColor: '#F59E0B',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            yAxisID: 'y1',
            fill: true,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: true, labels: { color: '#5a5a72', font: { size: 11 } } },
            tooltip: { backgroundColor: 'rgba(26, 26, 46, 0.9)' }
        },
        scales: {
            x: { grid: { display: false }, ticks: { color: '#9a9ab0' } },
            y: {
                beginAtZero: true,
                position: 'left',
                grid: { color: 'rgba(0,0,0,0.05)' },
                ticks: { color: '#9a9ab0', stepSize: 1 },
                title: { display: true, text: 'Penjualan', color: '#9a9ab0', font: { size: 10 } }
            },
            y1: {
                beginAtZero: true,
                position: 'right',
                grid: { display: false },
                ticks: {
                    color: '#9a9ab0',
                    callback: function(v) { return 'Rp ' + (v >= 1000000 ? (v/1000000).toFixed(1) + 'M' : (v >= 1000 ? (v/1000).toFixed(0) + 'K' : v)); }
                },
                title: { display: true, text: 'Pendapatan', color: '#9a9ab0', font: { size: 10 } }
            }
        }
    }
});
</script>
@endsection
