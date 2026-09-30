@extends('layouts.admin')

@section('title', 'Jadwal Latihan')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>

        <h1>Jadwal Latihan</h1>

        <p>
            Kelola jadwal latihan UKM Taekwondo ITPLN.
        </p>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <p>
            <a href="{{ route('admin.schedules.create') }}">
                Tambah Jadwal
            </a>
        </p>

        @php
            $days = [
                1 => 'Senin',
                2 => 'Selasa',
                3 => 'Rabu',
                4 => 'Kamis',
                5 => 'Jumat',
                6 => 'Sabtu',
                7 => 'Minggu',
            ];
        @endphp

        @forelse ($schedules as $schedule)

            <div class="admin-list-item">

                <div>
                    <strong>
                        {{ $days[$schedule->day_of_week] ?? '-' }}
                    </strong>

                    <div>
                        {{ substr($schedule->time_start, 0, 5) }}
                        -
                        {{ substr($schedule->time_end, 0, 5) }}
                    </div>

                    <div>
                        Lokasi:
                        {{ $schedule->location }}
                    </div>

                    <div>
                        Status:
                        {{ $schedule->is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </div>

                    @if ($schedule->notes)
                        <div>
                            Catatan:
                            {{ $schedule->notes }}
                        </div>
                    @endif
                </div>

                <div>
                    <a href="{{ route(
                        'admin.schedules.edit',
                        $schedule
                    ) }}">
                        Edit
                    </a>

                    <form
                        action="{{ route(
                            'admin.schedules.destroy',
                            $schedule
                        ) }}"
                        method="POST"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit">
                            Hapus
                        </button>
                    </form>
                </div>

            </div>

        @empty

            <div class="admin-empty">
                Belum ada jadwal latihan.
            </div>

        @endforelse

        {{ $schedules->links() }}

    </div>

</section>

@endsection
