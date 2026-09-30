@extends('layouts.app')

@section('title', $announcement->title . ' - UKM Taekwondo ITPLN')

@section('content')

<section class="programs-section">

    <div class="container">

        <div class="programs-header">

            <span class="section-subtitle">
                BERITA
            </span>

            <h1>
                {{ $announcement->title }}
            </h1>

            @if ($announcement->published_at)

                <p>
                    Dipublikasikan
                    {{ $announcement->published_at->format('d M Y H:i') }}
                    WIB
                </p>

            @endif

        </div>


        @if ($announcement->cover_image)

            <div style="margin: 30px 0;">

                <img
                    src="{{ asset('storage/' . $announcement->cover_image) }}"
                    alt="{{ $announcement->title }}"
                    style="
                        width: 100%;
                        max-height: 560px;
                        object-fit: cover;
                        border-radius: 12px;
                    "
                >

            </div>

        @endif


        <article class="card">

            <div class="card-body">

                <div style="white-space: pre-line;">
                    {{ $announcement->content }}
                </div>

            </div>

        </article>


        <div style="margin-top: 30px;">

            <a
                href="{{ route('berita') }}"
                class="text-link"
            >
                ← Kembali ke Daftar Berita
            </a>

        </div>

    </div>

</section>

@endsection
