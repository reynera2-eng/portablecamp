<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Portable Camp - Solusi Container Modification & Knock Down terpercaya untuk kebutuhan bisnis Anda.">

        <title>Portable Camp - Container Modification & Knock Down</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles

        <style>
            * { font-family: 'Inter', sans-serif; }

            /* Navbar */
            .navbar {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border-bottom: 1px solid rgba(30, 27, 75, 0.08);
                position: sticky;
                top: 0;
                z-index: 50;
                box-shadow: 0 1px 20px rgba(30, 27, 75, 0.06);
            }

            .nav-link {
                position: relative;
                color: #4b5563;
                font-weight: 500;
                font-size: 0.9rem;
                padding: 0.5rem 0;
                transition: color 0.2s ease;
                text-decoration: none;
            }

            .nav-link::after {
                content: '';
                position: absolute;
                bottom: -2px;
                left: 0;
                width: 0;
                height: 2px;
                background: linear-gradient(90deg, #1e1b4b, #312e81);
                border-radius: 2px;
                transition: width 0.3s ease;
            }

            .nav-link:hover { color: #1e1b4b; }
            .nav-link:hover::after { width: 100%; }
            .nav-link.active { color: #1e1b4b; font-weight: 600; }
            .nav-link.active::after { width: 100%; }

            .btn-primary {
                background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
                color: white;
                border: none;
                padding: 0.5rem 1.25rem;
                border-radius: 8px;
                font-weight: 600;
                font-size: 0.875rem;
                cursor: pointer;
                transition: all 0.2s ease;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 0.375rem;
                box-shadow: 0 2px 8px rgba(30, 27, 75, 0.25);
            }

            .btn-primary:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 16px rgba(30, 27, 75, 0.35);
                color: white;
            }

            .btn-outline {
                background: transparent;
                color: #1e1b4b;
                border: 1.5px solid #1e1b4b;
                padding: 0.5rem 1.25rem;
                border-radius: 8px;
                font-weight: 600;
                font-size: 0.875rem;
                cursor: pointer;
                transition: all 0.2s ease;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
            }

            .btn-outline:hover {
                background: #1e1b4b;
                color: white;
            }

            .cart-badge {
                position: absolute;
                top: -6px;
                right: -8px;
                background: linear-gradient(135deg, #dc2626, #b91c1c);
                color: white;
                font-size: 0.65rem;
                font-weight: 700;
                width: 18px;
                height: 18px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                border: 2px solid white;
                box-shadow: 0 2px 4px rgba(220, 38, 38, 0.4);
            }

            /* Mobile Menu */
            .mobile-menu {
                display: none;
                position: fixed;
                inset: 0;
                top: 65px;
                background: rgba(255,255,255,0.98);
                backdrop-filter: blur(20px);
                z-index: 40;
                padding: 2rem 1.5rem;
                flex-direction: column;
                gap: 1rem;
                border-top: 1px solid rgba(30, 27, 75, 0.08);
                animation: slideDown 0.2s ease;
            }

            .mobile-menu.open { display: flex; }

            @keyframes slideDown {
                from { opacity: 0; transform: translateY(-10px); }
                to { opacity: 1; transform: translateY(0); }
            }

            /* Hero Section */
            .hero-section {
                background: linear-gradient(135deg, #0f0d2e 0%, #1e1b4b 40%, #312e81 80%, #3730a3 100%);
                position: relative;
                overflow: hidden;
            }

            .hero-section::before {
                content: '';
                position: absolute;
                top: -50%;
                right: -20%;
                width: 600px;
                height: 600px;
                background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, transparent 70%);
                border-radius: 50%;
            }

            .hero-section::after {
                content: '';
                position: absolute;
                bottom: -30%;
                left: -10%;
                width: 400px;
                height: 400px;
                background: radial-gradient(circle, rgba(167, 139, 250, 0.1) 0%, transparent 70%);
                border-radius: 50%;
            }

            /* Footer */
            .footer {
                background: linear-gradient(135deg, #0f0d2e 0%, #1e1b4b 100%);
                color: rgba(255, 255, 255, 0.75);
            }

            /* Flash message */
            .flash-success {
                background: linear-gradient(135deg, #d1fae5, #a7f3d0);
                border: 1px solid #6ee7b7;
                color: #065f46;
                border-radius: 12px;
                padding: 1rem 1.25rem;
                font-size: 0.875rem;
                font-weight: 500;
            }

            .flash-error {
                background: linear-gradient(135deg, #fee2e2, #fecaca);
                border: 1px solid #fca5a5;
                color: #991b1b;
                border-radius: 12px;
                padding: 1rem 1.25rem;
                font-size: 0.875rem;
                font-weight: 500;
            }
        </style>
    </head>
    <body style="background: #f8f9fc; min-height: 100vh;" class="antialiased">

        <!-- ===== NAVBAR ===== -->
        <nav class="navbar">
            <div style="max-width: 1280px; margin: 0 auto; padding: 0 1.5rem;">
                <div style="display: flex; align-items: center; justify-content: space-between; height: 65px;">

                    <!-- Logo -->
                    <a href="/" style="display: flex; align-items: center; text-decoration: none; flex-shrink: 0; gap: 0.5rem;">
                        @if(file_exists(public_path('img/logo.png')))
                            <img src="/img/logo.png" alt="Portable Camp" style="height: 46px; width: auto; object-fit: contain;">
                        @else
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #1e1b4b, #4f46e5); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <svg style="width:22px;height:22px;color:white;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 10V11"/></svg>
                            </div>
                            <span style="font-weight: 800; font-size: 1.1rem; color: #1e1b4b; letter-spacing: -0.02em;">Portable Camp</span>
                        @endif
                    </a>

                    <!-- Desktop Nav Links -->
                    <div style="display: flex; align-items: center; gap: 2rem;" class="desktop-nav">
                        <a href="/" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Katalog Produk</a>
                        <a href="#tentang" class="nav-link">Tentang & Kontak</a>
                    </div>

                    <!-- Desktop Right Side -->
                    <div style="display: flex; align-items: center; gap: 1rem;" class="desktop-nav">
                        <!-- Cart Icon -->
                        <a href="{{ route('cart') }}" style="position: relative; display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 10px; background: #f1f0fe; color: #1e1b4b; transition: all 0.2s ease; text-decoration: none;" onmouseover="this.style.background='#e0deff'" onmouseout="this.style.background='#f1f0fe'">
                            <svg style="width: 20px; height: 20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            @if(session()->has('cart') && count(session('cart')) > 0)
                                <span class="cart-badge">{{ count(session('cart')) }}</span>
                            @endif
                        </a>

                        @auth
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <span style="font-size: 0.85rem; color: #6b7280; font-weight: 500;">{{ auth()->user()->name }}</span>
                                @if(auth()->user()->is_admin)
                                    <a href="{{ url('/admin') }}" class="btn-outline" style="padding: 0.4rem 1rem; font-size: 0.8rem;">Admin Panel</a>
                                @else
                                    <a href="{{ url('/dashboard') }}" class="btn-outline" style="padding: 0.4rem 1rem; font-size: 0.8rem;">Pesanan Saya</a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                    @csrf
                                    <button type="submit" style="background: none; border: none; color: #6b7280; font-size: 0.8rem; cursor: pointer; font-weight: 500; padding: 0.4rem 0.75rem; border-radius: 6px; transition: all 0.2s;" onmouseover="this.style.color='#dc2626'" onmouseout="this.style.color='#6b7280'">Logout</button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="btn-outline" style="padding: 0.45rem 1rem;">Masuk</a>
                            <a href="{{ route('register') }}" class="btn-primary">Daftar Sekarang</a>
                        @endauth
                    </div>

                    <!-- Mobile Hamburger -->
                    <button id="mobile-menu-btn" style="display: none; background: none; border: none; cursor: pointer; padding: 0.5rem; border-radius: 8px; color: #1e1b4b;" class="mobile-only">
                        <svg style="width: 24px; height: 24px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="mobile-menu">
                <a href="/" class="nav-link" style="font-size: 1.1rem; padding: 0.75rem 0; border-bottom: 1px solid #f1f5f9;">Katalog Produk</a>
                <a href="#tentang" class="nav-link" style="font-size: 1.1rem; padding: 0.75rem 0; border-bottom: 1px solid #f1f5f9;">Tentang & Kontak</a>
                <a href="{{ route('cart') }}" class="nav-link" style="font-size: 1.1rem; padding: 0.75rem 0; border-bottom: 1px solid #f1f5f9;">
                    🛒 Keranjang @if(session()->has('cart') && count(session('cart')) > 0)({{ count(session('cart'))}})@endif
                </a>
                <div style="display: flex; flex-direction: column; gap: 0.75rem; margin-top: 1rem;">
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ url('/admin') }}" class="btn-outline" style="justify-content: center;">Admin Panel</a>
                        @else
                            <a href="{{ url('/dashboard') }}" class="btn-outline" style="justify-content: center;">Pesanan Saya</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" style="width:100%; background: #fee2e2; color: #991b1b; border: none; padding: 0.65rem; border-radius: 8px; font-weight: 600; cursor: pointer;">Logout</button></form>
                    @else
                        <a href="{{ route('login') }}" class="btn-outline" style="justify-content: center;">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-primary" style="justify-content: center;">Daftar Sekarang</a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- ===== MAIN CONTENT ===== -->
        <main>
            {{ $slot }}
        </main>

        <!-- ===== FOOTER ===== -->
        <footer class="footer" id="kontak" style="padding: 3rem 1.5rem 1.5rem;">
            <div style="max-width: 1280px; margin: 0 auto;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2.5rem; margin-bottom: 2.5rem;">

                    <!-- Brand Column -->
                    <div>
                        @if(file_exists(public_path('img/logo.png')))
                            <img src="/img/logo.png" alt="Portable Camp" style="height: 50px; width: auto; object-fit: contain; filter: brightness(0) invert(1); opacity: 0.9; margin-bottom: 1rem;">
                        @else
                            <p style="font-size: 1.25rem; font-weight: 800; color: white; margin-bottom: 1rem;">Portable Camp</p>
                        @endif
                        <p style="font-size: 0.875rem; line-height: 1.7; color: rgba(255,255,255,0.6);">Solusi terpercaya untuk Container Modification & Knock Down yang inovatif dan berkualitas tinggi.</p>
                    </div>

                    <!-- Contact Column -->
                    <div id="kontak-info">
                        <h4 style="color: white; font-weight: 700; font-size: 1rem; margin-bottom: 1rem; letter-spacing: 0.025em;">Hubungi Kami</h4>
                        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                            <div style="display: flex; align-items: flex-start; gap: 0.5rem; font-size: 0.875rem;">
                                <svg style="width:16px; height:16px; flex-shrink:0; margin-top:2px; color: #818cf8;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>JL. Vinca II block G1.No 20, BSD CITY, Tangerang Selatan</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem;">
                                <svg style="width:16px; height:16px; flex-shrink:0; color: #818cf8;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span>Robert Manalu</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem;">
                                <svg style="width:16px; height:16px; flex-shrink:0; color: #818cf8;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <a href="tel:+6289653000693" style="color: rgba(255,255,255,0.75); text-decoration: none;">+62 89653000693</a>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.875rem;">
                                <svg style="width:16px; height:16px; flex-shrink:0; color: #818cf8;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m0 0l4-4m-4 4l4 4"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <a href="mailto:info@portablecamp.test" style="color: rgba(255,255,255,0.75); text-decoration: none;">info@portablecamp.test</a>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Column -->
                    <div>
                        <h4 style="color: white; font-weight: 700; font-size: 1rem; margin-bottom: 1rem;">Pembayaran</h4>
                        <div style="display: flex; flex-direction: column; gap: 0.6rem; font-size: 0.875rem;">
                            <div style="background: rgba(255,255,255,0.08); border-radius: 8px; padding: 0.75rem 1rem;">
                                <div style="color: #a5b4fc; font-weight: 600; font-size: 0.75rem; margin-bottom: 0.25rem;">REKENING BCA</div>
                                <div>8990163163</div>
                                <div style="color: rgba(255,255,255,0.55); font-size: 0.8rem;">a/n Robert Manalu</div>
                            </div>
                            <div style="background: rgba(255,255,255,0.08); border-radius: 8px; padding: 0.75rem 1rem;">
                                <div style="color: #a5b4fc; font-weight: 600; font-size: 0.75rem; margin-bottom: 0.25rem;">QRIS</div>
                                <div style="font-size: 0.8rem;">NMID ID1026523650889</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                    <p style="font-size: 0.8rem; color: rgba(255,255,255,0.4);">© {{ date('Y') }} Portable Camp. Hak Cipta Dilindungi.</p>
                    <p style="font-size: 0.8rem; color: rgba(255,255,255,0.4);">Container Modification & Knock Down</p>
                </div>
            </div>
        </footer>

        @livewireScripts

        <script>
            // Mobile menu toggle
            const mobileBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            if (mobileBtn) {
                mobileBtn.addEventListener('click', () => {
                    mobileMenu.classList.toggle('open');
                });
            }

            // Responsive: hide/show desktop nav and show mobile hamburger
            function handleResize() {
                const desktopNavs = document.querySelectorAll('.desktop-nav');
                const mobileOnly = document.querySelectorAll('.mobile-only');
                if (window.innerWidth < 768) {
                    desktopNavs.forEach(el => el.style.display = 'none');
                    mobileOnly.forEach(el => el.style.display = 'block');
                } else {
                    desktopNavs.forEach(el => el.style.display = 'flex');
                    mobileOnly.forEach(el => el.style.display = 'none');
                    mobileMenu.classList.remove('open');
                }
            }
            handleResize();
            window.addEventListener('resize', handleResize);
        </script>
    </body>
</html>
