@extends('layouts.app')

@section('title', $announcement->title . ' - UKM Taekwondo ITPLN')

@section('content')

<section class="news-detail-page">

    <div class="news-detail-hero">

        <div class="container">

            <div class="news-detail-heading">

                <a
                    href="{{ route('berita') }}"
                    class="news-back-link"
                >
                    ← Kembali ke Berita
                </a>


                <span class="section-subtitle">
                    BERITA
                </span>


                <h1>
                    {{ $announcement->title }}
                </h1>


                @if ($announcement->published_at)

                    <p class="news-detail-date">
                        Dipublikasikan pada
                        {{ $announcement->published_at->format('d M Y') }}
                    </p>

                @endif

            </div>

        </div>

    </div>


    <div class="news-detail-content">

        <div class="container">

            <article class="news-article">

                @if ($announcement->cover_image)

                    <div class="news-detail-image">

                        <img
                            src="{{ asset('storage/' . $announcement->cover_image) }}"
                            alt="{{ $announcement->title }}"
                        >

                    </div>

                @endif


                <div class="news-article-body">

                    <div class="news-article-text">
                        {!! nl2br(e($announcement->content)) !!}
                    </div>

                </div>

            </article>


            <div class="news-detail-footer">

                <a
                    href="{{ route('berita') }}"
                    class="btn btn-dark"
                >
                    ← Lihat Berita Lainnya
                </a>

            </div>

        </div>

    </div>

</section>

@endsection