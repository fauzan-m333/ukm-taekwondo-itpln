@extends('layouts.app')

@section('title', $athlete->name . ' - UKM Taekwondo ITPLN')

@section('content')

<section class="programs-section">
    <div class="container">

        <div class="programs-header">
            <span class="section-subtitle">
                PROFIL ATLET
            </span>

            <h1>
                {{ $athlete->name }}
            </h1>

            <p>
                Profil atlet UKM Taekwondo ITPLN.
            </p>
        </div>

        <div class="card">

            @if ($athlete->photo)

                <div
                    class="card-img"
                    style="
                        max-width: 420px;
                        margin: 0 auto;
                    "
                >
                    <img
                        src="{{ asset('storage/' . $athlete->photo) }}"
                        alt="{{ $athlete->name }}"
                        style="
                            width: 100%;
                            object-fit: cover;
                        "
                    >
                </div>

            @endif

            <div class="card-body">

                <h2>
                    Informasi Atlet
                </h2>

                <p>
                    <strong>Nama:</strong>
                    {{ $athlete->name }}
                </p>

                @if ($athlete->belt_level)

                    <p>
                        <strong>Tingkat Sabuk:</strong>
                        {{ $athlete->belt_level }}
                    </p>

                @endif

                @if ($athlete->gender)

                    <p>
                        <strong>Jenis Kelamin:</strong>

                        @if ($athlete->gender === 'L')
                            Laki-laki
                        @elseif ($athlete->gender === 'P')
                            Perempuan
                        @else
                            {{ $athlete->gender }}
                        @endif
                    </p>

                @endif

                @if ($athlete->join_date)

                    <p>
                        <strong>Bergabung:</strong>
                        {{ $athlete->join_date->format('d M Y') }}
                    </p>

                @endif

                <p>
                    <strong>Status:</strong>

                    @if ($athlete->status === 'active')
                        Atlet Aktif
                    @elseif ($athlete->status === 'alumni')
                        Alumni
                    @endif
                </p>

                @if ($athlete->bio)

                    <div style="margin-top: 30px;">

                        <h2>
                            Tentang Atlet
                        </h2>

                        <p style="white-space: pre-line;">
                            {{ $athlete->bio }}
                        </p>

                    </div>

                @endif

            </div>

        </div>


        <div style="margin-top: 60px;">

            <div class="programs-header text-center">

                <span class="section-subtitle">
                    PRESTASI
                </span>

                <h2>
                    Prestasi {{ $athlete->name }}
                </h2>

            </div>


            <div class="programs-grid">

                @forelse ($athlete->achievements as $achievement)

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
                                {{ strtoupper($achievement->level) }}
                            </span>

                            <h3 class="card-title">
                                {{ $achievement->title }}
                            </h3>

                            <p>
                                <strong>Tahun:</strong>
                                {{ $achievement->year }}
                            </p>

                            @if ($achievement->category)

                                <p>
                                    <strong>Kategori:</strong>
                                    {{ $achievement->category }}
                                </p>

                            @endif

                            @if ($achievement->description)

                                <p class="card-desc">
                                    {{ $achievement->description }}
                                </p>

                            @endif

                        </div>

                    </article>

                @empty

                    <p>
                        Belum ada data prestasi untuk atlet ini.
                    </p>

                @endforelse

            </div>

        </div>


        <div style="margin-top: 40px;">

            <a
                href="{{ route('atlet') }}"
                class="text-link"
            >
                ← Kembali ke Daftar Atlet
            </a>

        </div>

    </div>
</section>

@endsection