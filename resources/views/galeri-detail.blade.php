@extends('layouts.app')

@section('title', $galleryAlbum->title . ' - UKM Taekwondo ITPLN')

@section('content')

<section class="gallery-detail-page">

    <div class="gallery-detail-hero">

        <div class="container">

            <div class="gallery-detail-heading">

                <a
                    href="{{ route('galeri') }}"
                    class="gallery-back-link"
                >
                    ← Kembali ke Galeri
                </a>


                <span class="section-subtitle">
                    ALBUM GALERI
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

                    <div class="gallery-event-link">

                        <span>
                            Terkait Kegiatan:
                        </span>

                        <a
                            href="{{ route(
                                'kegiatan.show',
                                $galleryAlbum->event->slug
                            ) }}"
                        >
                            {{ $galleryAlbum->event->title }}
                        </a>

                    </div>

                @endif

            </div>

        </div>

    </div>


    <div class="gallery-detail-content">

        <div class="container">

            @if ($galleryAlbum->media->isNotEmpty())

                <div class="gallery-media-grid">

                    @foreach ($galleryAlbum->media as $media)

                        <figure class="gallery-media-card">

                            <div class="gallery-media-image">

                                <img
                                    src="{{ asset('storage/' . $media->file_path) }}"
                                    alt="{{ $media->caption ?: $galleryAlbum->title }}"
                                >

                            </div>


                            @if ($media->caption)

                                <figcaption>
                                    {{ $media->caption }}
                                </figcaption>

                            @endif

                        </figure>

                    @endforeach

                </div>

            @else

                <div class="gallery-empty-state">

                    <h3>
                        Album Belum Memiliki Foto
                    </h3>

                    <p>
                        Dokumentasi pada album ini
                        belum ditambahkan.
                    </p>

                </div>

            @endif


            <div class="gallery-detail-footer">

                <a
                    href="{{ route('galeri') }}"
                    class="btn btn-dark"
                >
                    ← Kembali ke Semua Album
                </a>

            </div>

        </div>

    </div>

</section>

@endsection