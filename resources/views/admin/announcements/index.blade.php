@extends('layouts.admin')

@section('title', 'Berita dan Pengumuman')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>

        <h1>Berita dan Pengumuman</h1>

        <p>
            Kelola berita dan pengumuman UKM Taekwondo ITPLN.
        </p>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <p>
            <a href="{{ route('admin.announcements.create') }}">
                Tambah Berita
            </a>
        </p>

        @forelse ($announcements as $announcement)

            <div class="admin-list-item">

                <div>
                    <strong>
                        {{ $announcement->title }}
                    </strong>

                    <div>
                        Status:
                        {{ $announcement->is_published
                            ? 'Dipublikasikan'
                            : 'Draft' }}
                    </div>

                    <div>
                        Waktu publikasi:
                        {{ $announcement->published_at
                            ? $announcement->published_at->format('d M Y H:i')
                            : '-' }}
                    </div>
                </div>

                <div>
                    <a href="{{ route(
                        'admin.announcements.edit',
                        $announcement
                    ) }}">
                        Edit
                    </a>
                </div>

            </div>

        @empty

            <div class="admin-empty">
                Belum ada berita.
            </div>

        @endforelse

        {{ $announcements->links() }}

    </div>

</section>

@endsection
