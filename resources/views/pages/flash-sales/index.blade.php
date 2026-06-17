@extends('layouts.app')
@section('title', 'Flash Sale — exbarang.id')
@section('content')
<div class="section">
    <div class="container">
        @if($activeFlashSale)
        <div class="flash-sale-banner" style="margin-bottom:2rem;">
            <div class="flash-sale-header">
                <div class="flash-sale-title"><i class="fas fa-bolt"></i> {{ $activeFlashSale->title }}</div>
                <div class="auction-timer" data-end="{{ $activeFlashSale->end_time->toISOString() }}" style="background:transparent;padding:0;">
                    <div class="timer-block"><div class="timer-value timer-hours">--</div><div class="timer-label">Jam</div></div>
                    <div class="timer-block"><div class="timer-value timer-mins">--</div><div class="timer-label">Menit</div></div>
                    <div class="timer-block"><div class="timer-value timer-secs">--</div><div class="timer-label">Detik</div></div>
                </div>
            </div>
            <p style="color:var(--text-secondary);margin-bottom:1.5rem;position:relative;z-index:1;">{{ $activeFlashSale->description }}</p>
            <div class="products-grid" style="position:relative;z-index:1;">
                @foreach($activeFlashSale->products as $fsp)
                <div class="product-card">
                    <div class="product-card-image">
                        @if($fsp->product->images->first())
                        <a href="{{ route('products.show', $fsp->product->id) }}"><img src="{{ asset($fsp->product->images->first()->image_path) }}" alt=""></a>
                        @endif
                        <div class="product-badges"><span class="badge badge-flash"><i class="fas fa-bolt"></i> -{{ $activeFlashSale->discount_percent }}%</span></div>
                    </div>
                    <div class="product-card-body">
                        <div class="product-card-title"><a href="{{ route('products.show', $fsp->product->id) }}">{{ $fsp->product->title }}</a></div>
                        <div class="product-card-price-row">
                            <span class="product-card-price">Rp {{ number_format($fsp->flash_price, 0, ',', '.') }}</span>
                            <span class="product-card-original-price">Rp {{ number_format($fsp->product->price, 0, ',', '.') }}</span>
                        </div>
                        <div style="font-size:0.8rem;color:var(--text-muted);">Stok: {{ $fsp->stock - $fsp->sold }} tersisa</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="empty-state"><i class="fas fa-bolt"></i><h3>Tidak ada flash sale aktif</h3><p>Nantikan event flash sale berikutnya!</p></div>
        @endif

        @if($upcomingFlashSales->count())
        <h2 class="section-title" style="margin-top:2rem;"><i class="fas fa-clock"></i> Flash Sale Mendatang</h2>
        @foreach($upcomingFlashSales as $ufs)
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-md);padding:1.25rem;margin-top:1rem;">
            <h3 style="margin-bottom:0.3rem;">{{ $ufs->title }}</h3>
            <p style="font-size:0.85rem;color:var(--text-muted);">Mulai: {{ $ufs->start_time->format('d M Y H:i') }} — Diskon {{ $ufs->discount_percent }}%</p>
        </div>
        @endforeach
        @endif
    </div>
</div>
@section('scripts')
<script>
document.querySelectorAll('.auction-timer').forEach(timer => {
    const end = new Date(timer.dataset.end);
    setInterval(() => {
        const diff = end - new Date();
        if (diff <= 0) return;
        timer.querySelector('.timer-hours').textContent = String(Math.floor(diff/3600000)).padStart(2,'0');
        timer.querySelector('.timer-mins').textContent = String(Math.floor((diff%3600000)/60000)).padStart(2,'0');
        timer.querySelector('.timer-secs').textContent = String(Math.floor((diff%60000)/1000)).padStart(2,'0');
    }, 1000);
});
</script>
@endsection
@endsection
