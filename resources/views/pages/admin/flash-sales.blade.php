@extends('layouts.app')
@section('title', 'Flash Sales — Admin exbarang.id')
@section('content')
<div class="section"><div class="container">
    <div class="dashboard-header"><h1><i class="fas fa-bolt"></i> Flash Sales</h1><a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a></div>
    <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;margin-bottom:2rem;">
        <h3 style="margin-bottom:1rem;">Buat Flash Sale Baru</h3>
        <form action="{{ route('admin.flash-sales.store') }}" method="POST">
            @csrf
            <div class="form-row">
                <div class="form-group"><label class="form-label">Judul</label><input type="text" name="title" class="form-input" required></div>
                <div class="form-group"><label class="form-label">Diskon (%)</label><input type="number" name="discount_percent" class="form-input" required min="1" max="90" value="30"></div>
            </div>
            <div class="form-group"><label class="form-label">Deskripsi</label><textarea name="description" class="form-textarea" rows="2"></textarea></div>
            <div class="form-row">
                <div class="form-group"><label class="form-label">Mulai</label><input type="datetime-local" name="start_time" class="form-input" required></div>
                <div class="form-group"><label class="form-label">Selesai</label><input type="datetime-local" name="end_time" class="form-input" required></div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Buat Flash Sale</button>
        </form>
    </div>
    @foreach($flashSales as $fs)
    <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-md);padding:1.25rem;margin-bottom:0.75rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div><h3>{{ $fs->title }}</h3><div style="font-size:0.85rem;color:var(--text-muted);">{{ $fs->start_time->format('d M Y H:i') }} — {{ $fs->end_time->format('d M Y H:i') }} | Diskon {{ $fs->discount_percent }}%</div></div>
            <span class="status-badge status-{{ $fs->status === 'active' ? 'completed' : ($fs->status === 'upcoming' ? 'pending' : 'cancelled') }}">{{ ucfirst($fs->status) }}</span>
        </div>
    </div>
    @endforeach
</div></div>
@endsection
