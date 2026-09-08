```blade
@extends('layouts.app')

@section('title', 'Jadwal')

@section('content')

<section class="schedule-page">

    <div class="schedule-page-header">

        <p class="section-subtitle">
            JADWAL
        </p>

        <h1>
            Jadwal UKM Taekwondo ITPLN
        </h1>

        <p>
            Jadwal latihan dan kegiatan rutin UKM Taekwondo ITPLN.
        </p>

    </div>


    <div class="schedule-page-container">

        @if (session('success'))

            <div class="success-message">
                {{ session('success') }}
            </div>

        @endif


        <div class="schedule-page-toolbar">

            <div>
                <strong>
                    {{ $schedules->count() }}
                </strong>

                Jadwal Terdaftar
            </div>


            {{-- Tombol tambah hanya untuk admin --}}

            @auth

                @if (auth()->user()->role === 'admin')

                    <a
                        href="{{ route('jadwal.create') }}"
                        class="btn-primary"
                    >
                        + Tambah Jadwal
                    </a>

                @endif

            @endauth

        </div>


        @if ($schedules->count())

            <div class="schedule-table-wrapper">

                <table class="schedule-table">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Hari</th>

                            <th>Waktu</th>

                            <th>Kegiatan</th>

                            <th>Lokasi</th>

                            <th>Deskripsi</th>


                            {{-- Kolom aksi hanya untuk admin --}}

                            @auth

                                @if (auth()->user()->role === 'admin')

                                    <th>Aksi</th>

                                @endif

                            @endauth

                        </tr>

                    </thead>


                    <tbody>

                        @foreach ($schedules as $schedule)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $schedule->day }}
                                    </strong>
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                    -
                                    {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                </td>

                                <td>
                                    {{ $schedule->activity }}
                                </td>

                                <td>
                                    {{ $schedule->location }}
                                </td>

                                <td>
                                    {{ $schedule->description ?? '-' }}
                                </td>


                                {{-- Aksi hanya untuk admin --}}

                                @auth

                                    @if (auth()->user()->role === 'admin')

                                        <td>

                                            <div class="schedule-actions">

                                                <a
                                                    href="{{ route('jadwal.edit', $schedule) }}"
                                                    class="btn-edit"
                                                >
                                                    Edit
                                                </a>


                                                <form
                                                    action="{{ route('jadwal.destroy', $schedule) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')"
                                                >

                                                    @csrf

                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn-delete"
                                                    >
                                                        Hapus
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    @endif

                                @endauth

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty-schedules">

                <div class="empty-icon">
                    🥋
                </div>

                <h2>
                    Belum ada jadwal
                </h2>

                <p>
                    Belum ada data jadwal yang terdaftar.
                </p>


                {{-- Tombol tambah hanya untuk admin --}}

                @auth

                    @if (auth()->user()->role === 'admin')

                        <a
                            href="{{ route('jadwal.create') }}"
                            class="btn-primary"
                        >
                            Tambah Jadwal
                        </a>

                    @endif

                @endauth

            </div>

        @endif

    </div>

</section>

@endsection
```
