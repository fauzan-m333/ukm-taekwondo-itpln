@extends('layouts.app')

@section('title', 'Prestasi - UKM Taekwondo ITPLN')

@section('content')

<section class="programs-section">

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                PRESTASI
            </span>

            <h1>
                Prestasi UKM Taekwondo ITPLN
            </h1>

            <p>
                Rekam jejak prestasi individu dan tim
                UKM Taekwondo Institut Teknologi PLN.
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


                        <h2 class="card-title">
                            {{ $achievement->title }}
                        </h2>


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
                                    180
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


        @if ($achievements->hasPages())

            <div style="margin-top: 40px;">
                {{ $achievements->links() }}
            </div>

        @endif

    </div>

</section>

@endsection