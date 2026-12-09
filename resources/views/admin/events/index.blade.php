@extends('layouts.admin')

@section('title', 'Kegiatan')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>

        <h1>Kegiatan</h1>

        <p>
            Kelola kegiatan UKM Taekwondo ITPLN.
        </p>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <p>
            <a href="{{ route('admin.events.create') }}">
                Tambah Kegiatan
            </a>
        </p>

        @forelse ($events as $event)

            <div class="admin-list-item">

                <div>
                    <strong>
                        {{ $event->title }}
                    </strong>

                    <div>
                        Status:
                        {{ ucfirst($event->status) }}
                    </div>

                    <div>
                        Mulai:
                        {{ $event->date_start->format('d M Y H:i') }}
                    </div>

                    <div>
                        Selesai:
                        {{ $event->date_end->format('d M Y H:i') }}
                    </div>

                    <div>
                        Lokasi:
                        {{ $event->location ?? '-' }}
                    </div>
                </div>

                <div>
                    <a href="{{ route(
                        'admin.events.edit',
                        $event
                    ) }}">
                        Edit
                    </a>
                </div>

            </div>

        @empty

            <div class="admin-empty">
                Belum ada kegiatan.
            </div>

        @endforelse

        {{ $events->links() }}

    </div>

</section>

@endsection
