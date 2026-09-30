@extends('layouts.app')

@section('title', $event->title . ' - UKM Taekwondo ITPLN')

@section('content')

<section class="programs-section">

    <div class="container">

        <div class="programs-header">

            <span class="section-subtitle">
                KEGIATAN
            </span>

            <h1>
                {{ $event->title }}
            </h1>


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
                        {{ strtoupper($event->status) }}

                @endswitch

            </span>

        </div>


        @if ($event->banner_image)

            <div style="margin: 30px 0;">

                <img
                    src="{{ asset(
                        'storage/' . $event->banner_image
                    ) }}"
                    alt="{{ $event->title }}"
                    style="
                        width: 100%;
                        max-height: 560px;
                        object-fit: cover;
                    "
                >

            </div>

        @endif


        <div class="card">

            <div class="card-body">

                <p>
                    <strong>Mulai:</strong>

                    {{ $event
                        ->date_start
                        ->format('d M Y H:i') }}
                    WIB
                </p>


                <p>
                    <strong>Selesai:</strong>

                    {{ $event
                        ->date_end
                        ->format('d M Y H:i') }}
                    WIB
                </p>


                @if ($event->location)

                    <p>
                        <strong>Lokasi:</strong>
                        {{ $event->location }}
                    </p>

                @endif


                @if ($event->cancelled_at)

                    <p>
                        <strong>Status:</strong>
                        Kegiatan ini telah dibatalkan.
                    </p>

                @endif


                @if ($event->description)

                    <div style="margin-top: 30px;">

                        <h2>
                            Tentang Kegiatan
                        </h2>

                        <p style="white-space: pre-line;">
                            {{ $event->description }}
                        </p>

                    </div>

                @endif

            </div>

        </div>


        <div style="margin-top: 30px;">

            <a
                href="{{ route('kegiatan') }}"
                class="text-link"
            >
                ← Kembali ke Daftar Kegiatan
            </a>

        </div>

    </div>

</section>

@endsection