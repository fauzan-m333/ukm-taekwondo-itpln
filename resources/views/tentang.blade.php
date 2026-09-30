@extends('layouts.app')

@section('title', 'Tentang Kami - UKM Taekwondo ITPLN')

@section('content')

{{-- ========================================
     ABOUT HERO
======================================== --}}
<section class="about-hero">

    <div class="container">

        <div class="about-hero-content">

            <span class="section-subtitle">
                TENTANG KAMI
            </span>

            <h1>
                UKM Taekwondo ITPLN
            </h1>

            <p>
                Wadah pengembangan minat, kemampuan, karakter,
                kebugaran, dan prestasi mahasiswa Institut Teknologi PLN
                melalui olahraga dan seni bela diri Taekwondo.
            </p>

        </div>

    </div>

</section>


{{-- ========================================
     PROFIL
======================================== --}}
<section class="about-section">

    <div class="container">

        <div class="about-intro-grid">

            <div class="about-intro-heading">

                <span class="section-subtitle">
                    PROFIL ORGANISASI
                </span>

                <h2>
                    Lebih dari Sekadar Latihan Bela Diri
                </h2>

            </div>


            <div class="about-intro-content">

                <p>
                    UKM Taekwondo ITPLN merupakan Unit Kegiatan Mahasiswa
                    yang menjadi wadah bagi mahasiswa untuk belajar,
                    berlatih, dan mengembangkan kemampuan Taekwondo
                    dalam lingkungan kampus.
                </p>

                <p>
                    Kegiatan UKM diarahkan pada pembentukan disiplin,
                    kesehatan fisik, keterampilan, sportivitas,
                    kebersamaan, serta pengembangan prestasi mahasiswa.
                </p>

                <p>
                    Melalui latihan rutin, kegiatan organisasi,
                    dan keikutsertaan dalam berbagai kejuaraan,
                    anggota memperoleh ruang untuk berkembang
                    baik sebagai atlet maupun sebagai bagian
                    dari organisasi mahasiswa.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- ========================================
     NILAI
======================================== --}}
<section class="about-values-section">

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                NILAI KAMI
            </span>

            <h2>
                Nilai yang Kami Kembangkan
            </h2>

            <p>
                Taekwondo menjadi sarana pembentukan karakter,
                kebersamaan, dan semangat berprestasi.
            </p>

        </div>


        <div class="about-values-grid">

            <article class="about-value-card">

                <div class="about-value-number">
                    01
                </div>

                <h3>
                    Disiplin
                </h3>

                <p>
                    Membentuk konsistensi, tanggung jawab,
                    ketepatan waktu, serta sikap menghargai
                    aturan dalam latihan maupun organisasi.
                </p>

            </article>


            <article class="about-value-card">

                <div class="about-value-number">
                    02
                </div>

                <h3>
                    Kebersamaan
                </h3>

                <p>
                    Menumbuhkan solidaritas, kerja sama,
                    rasa kekeluargaan, dan kepedulian
                    antarsesama anggota.
                </p>

            </article>


            <article class="about-value-card">

                <div class="about-value-number">
                    03
                </div>

                <h3>
                    Prestasi
                </h3>

                <p>
                    Mendorong setiap anggota untuk terus
                    meningkatkan kemampuan dan mencapai
                    hasil terbaik.
                </p>

            </article>

        </div>

    </div>

</section>


{{-- ========================================
     STRUKTUR ORGANISASI
======================================== --}}
<section
    id="struktur"
    class="organization-section"
>

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                ORGANISASI
            </span>

            <h2>
                Struktur Kepengurusan
            </h2>


            @if ($activePeriod)

                <p>
                    Kepengurusan aktif periode
                    <strong>
                        {{ $activePeriod->period_name }}
                    </strong>
                </p>

            @else

                <p>
                    Informasi kepengurusan aktif
                    belum tersedia.
                </p>

            @endif

        </div>


        @if ($activePeriod)

            <div class="organization-period-card">

                <div>

                    <span>
                        PERIODE AKTIF
                    </span>

                    <h3>
                        {{ $activePeriod->period_name }}
                    </h3>

                </div>


                <div class="organization-period-date">

                    @if ($activePeriod->start_date)

                        <span>
                            {{ $activePeriod->start_date->format('d M Y') }}
                        </span>

                    @endif

                    @if (
                        $activePeriod->start_date &&
                        $activePeriod->end_date
                    )

                        <span>
                            —
                        </span>

                    @endif

                    @if ($activePeriod->end_date)

                        <span>
                            {{ $activePeriod->end_date->format('d M Y') }}
                        </span>

                    @endif

                </div>

            </div>


            @if ($activePeriod->members->isNotEmpty())

                <div class="organization-grid">

                    @foreach ($activePeriod->members as $member)

                        <article class="organization-card">

                            <div class="organization-photo">

                                @if ($member->photo)

                                    <img
                                        src="{{ asset('storage/' . $member->photo) }}"
                                        alt="{{ $member->name }}"
                                    >

                                @else

                                    <div class="organization-photo-placeholder">
                                        {{ strtoupper(
                                            mb_substr(
                                                $member->name,
                                                0,
                                                1
                                            )
                                        ) }}
                                    </div>

                                @endif

                            </div>


                            <div class="organization-info">

                                <span class="organization-position">
                                    {{ $member->position }}
                                </span>

                                <h3>
                                    {{ $member->name }}
                                </h3>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="about-empty-state">

                    <h3>
                        Data Pengurus Belum Tersedia
                    </h3>

                    <p>
                        Periode kepengurusan sudah aktif,
                        tetapi data anggota pengurus belum ditambahkan.
                    </p>

                </div>

            @endif

        @else

            <div class="about-empty-state">

                <h3>
                    Periode Kepengurusan Belum Aktif
                </h3>

                <p>
                    Informasi struktur organisasi akan tampil
                    setelah periode kepengurusan diaktifkan
                    melalui halaman admin.
                </p>

            </div>

        @endif

    </div>

</section>


{{-- ========================================
     CTA
======================================== --}}
<section class="about-cta">

    <div class="container">

        <div class="about-cta-content">

            <span class="section-subtitle">
                BERGABUNG BERSAMA KAMI
            </span>

            <h2>
                Siap Menjadi Bagian dari
                UKM Taekwondo ITPLN?
            </h2>

            <p>
                Kembangkan kemampuan, karakter,
                kebugaran, dan pengalaman organisasi
                bersama keluarga besar Taekwondo ITPLN.
            </p>

            <a
                href="{{ route('membership.create') }}"
                class="btn btn-primary btn-lg"
            >
                Daftar Menjadi Anggota
            </a>

        </div>

    </div>

</section>

@endsection