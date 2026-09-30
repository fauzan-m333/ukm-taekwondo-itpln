@extends('layouts.app')

@section('title', 'Kegiatan - UKM Taekwondo ITPLN')

@section('content')

<section class="programs-section">

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                KEGIATAN
            </span>

            <h1>
                Kegiatan UKM Taekwondo
            </h1>

            <p>
                Informasi latihan khusus, kejuaraan,
                kegiatan organisasi, dan berbagai agenda
                UKM Taekwondo ITPLN.
            </p>

        </div>


        <div class="programs-grid">

            @forelse ($events as $event)

                <article class="card program-card">

                    @if ($event->banner_image)

                        <a
                            href="{{ route(
                                'kegiatan.show',
                                $event->slug
                            ) }}"
                            class="card-img"
                        >

                            <img
                                src="{{ asset(
                                    'storage/' .
                                    $event->banner_image
                                ) }}"
                                alt="{{ $event->title }}"
                            >

                        </a>

                    @endif


                    <div class="card-body">

                        <span class="card-category">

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
                                    {{ strtoupper(
                                        $event->status
                                    ) }}

                            @endswitch

                        </span>


                        <h2 class="card-title">

                            <a
                                href="{{ route(
                                    'kegiatan.show',
                                    $event->slug
                                ) }}"
                            >
                                {{ $event->title }}
                            </a>

                        </h2>


                        <p>
                            <strong>Tanggal:</strong>

                            {{ $event
                                ->date_start
                                ->format('d M Y') }}
                        </p>


                        @if ($event->location)

                            <p>
                                <strong>Lokasi:</strong>
                                {{ $event->location }}
                            </p>

                        @endif


                        @if ($event->description)

                            <p class="card-desc">

                                {{ \Illuminate\Support\Str::limit(
                                    $event->description,
                                    180
                                ) }}

                            </p>

                        @endif


                        <a
                            href="{{ route(
                                'kegiatan.show',
                                $event->slug
                            ) }}"
                            class="text-link"
                        >
                            Lihat Detail →
                        </a>

                    </div>

                </article>

            @empty

                <p>
                    Belum ada kegiatan yang tersedia.
                </p>

            @endforelse

        </div>


        @if ($events->hasPages())

            <div style="margin-top: 40px;">

                {{ $events->links() }}

            </div>

        @endif

    </div>

</section>

@endsection