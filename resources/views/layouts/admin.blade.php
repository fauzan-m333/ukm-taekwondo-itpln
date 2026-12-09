<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Admin - UKM Taekwondo ITPLN')
    </title>


    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">


    <link rel="stylesheet" href="{{ asset('css/main.css') }}?v={{ filemtime(public_path('css/main.css')) }}">

    <link rel="stylesheet"
        href="{{ asset('css/pages/admin.css') }}?v={{ filemtime(public_path('css/pages/admin.css')) }}">

    @stack('styles')

</head>


<body class="admin-shell-body">


    <div class="admin-shell">


        {{-- ========================================
         SIDEBAR
    ========================================= --}}
        <aside class="admin-sidebar" id="adminSidebar">

            <div class="admin-sidebar-brand">

                <a href="{{ route('admin.dashboard') }}" class="admin-brand-link">

                    <img src="{{ asset('images/logo-taekwondo.jpeg') }}" alt="Logo UKM Taekwondo ITPLN"
                        class="admin-brand-logo">

                    <div class="admin-brand-text">

                        <strong>
                            TAEKWONDO
                        </strong>

                        <span>
                            ITPLN ADMIN
                        </span>

                    </div>

                </a>

            </div>


            <nav class="admin-sidebar-nav">


                <div class="admin-nav-section">

                    <span class="admin-nav-heading">
                        UTAMA
                    </span>


                    <a href="{{ route('admin.dashboard') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="admin-nav-mark"></span>

                        Dashboard
                    </a>

                </div>


                <div class="admin-nav-section">

                    <span class="admin-nav-heading">
                        DATA UKM
                    </span>

                    <a
                        href="{{ route('admin.members.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}"
                    >
                        <span class="admin-nav-mark"></span>

                        Anggota
                    </a>


                    <a href="{{ route('admin.athletes.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.athletes.*') ? 'active' : '' }}">
                        <span class="admin-nav-mark"></span>

                        Atlet
                    </a>


                    <a href="{{ route('admin.achievements.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.achievements.*') ? 'active' : '' }}">
                        <span class="admin-nav-mark"></span>

                        Prestasi
                    </a>


                    <a href="{{ route('admin.events.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                        <span class="admin-nav-mark"></span>

                        Kegiatan
                    </a>


                    <a href="{{ route('admin.schedules.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}">
                        <span class="admin-nav-mark"></span>

                        Jadwal Latihan
                    </a>


                    <a href="{{ route('admin.announcements.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                        <span class="admin-nav-mark"></span>

                        Berita
                    </a>

                </div>


                <div class="admin-nav-section">

                    <span class="admin-nav-heading">
                        ORGANISASI
                    </span>


                    <a href="{{ route('admin.organization-periods.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.organization-periods.*') ? 'active' : '' }}">
                        <span class="admin-nav-mark"></span>

                        Periode Kepengurusan
                    </a>


                    <a href="{{ route('admin.organization-members.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.organization-members.*') ? 'active' : '' }}">
                        <span class="admin-nav-mark"></span>

                        Pengurus
                    </a>

                </div>


                <div class="admin-nav-section">

                    <span class="admin-nav-heading">
                        PUBLIKASI
                    </span>


                    <a href="{{ route('admin.gallery-albums.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.gallery-albums.*') || request()->routeIs('admin.gallery-media.*') ? 'active' : '' }}">
                        <span class="admin-nav-mark"></span>

                        Galeri
                    </a>

                </div>


                <div class="admin-nav-section">

                    <span class="admin-nav-heading">
                        INTERAKSI
                    </span>


                    <a href="{{ route('admin.membership-registrations.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.membership-registrations.*') ? 'active' : '' }}">
                        <span class="admin-nav-mark"></span>

                        Pendaftaran
                    </a>


                    <a href="{{ route('admin.contact-messages.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
                        <span class="admin-nav-mark"></span>

                        Pesan Masuk
                    </a>

                </div>


            </nav>


            <div class="admin-sidebar-footer">

                <a href="{{ route('home') }}" class="admin-public-link" target="_blank" rel="noopener">
                    Lihat Website
                    <span>↗</span>
                </a>

            </div>

        </aside>



        {{-- MOBILE OVERLAY --}}
        <div class="admin-sidebar-overlay" id="adminSidebarOverlay"></div>



        {{-- ========================================
         MAIN
    ========================================= --}}
        <div class="admin-main">


            {{-- TOPBAR --}}
            <header class="admin-topbar">

                <div class="admin-topbar-left">

                    <button type="button" class="admin-sidebar-toggle" id="adminSidebarToggle"
                        aria-label="Buka menu admin" aria-expanded="false">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>


                    <div>

                        <span class="admin-topbar-label">
                            PANEL ADMINISTRASI
                        </span>

                        <strong class="admin-topbar-title">
                            UKM Taekwondo ITPLN
                        </strong>

                    </div>

                </div>


                <div class="admin-topbar-right">

                    <div class="admin-user">

                        <div class="admin-user-avatar">

                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}

                        </div>


                        <div class="admin-user-info">

                            <strong>
                                {{ auth()->user()->name }}
                            </strong>

                            <span>
                                Administrator
                            </span>

                        </div>

                    </div>


                    <form action="{{ route('logout') }}" method="POST" class="admin-topbar-logout">

                        @csrf

                        <button type="submit" class="admin-logout-button">
                            Logout
                        </button>

                    </form>

                </div>

            </header>



            {{-- ========================================
             CONTENT
        ========================================= --}}
            <main class="admin-main-content">

                @yield('content')

            </main>


        </div>

    </div>



    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                const toggle =
                    document.getElementById(
                        'adminSidebarToggle'
                    );

                const sidebar =
                    document.getElementById(
                        'adminSidebar'
                    );

                const overlay =
                    document.getElementById(
                        'adminSidebarOverlay'
                    );


                if (!toggle || !sidebar || !overlay) {
                    return;
                }


                function openSidebar() {

                    sidebar.classList.add('is-open');

                    overlay.classList.add('is-open');

                    toggle.setAttribute(
                        'aria-expanded',
                        'true'
                    );

                    document.body.classList.add(
                        'admin-sidebar-open'
                    );

                }


                function closeSidebar() {

                    sidebar.classList.remove('is-open');

                    overlay.classList.remove('is-open');

                    toggle.setAttribute(
                        'aria-expanded',
                        'false'
                    );

                    document.body.classList.remove(
                        'admin-sidebar-open'
                    );

                }


                toggle.addEventListener(
                    'click',
                    function() {

                        if (
                            sidebar.classList.contains(
                                'is-open'
                            )
                        ) {

                            closeSidebar();

                        } else {

                            openSidebar();

                        }

                    }
                );


                overlay.addEventListener(
                    'click',
                    closeSidebar
                );


                window.addEventListener(
                    'resize',
                    function() {

                        if (window.innerWidth > 960) {
                            closeSidebar();
                        }

                    }
                );

            }
        );
    </script>


    @stack('scripts')

</body>

</html>
