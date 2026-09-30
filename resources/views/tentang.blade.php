@extends('layouts.app')

@section('title', 'Tentang Kami - UKM Taekwondo ITPLN')

@section('content')

{{-- =====================================================
     HERO TENTANG
===================================================== --}}
<section class="hero">

    <div class="hero-content">

        <span class="hero-subtitle">
            TENTANG KAMI
        </span>

        <h1>
            UKM TAEKWONDO ITPLN
        </h1>

        <p>
            Wadah pengembangan minat, kemampuan,
            karakter, kebugaran, dan prestasi mahasiswa
            Institut Teknologi PLN melalui Taekwondo.
        </p>

    </div>

</section>


{{-- =====================================================
     PROFIL
===================================================== --}}
<section class="programs-section">

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                PROFIL ORGANISASI
            </span>

            <h2>
                Mengenal UKM Taekwondo ITPLN
            </h2>

        </div>


        <div class="card">

            <div class="card-body">

                <p>
                    UKM Taekwondo ITPLN merupakan Unit Kegiatan
                    Mahasiswa yang menjadi wadah bagi mahasiswa
                    untuk belajar dan mengembangkan kemampuan
                    Taekwondo dalam lingkungan kampus.
                </p>

                <p>
                    Kegiatan UKM diarahkan pada pengembangan
                    disiplin, kesehatan fisik, keterampilan,
                    sportivitas, kebersamaan, serta pembinaan
                    prestasi mahasiswa.
                </p>

                <p>
                    Melalui latihan rutin, kegiatan organisasi,
                    dan keikutsertaan dalam berbagai kejuaraan,
                    anggota memperoleh ruang untuk berkembang
                    baik sebagai praktisi Taekwondo maupun
                    sebagai bagian dari organisasi mahasiswa.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- =====================================================
     NILAI UTAMA
===================================================== --}}
<section class="features-section">

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                NILAI KAMI
            </span>

            <h2>
                Nilai yang Dikembangkan
            </h2>

        </div>


        <div class="features-grid">

            <div class="feature-card">

                <div class="feature-icon">
                    🛡️
                </div>

                <h3>
                    Disiplin
                </h3>

                <p>
                    Membentuk konsistensi,
                    tanggung jawab, dan sikap
                    menghargai aturan.
                </p>

            </div>


            <div class="feature-card">

                <div class="feature-icon">
                    🤝
                </div>

                <h3>
                    Kebersamaan
                </h3>

                <p>
                    Menumbuhkan solidaritas,
                    kerja sama, dan rasa
                    kekeluargaan antaranggota.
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
                    Mendorong anggota untuk terus
                    berkembang dan mencapai hasil
                    terbaik.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- =====================================================
     STRUKTUR ORGANISASI
===================================================== --}}
<section
    id="struktur"
    class="programs-section"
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
                    Periode:
                    <strong>
                        {{ $activePeriod->period_name }}
                    </strong>
                </p>

                <p>
                    {{ $activePeriod->start_date->format('d M Y') }}
                    —
                    {{ $activePeriod->end_date->format('d M Y') }}
                </p>

            @else

                <p>
                    Periode kepengurusan aktif
                    belum tersedia.
                </p>

            @endif

        </div>


        @if (
            $activePeriod &&
            $activePeriod->members->isNotEmpty()
        )

            <div class="programs-grid">

                @foreach ($activePeriod->members as $member)

                    <article class="card program-card">

                        @if ($member->photo)

                            <div class="card-img">

                                <img
                                    src="{{ asset(
                                        'storage/' . $member->photo
                                    ) }}"
                                    alt="{{ $member->name }}"
                                >

                            </div>

                        @endif


                        <div class="card-body text-center">

                            <span class="card-category">
                                {{ $member->position }}
                            </span>

                            <h3 class="card-title">
                                {{ $member->name }}
                            </h3>

                        </div>

                    </article>

                @endforeach

            </div>

        @elseif ($activePeriod)

            <p class="text-center">
                Data pengurus untuk periode ini
                belum tersedia.
            </p>

        @endif

    </div>

</section>


{{-- =====================================================
     CTA
===================================================== --}}
<section class="cta-section">

    <div class="container cta-content">

        <h2>
            Ingin Menjadi Bagian dari
            UKM Taekwondo ITPLN?
        </h2>

        <p>
            Bergabung dan kembangkan kemampuanmu
            bersama keluarga besar Taekwondo ITPLN.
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