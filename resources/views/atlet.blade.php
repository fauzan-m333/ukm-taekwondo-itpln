@extends('layouts.app')

@section('title', 'Atlet - UKM Taekwondo ITPLN')

@section('content')

<section class="programs-section">
    <div class="container">

        <div class="programs-header text-center">
            <span class="section-subtitle">
                ATLET
            </span>

            <h1>
                Atlet UKM Taekwondo ITPLN
            </h1>

            <p>
                Kenali atlet aktif UKM Taekwondo
                Institut Teknologi PLN.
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

                        <h2 class="card-title">
                            <a href="{{ route('atlet.show', $athlete->slug) }}">
                                {{ $athlete->name }}
                            </a>
                        </h2>

                        @if ($athlete->belt_level)

                            <p>
                                <strong>Sabuk:</strong>
                                {{ $athlete->belt_level }}
                            </p>

                        @endif

                        @if ($athlete->join_date)

                            <p>
                                <strong>Bergabung:</strong>
                                {{ $athlete->join_date->format('d M Y') }}
                            </p>

                        @endif

                        @if ($athlete->bio)

                            <p class="card-desc">
                                {{ \Illuminate\Support\Str::limit(
                                    $athlete->bio,
                                    140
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

        @if ($athletes->hasPages())

            <div style="margin-top: 40px;">
                {{ $athletes->links() }}
            </div>

        @endif

    </div>
</section>

@endsection