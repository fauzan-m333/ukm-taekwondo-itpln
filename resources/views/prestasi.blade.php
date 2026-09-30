@extends('layouts.app')

@section('title', 'Prestasi - UKM Taekwondo ITPLN')

@section('content')

<section class="achievements-page">

    <div class="achievements-hero">

        <div class="container">

            <div class="achievements-hero-content">

                <span class="section-subtitle">
                    PRESTASI
                </span>

                <h1>
                    Prestasi Taekwondo ITPLN
                </h1>

                <p>
                    Rekam jejak pencapaian atlet dan tim
                    UKM Taekwondo ITPLN dalam berbagai
                    kompetisi dan kegiatan.
                </p>

            </div>

        </div>

    </div>


    <div class="achievements-content">

        <div class="container">

            <div class="programs-header text-center">

                <span class="section-subtitle">
                    PENCAPAIAN
                </span>

                <h2>
                    Prestasi Atlet dan Tim
                </h2>

                <p>
                    Semangat berlatih, disiplin,
                    dan kerja keras diwujudkan
                    melalui berbagai pencapaian.
                </p>

            </div>


            <div class="achievement-grid">

                @forelse ($achievements as $achievement)

                    <article class="achievement-card">

                        @if ($achievement->image)

                            <div class="achievement-image">

                                <img
                                    src="{{ asset('storage/' . $achievement->image) }}"
                                    alt="{{ $achievement->title }}"
                                >

                            </div>

                        @else

                            <div class="achievement-image achievement-placeholder">

                                <span>
                                    PRESTASI
                                </span>

                            </div>

                        @endif


                        <div class="achievement-body">

                            <div class="achievement-meta">

                                <span>
                                    {{ $achievement->type === 'individual'
                                        ? 'INDIVIDU'
                                        : 'TIM' }}
                                </span>

                                <span>
                                    {{ $achievement->year }}
                                </span>

                            </div>


                            <h2>
                                {{ $achievement->title }}
                            </h2>


                            @if (
                                $achievement->type === 'individual' &&
                                $achievement->athlete
                            )

                                <p class="achievement-athlete">

                                    <strong>
                                        Atlet:
                                    </strong>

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

                                <p class="achievement-level">

                                    <strong>
                                        Tingkat:
                                    </strong>

                                    {{ ucfirst($achievement->level) }}

                                </p>

                            @endif


                            @if ($achievement->category)

                                <p class="achievement-category">
                                    {{ $achievement->category }}
                                </p>

                            @endif


                            @if ($achievement->description)

                                <p class="achievement-description">

                                    {{ \Illuminate\Support\Str::limit(
                                        $achievement->description,
                                        180
                                    ) }}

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
                            Prestasi akan tampil setelah
                            ditambahkan oleh pengurus.
                        </p>

                    </div>

                @endforelse

            </div>


            @if ($achievements->hasPages())

                <div class="athletes-pagination">
                    {{ $achievements->links() }}
                </div>

            @endif

        </div>

    </div>

</section>

@endsection