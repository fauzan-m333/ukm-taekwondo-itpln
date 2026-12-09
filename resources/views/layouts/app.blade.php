<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        @yield('title', 'UKM Taekwondo ITPLN')
    </title>

    {{-- Google Fonts --}}
    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    {{-- Main CSS --}}
    <link
        rel="stylesheet"
        href="{{ asset('css/main.css') }}"
    >

    @stack('styles')
</head>

<body>

    {{-- ========================================
         HEADER / NAVBAR
    ========================================= --}}
    <header class="site-header">

        <div class="container header-container">

            {{-- Logo --}}
            <a
                href="{{ route('home') }}"
                class="logo-area"
            >

                <img
                    src="{{ asset('images/logo-taekwondo.jpeg') }}"
                    alt="Logo UKM Taekwondo ITPLN"
                    class="logo-img"
                >

                <div class="logo-text">

                    <span class="logo-top">
                        UKM TAEKWONDO
                    </span>

                    <span class="logo-bottom">
                        ITPLN
                    </span>

                </div>

            </a>


            {{-- Mobile Menu Button --}}
            <button
                class="mobile-toggle"
                id="mobileMenuBtn"
                type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="mainNav"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>


            {{-- Navigation --}}
            <nav
                class="main-nav"
                id="mainNav"
            >

                <ul class="nav-list">

                    <li>
                        <a
                            href="{{ route('home') }}"
                            class="{{ request()->routeIs('home') ? 'active' : '' }}"
                        >
                            Beranda
                        </a>
                    </li>


                    <li>
                        <a
                            href="{{ route('tentang') }}"
                            class="{{ request()->routeIs('tentang') ? 'active' : '' }}"
                        >
                            Tentang Kami
                        </a>
                    </li>


                    <li>
                        <a
                            href="{{ route('jadwal') }}"
                            class="{{ request()->routeIs('jadwal') ? 'active' : '' }}"
                        >
                            Program Latihan
                        </a>
                    </li>


                    <li>
                        <a
                            href="{{ route('prestasi') }}"
                            class="{{ request()->routeIs('prestasi') ? 'active' : '' }}"
                        >
                            Prestasi
                        </a>
                    </li>


                   <li>
                        <a
                            href="{{ route('galeri') }}"
                            class="{{ request()->routeIs('galeri*') ? 'active' : '' }}"
                        >
                            Galeri
                        </a>
                    </li>


                    <li>
                        <a
                            href="{{ route('kontak') }}"
                            class="{{ request()->routeIs('kontak') ? 'active' : '' }}"
                        >
                            Kontak
                        </a>
                    </li>

                    <li>
                        <a
                            href="{{ route('berita') }}"
                            class="{{ request()->routeIs('berita*') ? 'active' : '' }}"
                        >
                            Berita
                        </a>
                    </li>

                </ul>


                {{-- CTA --}}
                <div class="nav-actions">

                    <a
                        href="{{ route('membership.create') }}"
                        class="btn btn-primary nav-cta"
                    >
                        Gabung Sekarang
                    </a>

                </div>

            </nav>

        </div>

    </header>


    {{-- ========================================
         MAIN CONTENT
    ========================================= --}}
    <main class="site-main">

        @yield('content')

    </main>


    {{-- ========================================
         FOOTER
    ========================================= --}}
    <footer class="site-footer">

        <div class="container footer-grid">

            {{-- Brand --}}
            <div class="footer-brand">

                <h3>
                    UKM TAEKWONDO ITPLN
                </h3>

                <p>
                    Membangun karakter mahasiswa melalui disiplin,
                    kekuatan fisik, prestasi, dan semangat sportivitas
                    dalam seni bela diri Taekwondo.
                </p>


                <div class="social-links">

                    <a
                        href="#"
                        aria-label="Instagram UKM Taekwondo ITPLN"
                    >
                        IG
                    </a>

                    <a
                        href="#"
                        aria-label="YouTube UKM Taekwondo ITPLN"
                    >
                        YT
                    </a>

                </div>

            </div>


            {{-- Navigasi --}}
            <div class="footer-links-col">

                <h4>
                    Navigasi
                </h4>

                <ul class="footer-links">

                    <li>
                        <a href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('tentang') }}">
                            Tentang Kami
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('jadwal') }}">
                            Program Latihan
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('jadwal') }}">
                            Jadwal Latihan
                        </a>
                        
                    </li>
                        <a href="{{ route('prestasi') }}">
                            Prestasi
                        </a>

                    <li>
                        <a href="{{ route('galeri') }}">
                            Galeri
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('kontak') }}">
                            Kontak
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('membership.create') }}">
                            Pendaftaran Anggota
                        </a>
                    </li>

                </ul>

            </div>


            {{-- Contact --}}
            <div class="footer-contact-col">

                <h4>
                    Hubungi Kami
                </h4>


                <div class="contact-item">

                    <strong>
                        Lokasi Dojo:
                    </strong>

                    <span>
                        Gedung Olahraga ITPLN, Lt. 2
                    </span>

                </div>


                <div class="contact-item">

                    <strong>
                        Email:
                    </strong>

                    <span>
                        taekwondo@itpln.ac.id
                    </span>

                </div>


                <div class="contact-item">

                    <strong>
                        WhatsApp:
                    </strong>

                    <span>
                        +62 812-3456-7890
                    </span>

                </div>

            </div>

        </div>


        <div class="footer-bottom">

            <div class="container">

                <p>
                    &copy; {{ date('Y') }}
                    UKM Taekwondo ITPLN.
                    All rights reserved.
                </p>

            </div>

        </div>

    </footer>


    {{-- ========================================
         MOBILE MENU
    ========================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const menuBtn = document.getElementById('mobileMenuBtn');
            const mainNav = document.getElementById('mainNav');

            if (!menuBtn || !mainNav) {
                return;
            }

            menuBtn.addEventListener('click', function () {
                const isOpen = mainNav.classList.toggle('is-open');

                menuBtn.classList.toggle('is-active', isOpen);

                menuBtn.setAttribute(
                    'aria-expanded',
                    isOpen ? 'true' : 'false'
                );
            });
        });
    </script>

    @stack('scripts')

</body>
</html>