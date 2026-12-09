@extends('layouts.app')

@section('title', 'Galeri - UKM Taekwondo ITPLN')

@section('content')

<section class="gallery-page">

    <div class="gallery-hero">

        <div class="container">

            <div class="gallery-hero-content">

                <span class="section-subtitle">
                    GALERI
                </span>

                <h1>
                    Galeri Taekwondo ITPLN
                </h1>

                <p>
                    Dokumentasi latihan, kegiatan,
                    kejuaraan, dan berbagai momen
                    UKM Taekwondo ITPLN.
                </p>

            </div>

        </div>

    </div>


    <div class="gallery-content">

        <div class="container">

            <div class="programs-header text-center">

                <span class="section-subtitle">
                    DOKUMENTASI
                </span>

                <h2>
                    Album Kegiatan
                </h2>

                <p>
                    Jelajahi dokumentasi berbagai aktivitas
                    dan perjalanan UKM Taekwondo ITPLN.
                </p>

            </div>


            <div class="gallery-grid">

                @forelse ($albums as $album)

                    @php
                        $thumbnail = $album->cover_image
                            ?: optional($album->media->first())->file_path;
                    @endphp


                    <article class="gallery-card">

                        <a
                            href="{{ route('galeri.show', $album) }}"
                            class="gallery-cover"
                        >

                            @if ($thumbnail)

                                <img
                                    src="{{ asset('storage/' . $thumbnail) }}"
                                    alt="{{ $album->title }}"
                                >

                            @else

                                <div class="gallery-cover-placeholder">
                                    <span>
                                        GALERI
                                    </span>
                                </div>

                            @endif

                            <div class="gallery-cover-overlay">

                                <span>
                                    Buka Album
                                </span>

                            </div>

                        </a>


                        <div class="gallery-body">

                            <span class="gallery-label">
                                ALBUM
                            </span>

                            <h2 class="gallery-title">

                                <a href="{{ route('galeri.show', $album) }}">
                                    {{ $album->title }}
                                </a>

                            </h2>


                            @if ($album->description)

                                <p class="gallery-description">

                                    {{ \Illuminate\Support\Str::limit(
                                        $album->description,
                                        150
                                    ) }}

                                </p>

                            @endif


                            <div class="gallery-meta">

                                <span>
                                    {{ $album->media->count() }}
                                    Foto
                                </span>

                                <a
                                    href="{{ route('galeri.show', $album) }}"
                                    class="text-link"
                                >
                                    Lihat Album →
                                </a>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="gallery-empty-state">

                        <h3>
                            Galeri Belum Tersedia
                        </h3>

                        <p>
                            Album galeri akan tampil setelah
                            dokumentasi ditambahkan oleh pengurus.
                        </p>

                    </div>

                @endforelse

            </div>


            @if ($albums->hasPages())

                <div class="gallery-pagination">
                    {{ $albums->links() }}
                </div>

            @endif

        </div>

    </div>

</section>

@endsection