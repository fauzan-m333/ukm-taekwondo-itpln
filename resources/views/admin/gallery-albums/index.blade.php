@extends('layouts.admin')

@section('title', 'Album Galeri')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>

        <h1>Album Galeri</h1>

        <p>
            Kelola album dokumentasi UKM Taekwondo ITPLN.
        </p>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <p>
            <a href="{{ route('admin.gallery-albums.create') }}">
                Tambah Album
            </a>
        </p>

        @forelse ($albums as $album)

            <div class="admin-list-item">

                <div>
                    <strong>
                        {{ $album->title }}
                    </strong>

                    <div>
                        Kegiatan:
                        {{ $album->event?->title ?? '-' }}
                    </div>

                    <div>
                        Jumlah Media:
                        {{ $album->media()->count() }}
                    </div>
                </div>

                <div>
                    <a href="{{ route(
                        'admin.gallery-albums.edit',
                        $album
                    ) }}">
                        Edit
                    </a>
                </div>

            </div>

        @empty

            <div class="admin-empty">
                Belum ada album galeri.
            </div>

        @endforelse

        {{ $albums->links() }}

    </div>

</section>

@endsection
