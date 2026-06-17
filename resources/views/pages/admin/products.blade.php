@extends('layouts.app')
@section('title', 'Kelola Produk — Admin exbarang.id')
@section('content')
<div class="section"><div class="container">
    <div class="dashboard-header"><h1><i class="fas fa-box"></i> Kelola Produk</h1><a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a></div>
    <div class="table-container">
        <table class="data-table">
            <thead><tr><th>Produk</th><th>Penjual</th><th>Harga</th><th>Grade</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach($products as $product)
            <tr>
                <td><div style="display:flex;align-items:center;gap:0.5rem;">@if($product->images->first())<img src="{{ asset($product->images->first()->image_path) }}" style="width:40px;height:40px;object-fit:cover;border-radius:4px;">@endif {{ Str::limit($product->title, 35) }}</div></td>
                <td>{{ $product->user->name }}</td>
                <td style="font-weight:600;">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td><span class="badge badge-grade-{{ strtolower($product->grade) }}">{{ $product->grade }}</span></td>
                <td><span class="status-badge status-{{ $product->status === 'active' ? 'completed' : ($product->status === 'pending' ? 'pending' : 'cancelled') }}">{{ ucfirst($product->status) }}</span></td>
                <td style="display:flex;gap:0.3rem;">
                    @if($product->status === 'pending')
                    <form action="{{ route('admin.products.verify', $product->id) }}" method="POST">@csrf<button class="btn btn-primary btn-sm"><i class="fas fa-check"></i></button></form>
                    <form action="{{ route('admin.products.reject', $product->id) }}" method="POST">@csrf<button class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button></form>
                    @endif
                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-ghost btn-sm"><i class="fas fa-eye"></i></a>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $products->links('components.pagination') }}</div>
</div></div>
@endsection
