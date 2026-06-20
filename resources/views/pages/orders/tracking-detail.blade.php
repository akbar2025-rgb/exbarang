@extends('layouts.app')
@section('title', 'Detail Pengiriman — exbarang.id')
@section('content')
<div class="dashboard">
    <div class="container" style="max-width:900px;">
        <div class="dashboard-header">
            <h1>📦 Detail Pengiriman</h1>
            <a href="{{ route('tracking.index') }}" class="btn btn-ghost btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>

        {{-- Order Info Card --}}
        <div class="tracking-detail-card" style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;margin-bottom:1.5rem;">
            <div style="display:flex;gap:1rem;align-items:center;">
                @if($order->product->images->first())
                <img src="{{ asset($order->product->images->first()->image_path) }}" alt="{{ $order->product->title }}" style="width:80px;height:80px;border-radius:var(--radius-md);object-fit:cover;">
                @endif
                <div style="flex:1;">
                    <div style="font-size:0.8rem;color:var(--text-muted);">{{ $order->order_number }}</div>
                    <h2 style="font-size:1.1rem;font-weight:700;margin:0.2rem 0;">{{ $order->product->title }}</h2>
                    <div style="font-size:0.85rem;color:var(--text-muted);">
                        Penjual: {{ $order->seller->name }} · {{ $order->seller->city ?? '' }}
                    </div>
                </div>
                <span class="status-badge status-{{ $order->order_status }}">{{ $order->statusLabel() }}</span>
            </div>
        </div>

        {{-- Shipping Info --}}
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1.5rem;">
            <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;">
                <h3 style="font-size:0.9rem;color:var(--text-muted);margin-bottom:0.75rem;"><i class="fas fa-truck"></i> Info Pengiriman</h3>
                <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem;font-size:0.85rem;">
                    <span style="color:var(--text-muted);">Kurir</span>
                    <strong>{{ $order->shipping_courier ?? '-' }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem;font-size:0.85rem;">
                    <span style="color:var(--text-muted);">No. Resi</span>
                    <strong>{{ $order->tracking_number ?? '-' }}</strong>
                </div>
                @if($estimatedDelivery)
                <div style="display:flex;justify-content:space-between;margin-bottom:0.5rem;font-size:0.85rem;">
                    <span style="color:var(--text-muted);">Estimasi Sampai</span>
                    <strong style="color:var(--accent-gold);">{{ $estimatedDelivery->format('d M Y') }}</strong>
                </div>
                @endif
                <div style="display:flex;justify-content:space-between;font-size:0.85rem;">
                    <span style="color:var(--text-muted);">Ongkir</span>
                    <strong>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</strong>
                </div>
            </div>
            <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;">
                <h3 style="font-size:0.9rem;color:var(--text-muted);margin-bottom:0.75rem;"><i class="fas fa-map-marker-alt"></i> Alamat Tujuan</h3>
                <p style="font-size:0.85rem;line-height:1.5;color:var(--text-secondary);">
                    {{ $order->shipping_address ?? 'Alamat tidak tersedia' }}
                </p>
                <div style="margin-top:0.5rem;font-size:0.8rem;color:var(--text-muted);">
                    Penerima: {{ auth()->user()->name }}
                </div>
            </div>
        </div>

        {{-- Interactive Map --}}
        @if($order->shipped_at)
        <div class="tracking-map-container">
            <div class="tracking-map-header">
                <h3><i class="fas fa-map-marked-alt"></i> Peta Pengiriman Real-Time</h3>
                <span style="font-size:0.8rem;color:var(--text-muted);">
                    <i class="fas fa-circle" style="color:var(--accent-emerald);font-size:0.5rem;vertical-align:middle;"></i>
                    Live Tracking
                </span>
            </div>
            <div id="trackingMap" class="tracking-map"></div>
            <div class="map-legend">
                <div class="map-legend-item">
                    <div class="map-legend-dot" style="background:#10B981;"></div>
                    <span>Pengirim</span>
                </div>
                <div class="map-legend-item">
                    <div class="map-legend-dot" style="background:#3B82F6;"></div>
                    <span>Checkpoint</span>
                </div>
                <div class="map-legend-item">
                    <div class="map-legend-dot" style="background:#F59E0B;"></div>
                    <span>Posisi Paket</span>
                </div>
                <div class="map-legend-item">
                    <div class="map-legend-dot" style="background:#EF4444;"></div>
                    <span>Tujuan</span>
                </div>
            </div>
        </div>
        @endif

        {{-- Timeline --}}
        <h2 class="section-title" style="margin-bottom:1rem;"><i class="fas fa-route"></i> Timeline Pengiriman</h2>
        <div class="tracking-timeline">
            @foreach($timeline as $step)
            <div class="timeline-item {{ $step['completed'] ? 'completed' : 'pending' }}">
                <div class="timeline-dot {{ $step['completed'] ? 'completed' : '' }}">
                    <i class="fas {{ $step['icon'] }}"></i>
                </div>
                <div class="timeline-content">
                    <div class="timeline-title">{{ $step['title'] }}</div>
                    <div class="timeline-desc">{{ $step['description'] }}</div>
                    @if($step['date'])
                    <div class="timeline-date"><i class="far fa-clock"></i> {{ $step['date']->format('d M Y, H:i') }}</div>
                    @endif
                </div>
                <div class="timeline-status">
                    @if($step['completed'])
                    <i class="fas fa-check-circle" style="color:var(--accent-emerald);"></i>
                    @else
                    <i class="fas fa-clock" style="color:var(--text-muted);"></i>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        {{-- Courier Checkpoints --}}
        @if($courierCheckpoints)
        <h2 class="section-title" style="margin:1.5rem 0 1rem;"><i class="fas fa-map-marked-alt"></i> Checkpoint Kurir</h2>
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);overflow:hidden;">
            @foreach($courierCheckpoints as $idx => $checkpoint)
            <div style="display:flex;gap:1rem;padding:1rem 1.5rem;{{ $idx < count($courierCheckpoints) - 1 ? 'border-bottom:1px solid var(--border-color);' : '' }}">
                <div style="width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;background:{{ $idx === 0 ? 'var(--gradient-primary)' : 'var(--bg-secondary)' }};color:{{ $idx === 0 ? 'white' : 'var(--text-muted)' }};">
                    <i class="fas fa-map-pin"></i>
                </div>
                <div style="flex:1;">
                    <div style="font-size:0.9rem;font-weight:600;">{{ $checkpoint['status'] }}</div>
                    <div style="font-size:0.8rem;color:var(--text-muted);margin-top:0.2rem;">
                        <i class="fas fa-location-dot"></i> {{ $checkpoint['location'] }}
                    </div>
                </div>
                <div style="font-size:0.75rem;color:var(--text-muted);white-space:nowrap;">
                    {{ $checkpoint['time'] }}
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Actions --}}
        <div style="display:flex;gap:0.75rem;margin-top:1.5rem;justify-content:center;">
            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-ghost"><i class="fas fa-receipt"></i> Detail Pesanan</a>
            @if($order->order_status === 'shipped' || $order->order_status === 'processing')
            <form action="{{ route('orders.confirm', $order->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Konfirmasi Diterima</button>
            </form>
            @endif
            @if($order->order_status === 'completed' && !$order->review)
            <a href="{{ route('products.show', $order->product->id) }}" class="btn btn-primary"><i class="fas fa-star"></i> Beri Review</a>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
{{-- Leaflet.js CDN --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@if($order->shipped_at)
<script>
(function() {
    // Map checkpoint coordinates from controller
    var mapPoints = @json($mapCoordinates ?? []);

    if (mapPoints.length < 2) return;

    // Initialize map
    var map = L.map('trackingMap', {
        zoomControl: true,
        scrollWheelZoom: false
    });

    // OpenStreetMap tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap',
        maxZoom: 18
    }).addTo(map);

    // Custom icon factories
    function makeIcon(color, iconClass) {
        return L.divIcon({
            className: 'custom-marker',
            html: '<div style="background:' + color + ';width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-size:14px;box-shadow:0 2px 8px rgba(0,0,0,0.3);border:3px solid white;"><i class="fas ' + iconClass + '"></i></div>',
            iconSize: [32, 32],
            iconAnchor: [16, 16],
            popupAnchor: [0, -20]
        });
    }

    var markers = [];
    var latlngs = [];

    mapPoints.forEach(function(point, idx) {
        var lat = point.lat;
        var lng = point.lng;
        var isFirst = idx === 0;
        var isLast = idx === mapPoints.length - 1;
        var isCurrent = point.is_current || false;

        var color, iconClass;
        if (isFirst) {
            color = '#10B981'; iconClass = 'fa-store';
        } else if (isLast) {
            color = '#EF4444'; iconClass = 'fa-home';
        } else if (isCurrent) {
            color = '#F59E0B'; iconClass = 'fa-truck';
        } else {
            color = '#3B82F6'; iconClass = 'fa-map-pin';
        }

        var marker = L.marker([lat, lng], { icon: makeIcon(color, iconClass) })
            .addTo(map)
            .bindPopup('<strong>' + point.label + '</strong><br>' + point.status);

        markers.push(marker);
        latlngs.push([lat, lng]);
    });

    // Draw polyline route
    if (latlngs.length >= 2) {
        // Completed route (green)
        var currentIdx = mapPoints.findIndex(function(p) { return p.is_current; });
        if (currentIdx < 0) currentIdx = mapPoints.length - 1;

        var completedLatLngs = latlngs.slice(0, currentIdx + 1);
        var remainingLatLngs = latlngs.slice(currentIdx);

        if (completedLatLngs.length >= 2) {
            L.polyline(completedLatLngs, {
                color: '#10B981',
                weight: 4,
                opacity: 0.8,
                dashArray: null
            }).addTo(map);
        }

        if (remainingLatLngs.length >= 2) {
            L.polyline(remainingLatLngs, {
                color: '#9CA3AF',
                weight: 3,
                opacity: 0.5,
                dashArray: '10, 10'
            }).addTo(map);
        }
    }

    // Fit bounds to show all markers
    var group = new L.featureGroup(markers);
    map.fitBounds(group.getBounds().pad(0.15));
})();
</script>
@endif
@endsection
