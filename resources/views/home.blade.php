@extends('layouts.app')

@section('title', 'Beranda - UKM Taekwondo ITPLN')

@section('content')

{{-- =====================================================
     HERO
===================================================== --}}
<section class="hero">

    <div class="hero-content">

        <span class="hero-subtitle">
            UNIT KEGIATAN MAHASISWA
        </span>

        <h1>
            BANGUN DISIPLIN, KEKUATAN & PRESTASI MELALUI TAEKWONDO
        </h1>

        <p>
            Wadah pengembangan diri, kesehatan fisik, karakter,
            dan prestasi bagi mahasiswa Institut Teknologi PLN.
        </p>

        <div class="hero-buttons">

            <a
                href="{{ route('membership.create') }}"
                class="btn btn-primary"
            >
                Gabung Sekarang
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


{{-- =====================================================
     NILAI UTAMA
===================================================== --}}
<section class="features-section">

    <div class="container features-grid">

        <div class="feature-card">

            <div class="feature-icon">
                🛡️
            </div>

            <h3>
                Disiplin & Karakter
            </h3>

            <p>
                Membentuk mental tangguh, rasa hormat,
                tanggung jawab, dan kedisiplinan melalui
                latihan Taekwondo.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                💪
            </div>

            <h3>
                Kesehatan Fisik
            </h3>

            <p>
                Mengembangkan kekuatan, fleksibilitas,
                koordinasi, dan daya tahan tubuh.
            </p>

        </div>


        <div class="feature-card">

            <div class="feature-icon">
                🏆
            </div>

            <h3>
                Prestasi
            </h3>

            <p>
                Membina anggota dan atlet untuk berkembang
                serta berprestasi dalam berbagai kejuaraan.
            </p>

        </div>

    </div>

</section>


{{-- =====================================================
     JADWAL LATIHAN
===================================================== --}}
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
                Jadwal latihan aktif UKM Taekwondo ITPLN.
            </p>

            <a
                href="{{ route('jadwal') }}"
                class="text-link"
            >
                Lihat Jadwal Lengkap →
            </a>

        </div>


        <div class="schedule-list-wrapper">

            @forelse ($schedules as $schedule)

                <div class="schedule-card">

                    <div class="schedule-day-col">

                        <span>
                            @switch($schedule->day_of_week)

                                @case(1)
                                    SENIN
                                    @break

                                @case(2)
                                    SELASA
                                    @break

                                @case(3)
                                    RABU
                                    @break

                                @case(4)
                                    KAMIS
                                    @break

                                @case(5)
                                    JUMAT
                                    @break

                                @case(6)
                                    SABTU
                                    @break

                                @case(7)
                                    MINGGU
                                    @break

                            @endswitch
                        </span>

                    </div>


                    <div class="schedule-info-col">

                        <h3 class="schedule-title">
                            Latihan Taekwondo
                        </h3>

                        <span class="schedule-time">

                            {{ substr($schedule->time_start, 0, 5) }}

                            —

                            {{ substr($schedule->time_end, 0, 5) }}

                            WIB

                        </span>


                        @if ($schedule->location)

                            <p>
                                {{ $schedule->location }}
                            </p>

                        @endif

                    </div>

                </div>

            @empty

                <p>
                    Jadwal latihan belum tersedia.
                </p>

            @endforelse

        </div>

    </div>

</section>


{{-- =====================================================
     KEGIATAN TERBARU
===================================================== --}}
{{-- =====================================================
     KEGIATAN TERBARU
===================================================== --}}
<section class="programs-section">
    <div class="container">

        <div class="programs-header text-center">
            <span class="section-subtitle">
                KEGIATAN
            </span>

            <h2>
                Kegiatan Terbaru
            </h2>

            <p>
                Ikuti berbagai aktivitas dan kegiatan
                UKM Taekwondo ITPLN.
            </p>
        </div>

        <div class="programs-grid">

            @forelse ($events as $event)

                <article class="card program-card">

                    @if ($event->banner_image)
                        <a
                            href="{{ route('kegiatan.show', $event->slug) }}"
                            class="card-img"
                        >
                            <img
                                src="{{ asset('storage/' . $event->banner_image) }}"
                                alt="{{ $event->title }}"
                            >
                        </a>
                    @endif

                    <div class="card-body">

                        <span class="card-category">
                            @switch($event->status)
                                @case('upcoming')
                                    AKAN DATANG
                                    @break

                                @case('ongoing')
                                    SEDANG BERLANGSUNG
                                    @break

                                @case('completed')
                                    SELESAI
                                    @break

                                @case('cancelled')
                                    DIBATALKAN
                                    @break

                                @default
                                    {{ strtoupper($event->status) }}
                            @endswitch
                        </span>

                        <h3 class="card-title">
                            <a href="{{ route('kegiatan.show', $event->slug) }}">
                                {{ $event->title }}
                            </a>
                        </h3>

                        @if ($event->description)
                            <p class="card-desc">
                                {{ \Illuminate\Support\Str::limit(
                                    $event->description,
                                    130
                                ) }}
                            </p>
                        @endif

                        <p>
                            {{ $event->date_start->format('d M Y H:i') }}
                            WIB
                        </p>

                        @if ($event->location)
                            <p>
                                {{ $event->location }}
                            </p>
                        @endif

                        <a
                            href="{{ route('kegiatan.show', $event->slug) }}"
                            class="text-link"
                        >
                            Lihat Detail →
                        </a>

                    </div>

                </article>

            @empty

                <p>
                    Belum ada kegiatan yang tersedia.
                </p>

            @endforelse

        </div>

        <div
            class="text-center"
            style="margin-top: 50px;"
        >
            <a
                href="{{ route('kegiatan') }}"
                class="btn btn-dark"
            >
                Lihat Semua Kegiatan
            </a>
        </div>

    </div>
