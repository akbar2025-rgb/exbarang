<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="exbarang.id — Marketplace barang bekas terpercaya dengan sistem grading, escrow payment, dan garansi retur 3 hari.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'exbarang.id — Marketplace Barang Bekas Terpercaya')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @yield('styles')
</head>
<body>
    {{-- Navigation --}}
    <nav class="navbar" id="mainNav">
        <div class="nav-container">
            <a href="{{ route('home') }}" class="nav-brand">
                <img src="{{ asset('images/logo-exbarang.png') }}" alt="exbarang.id" class="nav-logo-img">
            </a>

            <div class="nav-search">
                <form action="{{ route('products.index') }}" method="GET" class="search-form">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" name="search" placeholder="Cari barang bekas impianmu..." value="{{ request('search') }}" class="search-input" id="searchInput">
                    <button type="submit" class="search-btn">Cari</button>
                </form>
            </div>

            <div class="nav-actions">
                @auth
                    <a href="{{ route('wishlist.index') }}" class="nav-icon-btn" title="Wishlist" id="wishlistBtn">
                        <i class="fas fa-heart"></i>
                    </a>
                    <a href="{{ route('chat.index') }}" class="nav-icon-btn" title="Chat" id="chatBtn">
                        <i class="fas fa-comment-dots"></i>
                    </a>
                    <a href="{{ route('chatbot.index') }}" class="nav-icon-btn" title="Chat Bot" id="chatbotBtn">
                        <i class="fas fa-robot"></i>
                    </a>
                    <a href="{{ route('orders.index') }}" class="nav-icon-btn" title="Pesanan" id="ordersBtn">
                        <i class="fas fa-box"></i>
                    </a>
                    <a href="{{ route('tracking.index') }}" class="nav-icon-btn" title="Lacak Pengiriman" id="trackingBtn">
                        <i class="fas fa-truck"></i>
                    </a>
                    <div class="nav-user-menu">
                        <button class="nav-user-btn" id="userMenuBtn">
                            <div class="user-avatar-sm">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <span class="user-name-text">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="user-dropdown" id="userDropdown">
                            <a href="{{ route('dashboard') }}" class="dropdown-item">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                            @if(auth()->user()->isSeller())
                            <a href="{{ route('products.create') }}" class="dropdown-item">
                                <i class="fas fa-plus-circle"></i> Jual Barang
                            </a>
                            @endif
                            <a href="{{ route('orders.index') }}" class="dropdown-item">
                                <i class="fas fa-receipt"></i> Pesanan Saya
                            </a>
                            <a href="{{ route('tracking.index') }}" class="dropdown-item">
                                <i class="fas fa-truck"></i> Lacak Pengiriman
                            </a>
                            <a href="{{ route('wishlist.index') }}" class="dropdown-item">
                                <i class="fas fa-heart"></i> Wishlist
                            </a>
                            <a href="{{ route('chatbot.index') }}" class="dropdown-item">
                                <i class="fas fa-robot"></i> Chat Bot
                            </a>
                            @if(auth()->user()->isSeller())
                            <div class="dropdown-divider"></div>
                            <a href="{{ route('reports.financial') }}" class="dropdown-item">
                                <i class="fas fa-chart-line"></i> Laporan Keuangan
                            </a>
                            <a href="{{ route('reports.sales') }}" class="dropdown-item">
                                <i class="fas fa-file-invoice-dollar"></i> Laporan Penjualan
                            </a>
                            @endif
                            @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="dropdown-item dropdown-admin">
                                <i class="fas fa-shield-alt"></i> Admin Panel
                            </a>
                            @endif
                            <div class="dropdown-divider"></div>
                            <div class="dropdown-points">
                                <i class="fas fa-coins"></i> {{ number_format(auth()->user()->loyalty_points) }} Poin
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item dropdown-logout">
                                    <i class="fas fa-sign-out-alt"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost" id="loginBtn">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary" id="registerBtn">Daftar</a>
                @endauth
            </div>

            <button class="nav-mobile-toggle" id="mobileToggle">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    {{-- Mobile Menu --}}
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-header">
            <img src="{{ asset('images/logo-exbarang.png') }}" alt="exbarang.id" style="height:36px;">
            <button class="mobile-close" id="mobileClose"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('products.index') }}" method="GET" class="mobile-search">
            <input type="text" name="search" placeholder="Cari barang..." class="search-input">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
        <div class="mobile-nav-links">
            <a href="{{ route('home') }}"><i class="fas fa-home"></i> Beranda</a>
            <a href="{{ route('products.index') }}"><i class="fas fa-store"></i> Produk</a>
            <a href="{{ route('auctions.index') }}"><i class="fas fa-gavel"></i> Lelang</a>
            <a href="{{ route('flash-sales.index') }}"><i class="fas fa-bolt"></i> Flash Sale</a>
            @auth
                <a href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="{{ route('orders.index') }}"><i class="fas fa-box"></i> Pesanan</a>
                <a href="{{ route('wishlist.index') }}"><i class="fas fa-heart"></i> Wishlist</a>
                <a href="{{ route('chat.index') }}"><i class="fas fa-comment-dots"></i> Chat</a>
            @else
                <a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Masuk</a>
                <a href="{{ route('register') }}"><i class="fas fa-user-plus"></i> Daftar</a>
            @endauth
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="flash-message flash-success" id="flashMessage">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    </div>
    @endif
    @if(session('error'))
    <div class="flash-message flash-error" id="flashMessage">
        <i class="fas fa-exclamation-circle"></i>
        <span>{{ session('error') }}</span>
        <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    </div>
    @endif

    {{-- Main Content --}}
    <main class="main-content">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <img src="{{ asset('images/logo-exbarang.png') }}" alt="exbarang.id" class="footer-logo-img">
                    <p class="footer-desc">Marketplace barang bekas terpercaya #1 di Indonesia. Jual beli aman dengan sistem escrow dan grading terstandarisasi.</p>
                    <div class="footer-socials">
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-tiktok"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-discord"></i></a>
                    </div>
                </div>
                <div class="footer-links">
                    <h4>Marketplace</h4>
                    <a href="{{ route('products.index') }}">Semua Produk</a>
                    <a href="{{ route('auctions.index') }}">Lelang</a>
                    <a href="{{ route('flash-sales.index') }}">Flash Sale</a>
                    <a href="#">Kategori</a>
                </div>
                <div class="footer-links">
                    <h4>Bantuan</h4>
                    <a href="#">Cara Beli</a>
                    <a href="#">Cara Jual</a>
                    <a href="#">Sistem Grading</a>
                    <a href="#">Kebijakan Retur</a>
                    <a href="#">FAQ</a>
                </div>
                <div class="footer-links">
                    <h4>Pembayaran</h4>
                    <div class="payment-icons">
                        <span class="payment-badge">GoPay</span>
                        <span class="payment-badge">OVO</span>
                        <span class="payment-badge">DANA</span>
                        <span class="payment-badge">QRIS</span>
                        <span class="payment-badge">BCA</span>
                    </div>
                    <h4 style="margin-top: 1rem;">Pengiriman</h4>
                    <div class="payment-icons">
                        <span class="payment-badge">J&T</span>
                        <span class="payment-badge">SiCepat</span>
                        <span class="payment-badge">JNE</span>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} exbarang.id — Semua hak dilindungi. Mendukung gaya hidup sustainable 🌿</p>
            </div>
        </div>
    </footer>

    <script>
        // User dropdown toggle
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userDropdown');
        if (userMenuBtn) {
            userMenuBtn.addEventListener('click', () => {
                userDropdown.classList.toggle('show');
            });
            document.addEventListener('click', (e) => {
                if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                    userDropdown.classList.remove('show');
                }
            });
        }

        // Mobile menu
        const mobileToggle = document.getElementById('mobileToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        const mobileClose = document.getElementById('mobileClose');
        if (mobileToggle) {
            mobileToggle.addEventListener('click', () => mobileMenu.classList.add('show'));
        }
        if (mobileClose) {
            mobileClose.addEventListener('click', () => mobileMenu.classList.remove('show'));
        }

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Flash message auto-dismiss
        const flash = document.getElementById('flashMessage');
        if (flash) {
            setTimeout(() => { flash.style.opacity = '0'; setTimeout(() => flash.remove(), 300); }, 4000);
        }

        // Animate on scroll
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));
    </script>
    @yield('scripts')
</body>
</html>
