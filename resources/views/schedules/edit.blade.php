```blade
@extends('layouts.app')

@section('title', 'Edit Jadwal')

@section('content')

<section class="schedule-form-page">

    <div class="schedule-form-header">

        <p class="section-subtitle">
            JADWAL
        </p>

        <h1>
            Edit Jadwal
        </h1>

        <p>
            Perbarui informasi jadwal UKM Taekwondo ITPLN.
        </p>

    </div>


    <div class="schedule-form-container">

        @if ($errors->any())

            <div class="form-error">

                <strong>
                    Terdapat kesalahan pada data yang dimasukkan.
                </strong>

                <p>
                    Silakan periksa kembali form di bawah.
                </p>

            </div>

        @endif


        <form
            action="{{ route('jadwal.update', ['jadwal' => $jadwal->id]) }}"
            method="POST"
            class="schedule-form"
        >

            @csrf
            @method('PUT')


            {{-- Hari --}}

            <div class="form-group">

                <label for="day">
                    Hari
                </label>

                <select
                    id="day"
                    name="day"
                    required
                >

                    <option value="">
                        Pilih hari
                    </option>

                    <option value="Senin"
                        {{ old('day', $jadwal->day) == 'Senin' ? 'selected' : '' }}>
                        Senin
                    </option>

                    <option value="Selasa"
                        {{ old('day', $jadwal->day) == 'Selasa' ? 'selected' : '' }}>
                        Selasa
                    </option>

                    <option value="Rabu"
                        {{ old('day', $jadwal->day) == 'Rabu' ? 'selected' : '' }}>
                        Rabu
                    </option>

                    <option value="Kamis"
                        {{ old('day', $jadwal->day) == 'Kamis' ? 'selected' : '' }}>
                        Kamis
                    </option>

                    <option value="Jumat"
                        {{ old('day', $jadwal->day) == 'Jumat' ? 'selected' : '' }}>
                        Jumat
                    </option>

                    <option value="Sabtu"
                        {{ old('day', $jadwal->day) == 'Sabtu' ? 'selected' : '' }}>
                        Sabtu
                    </option>

                    <option value="Minggu"
                        {{ old('day', $jadwal->day) == 'Minggu' ? 'selected' : '' }}>
                        Minggu
                    </option>

                </select>

                @error('day')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>


            {{-- Waktu --}}

            <div class="schedule-time-grid">

                <div class="form-group">

                    <label for="start_time">
                        Jam Mulai
                    </label>

                    <input
                        type="time"
                        id="start_time"
                        name="start_time"
                        value="{{ old('start_time', \Carbon\Carbon::parse($jadwal->start_time)->format('H:i')) }}"
                        required
                    >

                    @error('start_time')

                        <small class="field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>


                <div class="form-group">

                    <label for="end_time">
                        Jam Selesai
                    </label>

                    <input
                        type="time"
                        id="end_time"
                        name="end_time"
                        value="{{ old('end_time', \Carbon\Carbon::parse($jadwal->end_time)->format('H:i')) }}"
                        required
                    >

                    @error('end_time')

                        <small class="field-error">
                            {{ $message }}
                        </small>

                    @enderror

                </div>

            </div>


            {{-- Kegiatan --}}

            <div class="form-group">

                <label for="activity">
                    Kegiatan
                </label>

                <input
                    type="text"
                    id="activity"
                    name="activity"
                    value="{{ old('activity', $jadwal->activity) }}"
                    placeholder="Contoh: Latihan Rutin"
                    required
                >

                @error('activity')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>


            {{-- Lokasi --}}

            <div class="form-group">

                <label for="location">
                    Lokasi
                </label>

                <input
                    type="text"
                    id="location"
                    name="location"
                    value="{{ old('location', $jadwal->location) }}"
                    placeholder="Contoh: Lapangan ITPLN"
                    required
                >

                @error('location')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>


            {{-- Deskripsi --}}

            <div class="form-group">

                <label for="description">
                    Deskripsi
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    placeholder="Masukkan deskripsi jadwal"
                >{{ old('description', $jadwal->description) }}</textarea>

                @error('description')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>


            {{-- Tombol --}}

            <div class="form-actions">

                <a
                    href="{{ route('jadwal') }}"
                    class="btn-secondary"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn-primary"
                >
                    Update Jadwal
                </button>

            </div>

        </form>

    </div>

</section>

@endsection
```
