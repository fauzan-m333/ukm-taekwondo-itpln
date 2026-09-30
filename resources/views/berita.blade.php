@extends('layouts.app')

@section('title', 'Berita - UKM Taekwondo ITPLN')

@section('content')

<section class="programs-section">
    <div class="container">

        <div class="programs-header text-center">
            <span class="section-subtitle">
                BERITA
            </span>

            <h1>
                Berita UKM Taekwondo ITPLN
            </h1>

            <p>
                Informasi, pengumuman, kegiatan,
                dan perkembangan terbaru UKM Taekwondo ITPLN.
            </p>
        </div>

        <div class="programs-grid">

            @forelse ($announcements as $announcement)

                <article class="card program-card">

                    @if ($announcement->cover_image)
                        <a
                            href="{{ route('berita.show', $announcement->slug) }}"
                            class="card-img"
                        >
                            <img
                                src="{{ asset('storage/' . $announcement->cover_image) }}"
                                alt="{{ $announcement->title }}"
                            >
                        </a>
                    @endif

                    <div class="card-body">

                        @if ($announcement->published_at)
                            <span class="card-category">
                                {{ $announcement->published_at->format('d M Y') }}
                            </span>
                        @endif

                        <h2 class="card-title">
                            <a href="{{ route('berita.show', $announcement->slug) }}">
                                {{ $announcement->title }}
                            </a>
                        </h2>

                        <p class="card-desc">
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

                <p>
                    Belum ada berita yang dipublikasikan.
                </p>

            @endforelse

        </div>

        @if ($announcements->hasPages())
            <div style="margin-top: 40px;">
                {{ $announcements->links() }}
            </div>
        @endif

    </div>
</section>

@endsection