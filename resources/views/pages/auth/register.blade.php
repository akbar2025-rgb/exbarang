@extends('layouts.app')
@section('title', 'Daftar — exbarang.id')
@section('content')
<div class="auth-page">
    <div class="auth-card" style="max-width:500px;">
        <div class="auth-header">
            <div class="brand-text" style="font-size:1.8rem;margin-bottom:0.5rem;">ex<span class="brand-accent">barang</span></div>
            <h1>Buat Akun Baru</h1>
            <p>Mulai jual beli barang bekas dengan aman</p>
        </div>
        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="role-selector">
                <label class="role-option {{ old('role', 'buyer') === 'buyer' ? 'selected' : '' }}" onclick="this.querySelector('input').checked=true;document.querySelectorAll('.role-option').forEach(e=>e.classList.remove('selected'));this.classList.add('selected');">
                    <input type="radio" name="role" value="buyer" {{ old('role', 'buyer') === 'buyer' ? 'checked' : '' }}>
                    <i class="fas fa-shopping-bag"></i>
                    <span>Pembeli</span>
                </label>
                <label class="role-option {{ old('role') === 'seller' ? 'selected' : '' }}" onclick="this.querySelector('input').checked=true;document.querySelectorAll('.role-option').forEach(e=>e.classList.remove('selected'));this.classList.add('selected');">
                    <input type="radio" name="role" value="seller" {{ old('role') === 'seller' ? 'checked' : '' }}>
                    <i class="fas fa-store"></i>
                    <span>Penjual</span>
                </label>
            </div>
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-input" placeholder="Nama lengkap" value="{{ old('name') }}" required id="regName">
                @error('name')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" placeholder="email@contoh.com" value="{{ old('email') }}" required id="regEmail">
                @error('email')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">No. HP</label>
                <input type="text" name="phone" class="form-input" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}" id="regPhone">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="Min. 6 karakter" required id="regPassword">
                    @error('password')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password" required id="regPasswordConfirm">
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg" id="regSubmit">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </button>
        </form>
        <div style="text-align:center;margin-top:1.5rem;font-size:0.9rem;color:var(--text-muted);">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
        </div>
    </div>
</div>
@endsection
