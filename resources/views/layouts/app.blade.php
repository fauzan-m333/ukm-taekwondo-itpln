<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'UKM Taekwondo ITPLN')</title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    
    @stack('styles')
</head>
<body>

    <!-- ========================================
         HEADER / NAVBAR
    ========================================= -->
    <header class="site-header">
        <div class="container header-container">
            <!-- Logo Area -->
            <a href="{{ url('/') }}" class="logo-area">
                <!-- Ganti src dengan path logo asli Anda -->
                <img src="{{ asset('images/logo-taekwondo.png') }}" alt="Logo Taekwondo" class="logo-img">
                <div class="logo-text">
                    <span class="logo-top">UKM TAEKWONDO</span>
                    <span class="logo-bottom">ITPLN</span>
                </div>
            </a>

            <!-- Mobile Toggle Button -->
            <button class="mobile-toggle" id="mobileMenuBtn" aria-label="Toggle Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- Navigation Links -->
            <nav class="main-nav" id="mainNav">
                <ul class="nav-list">
                    <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a></li>
                    <li><a href="{{ url('/tentang') }}" class="{{ request()->is('tentang') ? 'active' : '' }}">Tentang Kami</a></li>
                    <li><a href="{{ url('/program') }}" class="{{ request()->is('program') ? 'active' : '' }}">Program Latihan</a></li>
                    <li><a href="{{ url('/prestasi') }}" class="{{ request()->is('prestasi') ? 'active' : '' }}">Prestasi</a></li>
                    <li><a href="{{ url('/galeri') }}" class="{{ request()->is('galeri') ? 'active' : '' }}">Galeri</a></li>
                    <li><a href="{{ url('/kontak') }}" class="{{ request()->is('kontak') ? 'active' : '' }}">Kontak</a></li>
                </ul>
                
                <!-- CTA Button inside Nav for Desktop -->
                <div class="nav-actions">
                    <a href="{{ url('/daftar') }}" class="btn btn-primary nav-cta">Gabung Sekarang</a>
                </div>
            </nav>
        </div>
    </header>

    <!-- ========================================
         MAIN CONTENT AREA
    ========================================= -->
    <main class="site-main">
        @yield('content')
    </main>

    <!-- ========================================
         FOOTER
    ========================================= -->
    <footer class="site-footer">
        <div class="container footer-grid">
            <!-- Brand Column -->
            <div class="footer-brand">
                <h3>UKM TAEKWONDO ITPLN</h3>
                <p>Membangun karakter mahasiswa melalui disiplin, kekuatan fisik, dan semangat sportivitas dalam seni bela diri Taekwondo.</p>
                <div class="social-links">
                    <!-- Tambahkan icon sosial media jika ada -->
                    <a href="#" aria-label="Instagram">IG</a>
                    <a href="#" aria-label="YouTube">YT</a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-links-col">
                <h4>Navigasi</h4>
                <ul class="footer-links">
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ url('/tentang') }}">Tentang Kami</a></li>
                    <li><a href="{{ url('/program') }}">Program Latihan</a></li>
                    <li><a href="{{ url('/jadwal') }}">Jadwal Latihan</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="footer-contact-col">
                <h4>Hubungi Kami</h4>
                <div class="contact-item">
                    <strong>Lokasi Dojo:</strong>
                    <span>Gedung Olahraga ITPLN, Lt. 2</span>
                </div>
                <div class="contact-item">
                    <strong>Email:</strong>
                    <span>taekwondo@itpln.ac.id</span>
                </div>
                <div class="contact-item">
                    <strong>WhatsApp:</strong>
                    <span>+62 812-3456-7890</span>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="container">
                <p>&copy; {{ date('Y') }} UKM Taekwondo ITPLN. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Simple Script for Mobile Menu Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuBtn = document.getElementById('mobileMenuBtn');
            const mainNav = document.getElementById('mainNav');
            
            if(menuBtn && mainNav) {
                menuBtn.addEventListener('click', function() {
                    mainNav.classList.toggle('is-open');
                    menuBtn.classList.toggle('is-active');
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>