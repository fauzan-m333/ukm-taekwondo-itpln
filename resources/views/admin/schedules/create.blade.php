@extends('layouts.admin')

@section('title', 'Tambah Jadwal Latihan')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Tambah Jadwal Latihan</h1>
    </div>

    <div class="admin-container">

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
            action="{{ route('admin.schedules.store') }}"
            method="POST"
        >
            @csrf

            <div>
                <label for="day_of_week">
                    Hari
                </label>

                <select
                    id="day_of_week"
                    name="day_of_week"
                    required
                >
                    <option value="">
                        Pilih hari
                    </option>

                    @foreach ($days as $number => $day)
                        <option
                            value="{{ $number }}"
                            @selected(
                                old('day_of_week') == $number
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
                    value="{{ old('time_start') }}"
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
                    value="{{ old('time_end') }}"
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
                    value="{{ old('location') }}"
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
                >{{ old('notes') }}</textarea>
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
                        @checked(old('is_active', '1') == '1')
                    >

                    Jadwal aktif
                </label>
            </div>

            <button type="submit">
                Simpan
            </button>

        </form>

    </div>

</section>

@endsection
