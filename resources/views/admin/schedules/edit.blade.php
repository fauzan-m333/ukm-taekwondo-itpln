@extends('layouts.admin')

@section('title', 'Edit Jadwal Latihan')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Edit Jadwal Latihan</h1>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route(
                'admin.schedules.update',
                $schedule
            ) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="day_of_week">
                    Hari
                </label>

                <select
                    id="day_of_week"
                    name="day_of_week"
                    required
                >
                    @foreach ($days as $number => $day)
                        <option
                            value="{{ $number }}"
                            @selected(
                                old(
                                    'day_of_week',
                                    $schedule->day_of_week
                                ) == $number
                            )
                        >
                            {{ $day }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="time_start">
                    Waktu Mulai
                </label>

                <input
                    id="time_start"
                    name="time_start"
                    type="time"
                    value="{{ old(
                        'time_start',
                        substr($schedule->time_start, 0, 5)
                    ) }}"
                    required
                >
            </div>

            <div>
                <label for="time_end">
                    Waktu Selesai
                </label>

                <input
                    id="time_end"
                    name="time_end"
                    type="time"
                    value="{{ old(
                        'time_end',
                        substr($schedule->time_end, 0, 5)
                    ) }}"
                    required
                >
            </div>

            <div>
                <label for="location">
                    Lokasi
                </label>

                <input
                    id="location"
                    name="location"
                    type="text"
                    value="{{ old(
                        'location',
                        $schedule->location
                    ) }}"
                    required
                >
            </div>

            <div>
                <label for="notes">
                    Catatan
                </label>

                <textarea
                    id="notes"
                    name="notes"
                    rows="4"
                >{{ old('notes', $schedule->notes) }}</textarea>
            </div>

            <div>
                <input
                    type="hidden"
                    name="is_active"
                    value="0"
                >

                <label>
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        @checked(
                            old(
                                'is_active',
                                $schedule->is_active ? '1' : '0'
                            ) == '1'
                        )
                    >

                    Jadwal aktif
                </label>
            </div>

            <button type="submit">
                Simpan Perubahan
            </button>

        </form>

    </div>

</section>

@endsection
