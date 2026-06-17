@extends('layouts.app')
@section('title', 'Checkout — exbarang.id')
@section('content')
<div class="checkout-page">
    <div class="container">
        <h1 class="section-title" style="margin-bottom:2rem;"><i class="fas fa-shopping-cart"></i> Checkout</h1>
        <div class="checkout-grid">
            <div>
                <form action="{{ route('checkout.store', $product->id) }}" method="POST">
                    @csrf
                    <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;margin-bottom:1.5rem;">
                        <h3 style="margin-bottom:1rem;"><i class="fas fa-map-marker-alt" style="color:var(--accent-emerald)"></i> Alamat Pengiriman</h3>
                        <div class="form-group">
                            <textarea name="shipping_address" class="form-textarea" placeholder="Masukkan alamat lengkap pengiriman..." required rows="3">{{ auth()->user()->address ?? auth()->user()->city }}</textarea>
                            @error('shipping_address')<div class="form-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;margin-bottom:1.5rem;">
                        <h3 style="margin-bottom:1rem;"><i class="fas fa-credit-card" style="color:var(--accent-emerald)"></i> Metode Pembayaran</h3>
                        <div class="form-group">
                            <select name="payment_method" class="form-select" required>
                                <option value="">Pilih metode pembayaran</option>
                                <option value="GoPay">GoPay</option>
                                <option value="OVO">OVO</option>
                                <option value="DANA">DANA</option>
                                <option value="QRIS">QRIS</option>
                                <option value="Transfer BCA">Transfer BCA</option>
                                <option value="Transfer Mandiri">Transfer Mandiri</option>
                            </select>
                        </div>
                    </div>
                    <div style="background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:1.5rem;margin-bottom:1.5rem;">
                        <h3 style="margin-bottom:1rem;"><i class="fas fa-truck" style="color:var(--accent-emerald)"></i> Jasa Pengiriman</h3>
                        <div class="form-group">
                            <select name="shipping_courier" class="form-select" required>
                                <option value="">Pilih kurir</option>
                                <option value="J&T Express">J&T Express (Rp 15.000 - 25.000)</option>
                                <option value="SiCepat">SiCepat (Rp 18.000 - 28.000)</option>
                                <option value="JNE Regular">JNE Regular (Rp 20.000 - 35.000)</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Catatan (opsional)</label>
                        <textarea name="notes" class="form-textarea" placeholder="Catatan untuk penjual..." rows="2"></textarea>
                    </div>
                    <div class="escrow-box" style="margin-bottom:1.5rem;">
                        <h4><i class="fas fa-shield-alt"></i> Pembayaran Aman dengan Escrow</h4>
                        <p>Dana Anda akan ditahan di rekening bersama (escrow) hingga barang diterima sesuai deskripsi. Anda dilindungi garansi retur 3 hari.</p>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block btn-lg" id="checkoutSubmit">
                        <i class="fas fa-lock"></i> Bayar & Pesan Sekarang
                    </button>
                </form>
            </div>
            <div class="checkout-summary">
                <h3 style="margin-bottom:1rem;">Ringkasan Pesanan</h3>
                <div class="checkout-product">
                    @if($product->images->first())
                    <img src="{{ asset($product->images->first()->image_path) }}" alt="{{ $product->title }}">
                    @endif
                    <div>
                        <div style="font-weight:600;margin-bottom:0.3rem;">{{ $product->title }}</div>
                        <div style="font-size:0.8rem;color:var(--text-muted);">Grade {{ $product->grade }} — {{ $product->gradeLabel() }}</div>
                        <div style="font-size:0.8rem;color:var(--text-muted);">Penjual: {{ $product->user->name }}</div>
                    </div>
                </div>
                <div class="checkout-price-row">
                    <span>Harga Produk</span>
                    <span>Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>
                <div class="checkout-price-row">
                    <span>Ongkos Kirim</span>
                    <span style="color:var(--text-muted);">~Rp 20.000</span>
                </div>
                <div class="checkout-price-row">
                    <span>Komisi Platform (7%)</span>
                    <span style="color:var(--text-muted);">Rp {{ number_format($product->price * 0.07, 0, ',', '.') }}</span>
                </div>
                <div class="checkout-price-row total">
                    <span>Total</span>
                    <span>Rp {{ number_format($product->price + 20000, 0, ',', '.') }}</span>
                </div>
                <div style="margin-top:1rem;font-size:0.75rem;color:var(--text-muted);">
                    <i class="fas fa-info-circle"></i> Komisi sudah termasuk dalam harga. Anda membayar harga produk + ongkir.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
