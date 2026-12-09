@extends('layouts.app')

@section('title', $athlete->name . ' - UKM Taekwondo ITPLN')

@section('content')

<section class="athlete-detail-page">

    <div class="athlete-detail-hero">

        <div class="container">

            <a
                href="{{ route('atlet') }}"
                class="athlete-back-link"
            >
                ← Kembali ke Daftar Atlet
            </a>


            <div class="athlete-profile-grid">

                <div class="athlete-profile-photo">

                    @if ($athlete->photo)

                        <img
                            src="{{ asset('storage/' . $athlete->photo) }}"
                            alt="{{ $athlete->name }}"
                        >

                    @else

                        <div class="athlete-profile-placeholder">
                            {{ strtoupper(mb_substr($athlete->name, 0, 1)) }}
                        </div>

                    @endif

                </div>


                <div class="athlete-profile-info">

                    <span class="section-subtitle">
                        PROFIL ATLET
                    </span>

                    <h1>
                        {{ $athlete->name }}
                    </h1>


                    <div class="athlete-meta">

                        @if ($athlete->belt_level)

                            <div class="athlete-meta-item">

                                <span>
                                    Tingkat Sabuk
                                </span>

                                <strong>
                                    {{ $athlete->belt_level }}
                                </strong>

                            </div>

                        @endif


                        @if ($athlete->gender)

                            <div class="athlete-meta-item">

                                <span>
                                    Jenis Kelamin
                                </span>

                                <strong>
                                    {{ $athlete->gender === 'L'
                                        ? 'Laki-laki'
                                        : 'Perempuan' }}
                                </strong>

                            </div>

                        @endif


                        @if ($athlete->join_date)

                            <div class="athlete-meta-item">

                                <span>
                                    Bergabung
                                </span>

                                <strong>
                                    {{ $athlete->join_date->format('d M Y') }}
                                </strong>

                            </div>

                        @endif


                        <div class="athlete-meta-item">

                            <span>
                                Status
                            </span>

                            <strong>
                                {{ $athlete->status === 'active'
                                    ? 'Atlet Aktif'
                                    : 'Alumni' }}
                            </strong>

                        </div>

                    </div>


                    @if ($athlete->bio)

                        <div class="athlete-biography">

                            <h2>
                                Tentang Atlet
                            </h2>

                            <p>
                                {{ $athlete->bio }}
                            </p>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>


    <div class="athlete-achievements-section">

        <div class="container">

            <div class="programs-header text-center">

                <span class="section-subtitle">
                    PRESTASI
                </span>

                <h2>
                    Prestasi {{ $athlete->name }}
                </h2>

                <p>
                    Rekam jejak pencapaian atlet
                    dalam berbagai kegiatan dan kejuaraan.
                </p>

            </div>


            <div class="achievement-grid">

                @forelse ($athlete->achievements as $achievement)

                    <article class="achievement-card">

                        @if ($achievement->image)

                            <div class="achievement-image">

                                <img
                                    src="{{ asset('storage/' . $achievement->image) }}"
                                    alt="{{ $achievement->title }}"
                                >

                            </div>

                        @endif


                        <div class="achievement-body">

                            <div class="achievement-meta">

                                <span>
                                    {{ strtoupper($achievement->level) }}
                                </span>

                                <span>
                                    {{ $achievement->year }}
                                </span>

                            </div>


                            <h3>
                                {{ $achievement->title }}
                            </h3>


                            @if ($achievement->category)

                                <p class="achievement-category">
                                    {{ $achievement->category }}
                                </p>

                            @endif


                            @if ($achievement->description)

                                <p class="achievement-description">
                                    {{ $achievement->description }}
                                </p>

                            @endif

                        </div>

                    </article>

                @empty

                    <div class="athletes-empty-state">

                        <h3>
                            Belum Ada Data Prestasi
                        </h3>

                        <p>
                            Data prestasi atlet ini
                            belum tersedia.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</section>

@endsection