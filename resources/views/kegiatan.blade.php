@extends('layouts.app')

@section('title', 'Kegiatan - UKM Taekwondo ITPLN')

@section('content')

<section class="activities-page">

    <div class="activities-hero">

        <div class="container">

            <div class="activities-hero-content">

                <span class="section-subtitle">
                    KEGIATAN
                </span>

                <h1>
                    Kegiatan UKM Taekwondo
                </h1>

                <p>
                    Temukan berbagai agenda, latihan khusus,
                    kejuaraan, dan kegiatan organisasi
                    UKM Taekwondo ITPLN.
                </p>

            </div>

        </div>

    </div>


    <div class="activities-content">

        <div class="container">

            <div class="programs-header text-center">

                <span class="section-subtitle">
                    AGENDA & AKTIVITAS
                </span>

                <h2>
                    Kegiatan Terbaru
                </h2>

                <p>
                    Ikuti perkembangan kegiatan
                    UKM Taekwondo ITPLN.
                </p>

            </div>


            <div class="activities-grid">

                @forelse ($events as $event)

                    <article class="activity-card">

                        @if ($event->banner_image)

                            <a
                                href="{{ route('kegiatan.show', $event->slug) }}"
                                class="activity-image"
                            >

                                <img
                                    src="{{ asset('storage/' . $event->banner_image) }}"
                                    alt="{{ $event->title }}"
                                >

                            </a>

                        @else

                            <a
                                href="{{ route('kegiatan.show', $event->slug) }}"
                                class="activity-image activity-image-placeholder"
                            >
                                <span>
                                    TAEKWONDO ITPLN
                                </span>
                            </a>

                        @endif


                        <div class="activity-body">

                            <div class="activity-top">

                                <span class="activity-status">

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


                                <span class="activity-date">
                                    {{ $event->date_start->format('d M Y') }}
                                </span>

                            </div>


                            <h2 class="activity-title">

                                <a href="{{ route('kegiatan.show', $event->slug) }}">
                                    {{ $event->title }}
                                </a>

                            </h2>


                            @if ($event->description)

                                <p class="activity-description">

                                    {{ \Illuminate\Support\Str::limit(
                                        $event->description,
                                        170
                                    ) }}

                                </p>

                            @endif


                            @if ($event->location)

                                <p class="activity-location">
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

                    <div class="activities-empty-state">

                        <h3>
                            Belum Ada Kegiatan
                        </h3>

                        <p>
                            Informasi kegiatan akan tampil
                            setelah ditambahkan oleh pengurus.
                        </p>

                    </div>

                @endforelse

            </div>


            @if ($events->hasPages())

                <div class="activities-pagination">
                    {{ $events->links() }}
                </div>

            @endif

        </div>

    </div>

</section>

@endsection