</section>


{{-- =====================================================
     PRESTASI
===================================================== --}}
<section
    id="prestasi"
    class="programs-section"
>

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                PRESTASI
            </span>

            <h2>
                Prestasi UKM Taekwondo
            </h2>

            <p>
                Pencapaian atlet dan tim
                UKM Taekwondo ITPLN.
            </p>

        </div>


        <div class="programs-grid">

            @forelse ($achievements as $achievement)

                <article class="card program-card">

                    @if ($achievement->image)

                        <div class="card-img">

                            <img
                                src="{{ asset('storage/' . $achievement->image) }}"
                                alt="{{ $achievement->title }}"
                            >

                        </div>

                    @endif


                    <div class="card-body">

                        <span class="card-category">

                            @if ($achievement->type === 'individual')
                                INDIVIDU
                            @elseif ($achievement->type === 'team')
                                TIM
                            @else
                                {{ strtoupper($achievement->type) }}
                            @endif

                        </span>


                        <h3 class="card-title">
                            {{ $achievement->title }}
                        </h3>


                        @if (
                            $achievement->type === 'individual' &&
                            $achievement->athlete
                        )

                            <p>
                                <strong>Atlet:</strong>

                                <a
                                    href="{{ route(
                                        'atlet.show',
                                        $achievement->athlete->slug
                                    ) }}"
                                >
                                    {{ $achievement->athlete->name }}
                                </a>
                            </p>

                        @endif


                        @if ($achievement->level)

                            <p>
                                <strong>Tingkat:</strong>
                                {{ ucfirst($achievement->level) }}
                            </p>

                        @endif


                        @if ($achievement->category)

                            <p>
                                <strong>Kategori:</strong>
                                {{ $achievement->category }}
                            </p>

                        @endif


                        <p>
                            <strong>Tahun:</strong>
                            {{ $achievement->year }}
                        </p>


                        @if ($achievement->description)

                            <p class="card-desc">

                                {{ \Illuminate\Support\Str::limit(
                                    $achievement->description,
                                    140
                                ) }}

                            </p>

                        @endif

                    </div>

                </article>

            @empty

                <p>
                    Belum ada data prestasi yang tersedia.
                </p>

            @endforelse

        </div>


        <div
            class="text-center"
            style="margin-top: 40px;"
        >

            <a
                href="{{ route('prestasi') }}"
                class="btn btn-dark"
            >
                Lihat Semua Prestasi
            </a>

        </div>

    </div>

</section>


{{-- =====================================================
     ATLET
===================================================== --}}
<section class="programs-section">

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                ATLET
            </span>

            <h2>
                Atlet UKM Taekwondo ITPLN
            </h2>

            <p>
                Kenali atlet aktif UKM Taekwondo ITPLN.
            </p>

        </div>


        <div class="programs-grid">

            @forelse ($athletes as $athlete)

                <article class="card program-card">

                    @if ($athlete->photo)

                        <a
                            href="{{ route('atlet.show', $athlete->slug) }}"
                            class="card-img"
                        >
                            <img
                                src="{{ asset('storage/' . $athlete->photo) }}"
                                alt="{{ $athlete->name }}"
                            >
                        </a>

                    @endif


                    <div class="card-body">

                        <span class="card-category">
                            ATLET AKTIF
                        </span>


                        <h3 class="card-title">

                            <a href="{{ route('atlet.show', $athlete->slug) }}">
                                {{ $athlete->name }}
                            </a>

                        </h3>


                        @if ($athlete->belt_level)

                            <p>
                                <strong>Sabuk:</strong>
                                {{ $athlete->belt_level }}
                            </p>

                        @endif


                        @if ($athlete->bio)

                            <p class="card-desc">

                                {{ \Illuminate\Support\Str::limit(
                                    $athlete->bio,
                                    120
                                ) }}

                            </p>

                        @endif


                        <a
                            href="{{ route('atlet.show', $athlete->slug) }}"
                            class="text-link"
                        >
                            Lihat Profil →
                        </a>

                    </div>

                </article>

            @empty

                <p>
                    Belum ada data atlet aktif.
                </p>

            @endforelse

        </div>


        <div
            class="text-center"
            style="margin-top: 40px;"
        >

            <a
                href="{{ route('atlet') }}"
                class="btn btn-dark"
            >
                Lihat Semua Atlet
            </a>

        </div>

    </div>

