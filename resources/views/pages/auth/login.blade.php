@extends('layouts.app')
@section('title', 'Masuk — exbarang.id')
@section('content')
<div class="auth-page">
    <div class="auth-card">
        <div class="auth-header">
            <div class="brand-text" style="font-size:1.8rem;margin-bottom:0.5rem;">ex<span class="brand-accent">barang</span></div>
            <h1>Selamat Datang Kembali!</h1>
            <p>Masuk untuk mulai jual beli barang bekas</p>
        </div>
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" placeholder="email@contoh.com" value="{{ old('email') }}" required id="loginEmail">
                @error('email')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="Masukkan password" required id="loginPassword">
            </div>
            <div class="form-group">
                <label class="form-check">
                    <input type="checkbox" name="remember"> Ingat saya
                </label>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg" id="loginSubmit">
                <i class="fas fa-sign-in-alt"></i> Masuk
            </button>
        </form>
        <div style="text-align:center;margin-top:1.5rem;font-size:0.9rem;color:var(--text-muted);">
            Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
        </div>
        <div style="margin-top:1.5rem;padding:1rem;background:var(--bg-secondary);border-radius:var(--radius-sm);font-size:0.8rem;color:var(--text-muted);">
            <strong style="color:var(--text-secondary);">Demo Login:</strong><br>
            Admin: admin@exbarang.id / password<br>
            Seller: vintage@exbarang.id / password<br>
            Buyer: andi@gmail.com / password
        </div>
    </div>
</div>
@endsection
