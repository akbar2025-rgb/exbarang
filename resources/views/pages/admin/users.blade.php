@extends('layouts.app')
@section('title', 'Kelola User — Admin exbarang.id')
@section('content')
<div class="section"><div class="container">
    <div class="dashboard-header"><h1><i class="fas fa-users"></i> Kelola User</h1><a href="{{ route('admin.dashboard') }}" class="btn btn-ghost btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a></div>
    <div class="table-container">
        <table class="data-table">
            <thead><tr><th>User</th><th>Email</th><th>Role</th><th>Kota</th><th>Produk</th><th>Order</th><th>Status</th></tr></thead>
            <tbody>
            @foreach($users as $user)
            <tr>
                <td><div style="display:flex;align-items:center;gap:0.5rem;"><div class="user-avatar-sm">{{ strtoupper(substr($user->name, 0, 1)) }}</div>{{ $user->name }}</div></td>
                <td style="font-size:0.85rem;">{{ $user->email }}</td>
                <td><span class="badge {{ $user->role === 'admin' ? 'badge-verified' : ($user->role === 'seller' ? 'badge-boosted' : 'badge-grade-b') }}" style="text-transform:capitalize;">{{ $user->role }}</span></td>
                <td>{{ $user->city ?? '-' }}</td>
                <td>{{ $user->products_count }}</td>
                <td>{{ $user->orders_count }}</td>
                <td>@if($user->is_verified_seller)<span class="badge badge-verified"><i class="fas fa-check"></i> Verified</span>@endif @if($user->isSellerPro())<span class="badge badge-boosted">PRO</span>@endif</td>
            </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $users->links('components.pagination') }}</div>
</div></div>
@endsection