</section>


{{-- =====================================================
     BERITA
===================================================== --}}
<section class="programs-section">
    <div class="container">

        <div class="programs-header text-center">
            <span class="section-subtitle">
                BERITA
            </span>

            <h2>
                Berita Terbaru
            </h2>

            <p>
                Informasi terbaru dari
                UKM Taekwondo ITPLN.
            </p>
        </div>

        <div class="programs-grid">

            @forelse ($announcements as $announcement)

                <article class="card program-card">

                    @if ($announcement->cover_image)
                        <a
                            href="{{ route('berita.show', $announcement->slug) }}"
                            class="card-img"
                        >
                            <img
                                src="{{ asset('storage/' . $announcement->cover_image) }}"
                                alt="{{ $announcement->title }}"
                            >
                        </a>
                    @endif

                    <div class="card-body">

                        @if ($announcement->published_at)
                            <span class="card-category">
                                {{ $announcement->published_at->format('d M Y') }}
                            </span>
                        @endif

                        <h3 class="card-title">
                            <a href="{{ route('berita.show', $announcement->slug) }}">
                                {{ $announcement->title }}
                            </a>
                        </h3>

                        <p class="card-desc">
                            {{ \Illuminate\Support\Str::limit(
                                $announcement->content,
                                130
                            ) }}
                        </p>

                        <a
                            href="{{ route('berita.show', $announcement->slug) }}"
                            class="text-link"
                        >
                            Baca Selengkapnya →
                        </a>

                    </div>

                </article>

            @empty

                <p>
                    Belum ada berita yang dipublikasikan.
                </p>

            @endforelse

        </div>

        <div
            class="text-center"
            style="margin-top: 40px;"
        >
            <a
                href="{{ route('berita') }}"
                class="btn btn-dark"
            >
                Lihat Semua Berita
            </a>
        </div>

    </div>
</section>


{{-- =====================================================
     GALERI
===================================================== --}}
<section
    id="galeri"
    class="programs-section"
>

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                GALERI
            </span>

            <h2>
                Galeri Kegiatan
            </h2>

            <p>
                Dokumentasi kegiatan dan aktivitas
                UKM Taekwondo ITPLN.
            </p>

        </div>


        <div class="programs-grid">

            @forelse ($albums as $album)

                @php
                    $thumbnail = $album->cover_image
                        ?: optional($album->media->first())->file_path;
                @endphp


                <article class="card program-card">

                    @if ($thumbnail)

                        <a
                            href="{{ route('galeri.show', $album) }}"
                            class="card-img"
                        >

                            <img
                                src="{{ asset('storage/' . $thumbnail) }}"
                                alt="{{ $album->title }}"
                            >

                        </a>

                    @endif


                    <div class="card-body">

                        <span class="card-category">
                            GALERI
                        </span>


                        <h3 class="card-title">

                            <a href="{{ route('galeri.show', $album) }}">
                                {{ $album->title }}
                            </a>

                        </h3>


                        @if ($album->description)

                            <p class="card-desc">

                                {{ \Illuminate\Support\Str::limit(
                                    $album->description,
                                    120
                                ) }}

                            </p>

                        @endif


                        <a
                            href="{{ route('galeri.show', $album) }}"
                            class="text-link"
                        >
                            Buka Album →
                        </a>

                    </div>

                </article>

            @empty

                <p>
                    Belum ada galeri yang tersedia.
                </p>

            @endforelse

        </div>


        <div
            class="text-center"
            style="margin-top: 40px;"
        >

            <a
                href="{{ route('galeri') }}"
                class="btn btn-dark"
            >
                Lihat Semua Galeri
            </a>

        </div>

    </div>

</section>


{{-- =====================================================
     CTA
===================================================== --}}
<section class="cta-section">

    <div class="container cta-content">

        <h2>
            Siap Bergabung Dengan Keluarga Besar
            Taekwondo ITPLN?
        </h2>

        <p>
            Jadilah bagian dari kami dan temukan
            potensi terbaik dirimu.
        </p>

        <a
            href="{{ route('membership.create') }}"
            class="btn btn-primary btn-lg"
        >
            Daftar Sekarang
        </a>

    </div>

</section>

@endsection