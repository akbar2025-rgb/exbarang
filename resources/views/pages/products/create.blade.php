@extends('layouts.app')
@section('title', 'Jual Barang — exbarang.id')
@section('content')
<div class="section">
    <div class="container" style="max-width:800px;">
        <h1 class="section-title" style="margin-bottom:2rem;"><i class="fas fa-plus-circle"></i> Jual Barang Bekas</h1>
        <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:2rem;">
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Judul Produk *</label>
                    <input type="text" name="title" class="form-input" placeholder="Contoh: iPhone 13 Pro 256GB Graphite Mulus" value="{{ old('title') }}" required>
                    @error('title')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Kategori *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Brand</label>
                        <input type="text" name="brand" class="form-input" placeholder="Contoh: Apple, Nike" value="{{ old('brand') }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Harga Jual (Rp) *</label>
                        <input type="number" name="price" class="form-input" placeholder="8500000" value="{{ old('price') }}" required min="1000">
                        @error('price')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Harga Baru / Asli (Rp)</label>
                        <input type="number" name="original_price" class="form-input" placeholder="16999000" value="{{ old('original_price') }}">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Grade Kondisi *</label>
                        <select name="grade" class="form-select" required>
                            <option value="A" {{ old('grade') === 'A' ? 'selected' : '' }}>Grade A — Seperti Baru (90-100%)</option>
                            <option value="B" {{ old('grade', 'B') === 'B' ? 'selected' : '' }}>Grade B — Kondisi Baik (70-89%)</option>
                            <option value="C" {{ old('grade') === 'C' ? 'selected' : '' }}>Grade C — Cukup Layak (50-69%)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Detail Kondisi *</label>
                        <select name="condition_detail" class="form-select" required>
                            <option value="like_new" {{ old('condition_detail') === 'like_new' ? 'selected' : '' }}>Seperti Baru</option>
                            <option value="good" {{ old('condition_detail', 'good') === 'good' ? 'selected' : '' }}>Baik</option>
                            <option value="fair" {{ old('condition_detail') === 'fair' ? 'selected' : '' }}>Cukup</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi Produk *</label>
                    <textarea name="description" class="form-textarea" placeholder="Jelaskan kondisi barang secara detail..." required rows="5">{{ old('description') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Catatan Kecacatan / Defect</label>
                    <textarea name="defects" class="form-textarea" placeholder="Jelaskan kekurangan/cacat barang jika ada" rows="2">{{ old('defects') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Riwayat Barang</label>
                    <textarea name="history" class="form-textarea" placeholder="Asal pembelian, lama pemakaian, dll" rows="2">{{ old('history') }}</textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="location" class="form-input" placeholder="Jakarta Selatan" value="{{ old('location') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Berat (kg)</label>
                        <input type="number" name="weight" class="form-input" placeholder="0.5" value="{{ old('weight') }}" step="0.1">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Foto Produk (Multi-angle untuk 360°)</label>
                    <input type="file" name="images[]" class="form-input" multiple accept="image/*" style="padding:0.5rem;">
                    <div style="font-size:0.75rem;color:var(--text-muted);margin-top:0.3rem;">Upload 4-6 foto dari berbagai sudut. Foto pertama = foto utama. Max 5MB per foto.</div>
                </div>
                <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top:1rem;">
                    <i class="fas fa-upload"></i> Kirim Listing
                </button>
                <div style="font-size:0.8rem;color:var(--text-muted);text-align:center;margin-top:0.75rem;">
                    Produk akan muncul setelah diverifikasi oleh admin.
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
