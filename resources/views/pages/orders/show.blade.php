@extends('layouts.app')
@section('title', 'Detail Pesanan — exbarang.id')
@section('content')
<div class="section">
    <div class="container" style="max-width:800px;">
        <h1 class="section-title" style="margin-bottom:2rem;"><i class="fas fa-receipt"></i> Detail Pesanan</h1>
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:2rem;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
                <div>
                    <span style="font-size:0.85rem;color:var(--text-muted);">{{ $order->order_number }}</span>
                    <span class="status-badge status-{{ $order->order_status }}" style="margin-left:0.5rem;">{{ $order->statusLabel() }}</span>
                </div>
                <span style="font-size:0.85rem;color:var(--text-muted);">{{ $order->created_at->format('d M Y H:i') }}</span>
            </div>
            <div style="display:flex;gap:1rem;padding-bottom:1.5rem;border-bottom:1px solid var(--border-color);margin-bottom:1.5rem;">
                @if($order->product->images->first())
                <img src="{{ asset($order->product->images->first()->image_path) }}" style="width:120px;height:120px;object-fit:cover;border-radius:var(--radius-sm);">
                @endif
                <div>
                    <h3 style="margin-bottom:0.3rem;">{{ $order->product->title }}</h3>
                    <div style="font-size:0.85rem;color:var(--text-muted);">Grade {{ $order->product->grade }} — {{ $order->product->gradeLabel() }}</div>
                    <div style="font-size:1.2rem;font-weight:700;color:var(--accent-emerald);margin-top:0.5rem;">Rp {{ number_format($order->amount, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="product-details-list" style="margin:0 0 1.5rem;">
                <div class="detail-item"><i class="fas fa-user"></i><span>Pembeli</span><strong>{{ $order->buyer->name }}</strong></div>
                <div class="detail-item"><i class="fas fa-store"></i><span>Penjual</span><strong>{{ $order->seller->name }}</strong></div>
                <div class="detail-item"><i class="fas fa-credit-card"></i><span>Pembayaran</span><strong>{{ $order->payment_method }}</strong></div>
                <div class="detail-item"><i class="fas fa-truck"></i><span>Kurir</span><strong>{{ $order->shipping_courier }}</strong></div>
                @if($order->tracking_number)
                <div class="detail-item"><i class="fas fa-barcode"></i><span>No. Resi</span><strong>{{ $order->tracking_number }}</strong></div>
                @endif
                <div class="detail-item"><i class="fas fa-shield-alt"></i><span>Escrow</span><strong style="color:{{ $order->escrow_status === 'released' ? 'var(--accent-emerald)' : 'var(--accent-gold)' }}">{{ ucfirst($order->escrow_status) }}</strong></div>
            </div>

            <div class="escrow-box" style="margin-bottom:1.5rem;">
                <h4><i class="fas fa-shield-alt"></i> Status Escrow: {{ ucfirst($order->escrow_status) }}</h4>
                @if($order->escrow_status === 'held')
                <p>Dana sedang ditahan di escrow. Akan dirilis setelah pembeli mengkonfirmasi penerimaan barang.</p>
                @elseif($order->escrow_status === 'released')
                <p>Dana telah dirilis ke penjual pada {{ $order->completed_at?->format('d M Y H:i') }}.</p>
                @endif
            </div>

            @if($order->shipping_address)
            <div style="margin-bottom:1.5rem;">
                <h4 style="margin-bottom:0.5rem;"><i class="fas fa-map-marker-alt" style="color:var(--accent-emerald)"></i> Alamat Pengiriman</h4>
                <p style="color:var(--text-secondary);font-size:0.9rem;">{{ $order->shipping_address }}</p>
            </div>
            @endif

            {{-- Actions --}}
            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                @if($order->order_status === 'processing' && $order->seller_id === auth()->id())
                <form action="{{ route('orders.ship', $order->id) }}" method="POST" style="display:flex;gap:0.5rem;flex:1;">
                    @csrf
                    <input type="text" name="tracking_number" class="form-input" placeholder="Masukkan no. resi" required>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-truck"></i> Kirim</button>
                </form>
                @endif

                @if($order->order_status === 'shipped' && $order->buyer_id === auth()->id())
                <form action="{{ route('orders.confirm', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-check-circle"></i> Konfirmasi Terima Barang</button>
                </form>
                @endif

                @if($order->order_status === 'completed' && $order->buyer_id === auth()->id() && !$order->review)
                <div style="width:100%;margin-top:1rem;padding-top:1rem;border-top:1px solid var(--border-color);">
                    <h4 style="margin-bottom:0.75rem;"><i class="fas fa-star" style="color:var(--accent-gold)"></i> Beri Review</h4>
                    <form action="{{ route('reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <div class="form-group">
                            <select name="rating" class="form-select" required>
                                <option value="5">⭐⭐⭐⭐⭐ Sangat Puas</option>
                                <option value="4">⭐⭐⭐⭐ Puas</option>
                                <option value="3">⭐⭐⭐ Cukup</option>
                                <option value="2">⭐⭐ Kurang</option>
                                <option value="1">⭐ Kecewa</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <textarea name="comment" class="form-textarea" placeholder="Ceritakan pengalaman Anda..." rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Kirim Review</button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
