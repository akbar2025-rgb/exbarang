@extends('layouts.app')
@section('title', 'Produk — exbarang.id')
@section('content')
<div class="section">
    <div class="container">
        <div class="section-header">
            <h1 class="section-title"><i class="fas fa-store"></i> Semua Produk</h1>
        </div>

        {{-- Filters --}}
        <form action="{{ route('products.index') }}" method="GET" style="margin-bottom:1.5rem;">
            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;align-items:center;">
                <input type="text" name="search" class="form-input" placeholder="Cari produk..." value="{{ request('search') }}" style="max-width:300px;">
                <select name="category" class="form-select" style="max-width:180px;" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="grade" class="form-select" style="max-width:130px;" onchange="this.form.submit()">
                    <option value="">Semua Grade</option>
                    <option value="A" {{ request('grade') === 'A' ? 'selected' : '' }}>Grade A</option>
                    <option value="B" {{ request('grade') === 'B' ? 'selected' : '' }}>Grade B</option>
                    <option value="C" {{ request('grade') === 'C' ? 'selected' : '' }}>Grade C</option>
                </select>
                <select name="sort" class="form-select" style="max-width:150px;" onchange="this.form.submit()">
                    <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                    <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Terpopuler</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Filter</button>
            </div>
        </form>

        <div class="products-grid">
            @forelse($products as $product)
            @include('components.product-card', ['product' => $product])
            @empty
            <div class="empty-state" style="grid-column:1/-1;">
                <i class="fas fa-box-open"></i>
                <h3>Produk tidak ditemukan</h3>
                <p>Coba ubah filter pencarian Anda.</p>
            </div>
            @endforelse
        </div>

        <div class="pagination">
            {{ $products->appends(request()->query())->links('components.pagination') }}
        </div>
    </div>
</div>
@endsection
