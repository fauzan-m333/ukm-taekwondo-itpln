@extends('layouts.app')

@section('title', 'Berita - UKM Taekwondo ITPLN')

@section('content')

<section class="news-page">

    {{-- HERO --}}
    <div class="news-hero">

        <div class="container">

            <div class="news-hero-content">

                <span class="section-subtitle">
                    BERITA & INFORMASI
                </span>

                <h1>
                    Berita Taekwondo ITPLN
                </h1>

                <p>
                    Ikuti informasi terbaru mengenai kegiatan,
                    pengumuman, prestasi, dan perkembangan
                    UKM Taekwondo ITPLN.
                </p>

            </div>

        </div>

    </div>


    {{-- CONTENT --}}
    <div class="news-content">

        <div class="container">

            <div class="programs-header text-center">

                <span class="section-subtitle">
                    INFORMASI TERBARU
                </span>

                <h2>
                    Berita dan Pengumuman
                </h2>

                <p>
                    Informasi resmi yang telah dipublikasikan
                    oleh UKM Taekwondo ITPLN.
                </p>

            </div>


            <div class="news-grid">

                @forelse ($announcements as $announcement)

                    <article class="news-card">

                        @if ($announcement->cover_image)

                            <a
                                href="{{ route('berita.show', $announcement->slug) }}"
                                class="news-image"
                            >
                                <img
                                    src="{{ asset('storage/' . $announcement->cover_image) }}"
                                    alt="{{ $announcement->title }}"
                                >
                            </a>

                        @else

                            <a
                                href="{{ route('berita.show', $announcement->slug) }}"
                                class="news-image news-image-placeholder"
                            >
                                <span>
                                    TAEKWONDO ITPLN
                                </span>
                            </a>

                        @endif


                        <div class="news-body">

                            @if ($announcement->published_at)

                                <span class="news-date">
                                    {{ $announcement->published_at->format('d M Y') }}
                                </span>

                            @endif


                            <h2 class="news-title">

                                <a href="{{ route('berita.show', $announcement->slug) }}">
                                    {{ $announcement->title }}
                                </a>

                            </h2>


                            <p class="news-excerpt">

                                {{ \Illuminate\Support\Str::limit(
                                    $announcement->content,
                                    180
                                ) }}

                            </p>


                            <a
                                href="{{ route('berita.show', $announcement->slug) }}"
                                class="text-link"
                            >
                                Baca Selengkapnya →
                            </a>

                        </div>

                    </article>

                @empty

                    <div class="news-empty-state">

                        <h3>
                            Belum Ada Berita
                        </h3>

                        <p>
                            Berita dan pengumuman akan tampil
                            setelah dipublikasikan oleh pengurus.
                        </p>

                    </div>

                @endforelse

            </div>


            @if ($announcements->hasPages())

                <div class="news-pagination">
                    {{ $announcements->links() }}
                </div>

            @endif

        </div>

    </div>

</section>

@endsection