@extends('layouts.app')

@section('title', 'Beranda - UKM Taekwondo ITPLN')

@section('content')

{{-- ========================================
     HERO SECTION
======================================== --}}
<section class="hero">

    <div class="hero-content">

        <span class="hero-subtitle">
            UNIT KEGIATAN MAHASISWA
        </span>

        <h1>
            BANGUN DISIPLIN, KEKUATAN & PRESTASI MELALUI TAEKWONDO
        </h1>

        <p>
            Wadah pengembangan diri, kesehatan fisik, dan karakter
            bagi mahasiswa Institut Teknologi PLN.
        </p>

        <div class="hero-buttons">

            <a
                href="{{ url('/kegiatan') }}"
                class="btn btn-primary"
            >
                Ikuti Latihan Kami
            </a>

            <a
                href="{{ route('tentang') }}"
                class="btn btn-secondary"
            >
                Tentang Kami
            </a>

        </div>

    </div>

</section>


{{-- ========================================
     FEATURES / VALUES SECTION
======================================== --}}
<section class="features-section">

    <div class="container features-grid">

        <!-- Feature 1 -->
        <div class="feature-card">

            <div class="feature-icon">
                🛡️
            </div>

            <h3>
                Disiplin & Karakter
            </h3>

            <p>
                Membentuk mental tangguh, rasa hormat, dan kedisiplinan
                tinggi melalui filosofi Taekwondo.
            </p>

        </div>


        <!-- Feature 2 -->
        <div class="feature-card">

            <div class="feature-icon">
                💪
            </div>

            <h3>
                Kesehatan Fisik
            </h3>

            <p>
                Latihan intensif untuk meningkatkan kekuatan otot,
                fleksibilitas, dan daya tahan tubuh.
            </p>

        </div>


        <!-- Feature 3 -->
        <div class="feature-card">

            <div class="feature-icon">
                🏆
            </div>

            <h3>
                Prestasi Global
            </h3>

            <p>
                Mengasah kemampuan teknis untuk bersaing di tingkat
                regional maupun nasional.
            </p>

        </div>

    </div>

</section>


{{-- ========================================
     PROGRAM LATIHAN
======================================== --}}
<section class="programs-section">

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                PROGRAM KAMI
            </span>

            <h2>
                Program Latihan Kami
            </h2>

            <p>
                Berbagai kelas latihan yang disesuaikan dengan
                tingkat kemampuan anggota.
            </p>

        </div>


        <div class="programs-grid">

            {{--
                PLACEHOLDER DATA
                Pada Phase 6 nanti data ini akan diganti
                dengan data nyata dari database/controller.
            --}}

            @php
                $dummyActivities = [
                    [
                        'name' => 'Latihan Reguler',
                        'cat' => 'DASAR',
                        'desc' => 'Latihan rutin Poomsae dan Kyorugi untuk pemula hingga menengah.',
                    ],
                    [
                        'name' => 'Teknik Lanjutan',
                        'cat' => 'LANJUTAN',
                        'desc' => 'Pendalaman teknik tendangan kompleks dan strategi pertandingan.',
                    ],
                    [
                        'name' => 'Kompetisi & Prestasi',
                        'cat' => 'ELITE',
                        'desc' => 'Persiapan khusus atlet untuk menghadapi kejuaraan antar kampus.',
                    ],
                ];
            @endphp


            @foreach ($dummyActivities as $act)

                <div class="card program-card">

                    <div class="card-img">

                        <img
                            src="https://placehold.co/600x400/1a1a1a/d32f2f?text={{ urlencode($act['name']) }}"
                            alt="{{ $act['name'] }}"
                        >

                    </div>

                    <div class="card-body">

                        <span class="card-category">
                            {{ $act['cat'] }}
                        </span>

                        <h3 class="card-title">
                            {{ $act['name'] }}
                        </h3>

                        <p class="card-desc">
                            {{ $act['desc'] }}
                        </p>

                        <a
                            href="#"
                            class="text-link"
                        >
                            Lihat Detail →
                        </a>

                    </div>

                </div>

            @endforeach

        </div>


        <div
            class="text-center"
            style="margin-top: 50px;"
        >

            <a
                href="{{ url('/kegiatan') }}"
                class="btn btn-dark"
            >
                Lihat Semua Program
            </a>

        </div>

    </div>

</section>


{{-- ========================================
     JADWAL LATIHAN
======================================== --}}
<section class="schedule-section">

    <div class="container schedule-container">

        <div class="schedule-content">

            <span class="section-subtitle">
                JADWAL LATIHAN
            </span>

            <h2>
                Mari Berlatih Bersama Kami
            </h2>

            <p>
                Ikuti jadwal latihan rutin UKM Taekwondo ITPLN
                dan kembangkan kemampuanmu bersama pelatih
                bersertifikat.
            </p>

            <a
                href="{{ route('jadwal') }}"
                class="text-link"
                style="margin-top: 20px; display: inline-block;"
            >
                Lihat Jadwal Lengkap →
            </a>

        </div>


        <div class="schedule-list-wrapper">

            {{--
                PLACEHOLDER DATA JADWAL
                Akan diganti dengan data database pada Phase 6.
            --}}

            @php
                $dummySchedules = [
                    [
                        'day' => 'SELASA',
                        'time' => '16.00 — 18.00 WIB',
                        'title' => 'Latihan Rutin',
                    ],
                    [
                        'day' => 'KAMIS',
                        'time' => '16.00 — 18.00 WIB',
                        'title' => 'Latihan Rutin',
                    ],
                    [
                        'day' => 'SABTU',
                        'time' => '08.00 — 10.00 WIB',
                        'title' => 'Latihan Fisik & Sparring',
                    ],
                ];
            @endphp


            @foreach ($dummySchedules as $sch)

                <div class="schedule-card">

                    <div class="schedule-day-col">

                        <span>
                            {{ $sch['day'] }}
                        </span>

                    </div>

                    <div class="schedule-info-col">

                        <h3 class="schedule-title">
                            {{ $sch['title'] }}
                        </h3>

                        <span class="schedule-time">
                            {{ $sch['time'] }}
                        </span>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>


{{-- ========================================
     CTA / GABUNG SECTION
======================================== --}}
<section class="cta-section">

    <div class="container cta-content">

        <h2>
            Siap Bergabung Dengan Keluarga Besar Taekwondo ITPLN?
        </h2>

        <p>
            Jadilah bagian dari kami dan temukan potensi terbaik dirimu.
        </p>

        <a
            href="{{ route('login') }}"
            class="btn btn-primary btn-lg"
        >
            Daftar Sekarang
        </a>

    </div>

</section>

@endsection