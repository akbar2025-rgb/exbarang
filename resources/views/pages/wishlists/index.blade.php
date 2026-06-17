@extends('layouts.app')
@section('title', 'Wishlist — exbarang.id')
@section('content')
<div class="section"><div class="container">
    <h1 class="section-title" style="margin-bottom:2rem;"><i class="fas fa-heart"></i> Wishlist Saya</h1>
    <div class="products-grid">
        @forelse($wishlists as $wishlist)
        @include('components.product-card', ['product' => $wishlist->product])
        @empty
        <div class="empty-state" style="grid-column:1/-1;"><i class="fas fa-heart"></i><h3>Wishlist kosong</h3><p>Tambahkan produk favorit ke wishlist Anda.</p><a href="{{ route('products.index') }}" class="btn btn-primary" style="margin-top:1rem;">Jelajahi Produk</a></div>
        @endforelse
    </div>
    <div class="pagination">{{ $wishlists->links('components.pagination') }}</div>
</div></div>
@endsection
