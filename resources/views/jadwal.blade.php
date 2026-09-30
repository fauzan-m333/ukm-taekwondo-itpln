@extends('layouts.app')

@section('title', 'Jadwal Latihan - UKM Taekwondo ITPLN')

@section('content')

<section class="schedule-page">

    <div class="schedule-hero">

        <div class="container">

            <div class="schedule-hero-content">

                <span class="section-subtitle">
                    PROGRAM LATIHAN
                </span>

                <h1>
                    Jadwal Latihan
                </h1>

                <p>
                    Ikuti latihan rutin UKM Taekwondo ITPLN
                    untuk meningkatkan kemampuan teknik,
                    kebugaran, disiplin, dan kesiapan berprestasi.
                </p>

            </div>

        </div>

    </div>


    <div class="schedule-content">

        <div class="container">

            <div class="programs-header text-center">

                <span class="section-subtitle">
                    JADWAL AKTIF
                </span>

                <h2>
                    Waktu dan Lokasi Latihan
                </h2>

                <p>
                    Berikut jadwal latihan aktif
                    UKM Taekwondo Institut Teknologi PLN.
                </p>

            </div>


            <div class="schedule-list-wrapper">

                @forelse ($schedules as $schedule)

                    <article class="schedule-card">

                        <div class="schedule-day-col">

                            <span class="schedule-day-label">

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

                            <div class="schedule-main-info">

                                <h3 class="schedule-title">
                                    Latihan Taekwondo
                                </h3>

                                <p class="schedule-time">
                                    {{ substr($schedule->time_start, 0, 5) }}
                                    —
                                    {{ substr($schedule->time_end, 0, 5) }}
                                    WIB
                                </p>

                            </div>


                            <div class="schedule-detail-grid">

                                @if ($schedule->location)

                                    <div class="schedule-detail">

                                        <span class="schedule-detail-label">
                                            Lokasi
                                        </span>

                                        <strong>
                                            {{ $schedule->location }}
                                        </strong>

                                    </div>

                                @endif


                                @if ($schedule->notes)

                                    <div class="schedule-detail">

                                        <span class="schedule-detail-label">
                                            Keterangan
                                        </span>

                                        <p>
                                            {{ $schedule->notes }}
                                        </p>

                                    </div>

                                @endif

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="schedule-empty-state">

                        <h3>
                            Jadwal Belum Tersedia
                        </h3>

                        <p>
                            Jadwal latihan aktif belum ditambahkan.
                            Silakan kunjungi kembali halaman ini
                            untuk informasi terbaru.
                        </p>

                    </div>

                @endforelse

            </div>


            <div class="schedule-cta">

                <div>

                    <span class="section-subtitle">
                        INGIN BERGABUNG?
                    </span>

                    <h2>
                        Mulai Latihan Bersama Kami
                    </h2>

                    <p>
                        Daftarkan diri dan jadilah bagian dari
                        keluarga besar UKM Taekwondo ITPLN.
                    </p>

                </div>

                <a
                    href="{{ route('membership.create') }}"
                    class="btn btn-primary btn-lg"
                >
                    Daftar Sekarang
                </a>

            </div>

        </div>

    </div>

</section>

@endsection