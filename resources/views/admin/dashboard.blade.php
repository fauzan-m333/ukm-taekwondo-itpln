@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">
            ADMIN AREA
        </p>

        <h1>
            Dashboard
        </h1>

        <p>
            Panel administrasi UKM Taekwondo ITPLN.
        </p>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="admin-welcome">
            <div>
                <span>
                    Administrator
                </span>

                <h2>
                    {{ auth()->user()->name }}
                </h2>

                <p>
                    {{ auth()->user()->email }}
                </p>
            </div>

            <form
                action="{{ route('logout') }}"
                method="POST"
            >
                @csrf

                <button
                    type="submit"
                    class="btn-delete"
                >
                    Logout
                </button>
            </form>
        </div>

        <div class="admin-stat-grid">

            <div class="admin-stat-card">
                <span>TOTAL ATLET</span>
                <strong>{{ $athleteCount }}</strong>
            </div>

            <div class="admin-stat-card">
                <span>EVENT</span>
                <strong>{{ $eventCount }}</strong>
            </div>

            <div class="admin-stat-card">
                <span>JADWAL AKTIF</span>
                <strong>{{ $activeScheduleCount }}</strong>
            </div>

            <div class="admin-stat-card">
                <span>BERITA TERBIT</span>
                <strong>{{ $publishedAnnouncementCount }}</strong>
            </div>

            <div class="admin-stat-card">
                <span>PENDAFTARAN MENUNGGU</span>
                <strong>{{ $pendingRegistrationCount }}</strong>
            </div>

            <div class="admin-stat-card">
                <span>PESAN BELUM DIBACA</span>
                <strong>{{ $unreadMessageCount }}</strong>
            </div>

        </div>

        <div class="admin-content-grid">

            <div class="admin-content-card">

                <div class="admin-content-header">
                    <div>
                        <span>EVENT TERBARU</span>

                        <h2>
                            Event
                        </h2>
                    </div>
                </div>

                @forelse ($latestEvents as $event)

                    <div class="admin-list-item">

                        <div>
                            <strong>
                                {{ $event->title }}
                            </strong>

                            <span>
                                {{ ucfirst($event->status) }}
                                ·
                                {{ $event->location ?? 'Lokasi belum ditentukan' }}
                            </span>
                        </div>

                        <div class="admin-list-date">
                            {{ $event->date_start->format('d M Y H:i') }}
                        </div>

                    </div>

                @empty

                    <div class="admin-empty">
                        Belum ada event.
                    </div>

                @endforelse

            </div>

        </div>

    </div>

</section>

@endsection
