@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<section class="admin-page">

    {{-- HEADER --}}
    <div class="admin-header">

        <p class="section-subtitle">
            ADMIN AREA
        </p>

        <h1>
            Dashboard
        </h1>

        <p>
            Selamat datang di panel administrasi UKM Taekwondo ITPLN.
        </p>

    </div>


    <div class="admin-container">

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))

            <div class="success-message">
                {{ session('success') }}
            </div>

        @endif


        {{-- ADMIN WELCOME --}}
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


        {{-- STATISTICS --}}
        <div class="admin-stat-grid">

            {{-- TOTAL ATLET --}}
            <div class="admin-stat-card">

                <span>
                    TOTAL ATLET
                </span>

                <strong>
                    {{ $athleteCount }}
                </strong>

                <a href="{{ route('atlet') }}">
                    Kelola Atlet →
                </a>

            </div>


            {{-- TOTAL KEGIATAN --}}
            <div class="admin-stat-card">

                <span>
                    KEGIATAN
                </span>

                <strong>
                    {{ $activityCount }}
                </strong>

                <a href="{{ route('kegiatan') }}">
                    Lihat Kegiatan →
                </a>

            </div>


            {{-- TOTAL JADWAL --}}
            <div class="admin-stat-card">

                <span>
                    JADWAL
                </span>

                <strong>
                    {{ $scheduleCount }}
                </strong>

                <a href="{{ route('jadwal') }}">
                    Lihat Jadwal →
                </a>

            </div>

        </div>


        {{-- MANAGEMENT MENU --}}
        <div class="admin-menu">

            <h2>
                Pengelolaan Website
            </h2>

            <div class="admin-menu-grid">

                {{-- ATLET --}}
                <a
                    href="{{ route('atlet') }}"
                    class="admin-menu-item"
                >

                    <strong>
                        Data Atlet
                    </strong>

                    <span>
                        Tambah, edit, dan hapus data atlet
                    </span>

                </a>


                {{-- KEGIATAN --}}
                <a
                    href="{{ route('kegiatan') }}"
                    class="admin-menu-item"
                >

                    <strong>
                        Kegiatan
                    </strong>

                    <span>
                        Kelola kegiatan UKM Taekwondo
                    </span>

                </a>


                {{-- JADWAL --}}
                <a
                    href="{{ route('jadwal') }}"
                    class="admin-menu-item"
                >

                    <strong>
                        Jadwal
                    </strong>

                    <span>
                        Kelola jadwal latihan dan kegiatan
                    </span>

                </a>

            </div>

        </div>


        {{-- LATEST CONTENT --}}
        <div class="admin-content-grid">


            {{-- KEGIATAN TERBARU --}}
            <div class="admin-content-card">

                <div class="admin-content-header">

                    <div>

                        <span>
                            KEGIATAN TERBARU
                        </span>

                        <h2>
                            Kegiatan
                        </h2>

                    </div>

                    <a href="{{ route('kegiatan') }}">
                        Lihat Semua →
                    </a>

                </div>


                @forelse ($latestActivities as $activity)

                    <div class="admin-list-item">

                        <div>

                            <strong>
                                {{ $activity->title }}
                            </strong>

                            <span>
                                {{ $activity->category }}
                            </span>

                        </div>


                        <div class="admin-list-date">

                            {{ $activity->activity_date->format('d M Y') }}

                        </div>

                    </div>

                @empty

                    <div class="admin-empty">

                        Belum ada kegiatan.

                    </div>

                @endforelse

            </div>


            {{-- JADWAL TERDEKAT --}}
            <div class="admin-content-card">

                <div class="admin-content-header">

                    <div>

                        <span>
                            JADWAL
                        </span>

                        <h2>
                            Jadwal Terdekat
                        </h2>

                    </div>

                    <a href="{{ route('jadwal') }}">
                        Lihat Semua →
                    </a>

                </div>


                @forelse ($upcomingSchedules as $schedule)

                    <div class="admin-list-item">

                        <div>

                            <strong>
                                {{ $schedule->activity }}
                            </strong>

                            <span>
                                {{ $schedule->day }}
                                ·
                                {{ $schedule->location }}
                            </span>

                        </div>


                        <div class="admin-list-date">

                            {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}

                            -

                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}

                        </div>

                    </div>

                @empty

                    <div class="admin-empty">

                        Belum ada jadwal.

                    </div>

                @endforelse

            </div>

        </div>

    </div>

</section>

@endsection