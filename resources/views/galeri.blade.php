@extends('layouts.app')

@section('title', 'Galeri - UKM Taekwondo ITPLN')

@section('content')

<section class="programs-section">

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                GALERI
            </span>

            <h1>
                Galeri UKM Taekwondo ITPLN
            </h1>

            <p>
                Dokumentasi kegiatan, latihan,
                kejuaraan, dan aktivitas
                UKM Taekwondo ITPLN.
            </p>

        </div>


        <div class="programs-grid">

            @forelse ($albums as $album)

                <article class="card program-card">

                    @php
                        $thumbnail = $album->cover_image
                            ?: optional($album->media->first())->file_path;
                    @endphp


                    @if ($thumbnail)

                        <a
                            href="{{ route('galeri.show', $album) }}"
                            class="card-img"
                        >
                            <img
                                src="{{ asset('storage/' . $thumbnail) }}"
                                alt="{{ $album->title }}"
                            >
                        </a>

                    @endif


                    <div class="card-body">

                        <span class="card-category">
                            GALERI
                        </span>


                        <h2 class="card-title">

                            <a href="{{ route('galeri.show', $album) }}">
                                {{ $album->title }}
                            </a>

                        </h2>


                        @if ($album->description)

                            <p class="card-desc">

                                {{ \Illuminate\Support\Str::limit(
                                    $album->description,
                                    160
                                ) }}

                            </p>

                        @endif


                        <p>
                            <strong>Jumlah Foto:</strong>
                            {{ $album->media->count() }}
                        </p>


                        <a
                            href="{{ route('galeri.show', $album) }}"
                            class="text-link"
                        >
                            Buka Album →
                        </a>

                    </div>

                </article>

            @empty

                <p>
                    Belum ada album galeri yang tersedia.
                </p>

            @endforelse

        </div>


        @if ($albums->hasPages())

            <div style="margin-top: 40px;">
                {{ $albums->links() }}
            </div>

        @endif

    </div>

</section>

@endsection