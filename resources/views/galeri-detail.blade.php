@extends('layouts.app')

@section('title', $galleryAlbum->title . ' - UKM Taekwondo ITPLN')

@section('content')

<section class="programs-section">

    <div class="container">

        <div class="programs-header">

            <span class="section-subtitle">
                GALERI
            </span>

            <h1>
                {{ $galleryAlbum->title }}
            </h1>


            @if ($galleryAlbum->description)

                <p>
                    {{ $galleryAlbum->description }}
                </p>

            @endif


            @if ($galleryAlbum->event)

                <p>
                    <strong>Kegiatan:</strong>

                    <a
                        href="{{ route(
                            'kegiatan.show',
                            $galleryAlbum->event->slug
                        ) }}"
                    >
                        {{ $galleryAlbum->event->title }}
                    </a>
                </p>

            @endif

        </div>


        @if ($galleryAlbum->media->isNotEmpty())

            <div class="programs-grid">

                @foreach ($galleryAlbum->media as $media)

                    <article class="card program-card">

                        <div class="card-img">

                            <img
                                src="{{ asset(
                                    'storage/' . $media->file_path
                                ) }}"
                                alt="{{ $media->caption ?: $galleryAlbum->title }}"
                            >

                        </div>


                        @if ($media->caption)

                            <div class="card-body">

                                <p class="card-desc">
                                    {{ $media->caption }}
                                </p>

                            </div>

                        @endif

                    </article>

                @endforeach

            </div>

        @else

            <p>
                Belum ada foto pada album ini.
            </p>

        @endif


        <div style="margin-top: 40px;">

            <a
                href="{{ route('galeri') }}"
                class="text-link"
            >
                ← Kembali ke Galeri
            </a>

        </div>

    </div>

</section>

@endsection