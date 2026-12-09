@extends('layouts.app')

@section('title', 'Atlet - UKM Taekwondo ITPLN')

@section('content')

<section class="athletes-page">

    <div class="athletes-hero">

        <div class="container">

            <div class="athletes-hero-content">

                <span class="section-subtitle">
                    ATLET
                </span>

                <h1>
                    Atlet Taekwondo ITPLN
                </h1>

                <p>
                    Kenali para atlet aktif yang berlatih,
                    berkembang, dan membawa semangat
                    UKM Taekwondo ITPLN.
                </p>

            </div>

        </div>

    </div>


    <div class="athletes-content">

        <div class="container">

            <div class="programs-header text-center">

                <span class="section-subtitle">
                    ATLET AKTIF
                </span>

                <h2>
                    Keluarga Taekwondo ITPLN
                </h2>

                <p>
                    Profil atlet aktif UKM Taekwondo
                    Institut Teknologi PLN.
                </p>

            </div>


            <div class="athletes-grid">

                @forelse ($athletes as $athlete)

                    <article class="athlete-card">

                        <a
                            href="{{ route('atlet.show', $athlete->slug) }}"
                            class="athlete-photo"
                        >

                            @if ($athlete->photo)

                                <img
                                    src="{{ asset('storage/' . $athlete->photo) }}"
                                    alt="{{ $athlete->name }}"
                                >

                            @else

                                <div class="athlete-photo-placeholder">
                                    {{ strtoupper(mb_substr($athlete->name, 0, 1)) }}
                                </div>

                            @endif

                        </a>


                        <div class="athlete-body">

                            <span class="athlete-status">
                                ATLET AKTIF
                            </span>

                            <h2 class="athlete-name">

                                <a href="{{ route('atlet.show', $athlete->slug) }}">
                                    {{ $athlete->name }}
                                </a>

                            </h2>


                            @if ($athlete->belt_level)

                                <p class="athlete-belt">
                                    {{ $athlete->belt_level }}
                                </p>

                            @endif


                            @if ($athlete->bio)

                                <p class="athlete-summary">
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

                    <div class="athletes-empty-state">

                        <h3>
                            Belum Ada Atlet Aktif
                        </h3>

                        <p>
                            Data atlet akan tampil setelah
                            ditambahkan oleh pengurus.
                        </p>

                    </div>

                @endforelse

            </div>


            @if ($athletes->hasPages())

                <div class="athletes-pagination">
                    {{ $athletes->links() }}
                </div>

            @endif

        </div>

    </div>

</section>

@endsection