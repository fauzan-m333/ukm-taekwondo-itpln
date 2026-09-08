@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')

<section class="schedule-form-page">

    <div class="schedule-form-header">

        <p class="section-subtitle">
            JADWAL
        </p>

        <h1>
            Tambah Jadwal
        </h1>

        <p>
            Tambahkan jadwal latihan atau kegiatan UKM Taekwondo ITPLN.
        </p>

    </div>


    <div class="schedule-form-container">

        @if ($errors->any())

            <div class="form-error">

                <strong>
                    Terdapat kesalahan:
                </strong>

                <ul>

                    @foreach ($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <form
            action="{{ route('jadwal.store') }}"
            method="POST"
            class="schedule-form"
        >

            @csrf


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

                    <option value="Senin" {{ old('day') == 'Senin' ? 'selected' : '' }}>
                        Senin
                    </option>

                    <option value="Selasa" {{ old('day') == 'Selasa' ? 'selected' : '' }}>
                        Selasa
                    </option>

                    <option value="Rabu" {{ old('day') == 'Rabu' ? 'selected' : '' }}>
                        Rabu
                    </option>

                    <option value="Kamis" {{ old('day') == 'Kamis' ? 'selected' : '' }}>
                        Kamis
                    </option>

                    <option value="Jumat" {{ old('day') == 'Jumat' ? 'selected' : '' }}>
                        Jumat
                    </option>

                    <option value="Sabtu" {{ old('day') == 'Sabtu' ? 'selected' : '' }}>
                        Sabtu
                    </option>

                    <option value="Minggu" {{ old('day') == 'Minggu' ? 'selected' : '' }}>
                        Minggu
                    </option>

                </select>

            </div>


            <div class="schedule-time-grid">

                <div class="form-group">

                    <label for="start_time">
                        Jam Mulai
                    </label>

                    <input
                        type="time"
                        id="start_time"
                        name="start_time"
                        value="{{ old('start_time') }}"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="end_time">
                        Jam Selesai
                    </label>

                    <input
                        type="time"
                        id="end_time"
                        name="end_time"
                        value="{{ old('end_time') }}"
                        required
                    >

                </div>

            </div>


            <div class="form-group">

                <label for="activity">
                    Kegiatan
                </label>

                <input
                    type="text"
                    id="activity"
                    name="activity"
                    value="{{ old('activity') }}"
                    placeholder="Contoh: Latihan Rutin"
                    required
                >

            </div>


            <div class="form-group">

                <label for="location">
                    Lokasi
                </label>

                <input
                    type="text"
                    id="location"
                    name="location"
                    value="{{ old('location') }}"
                    placeholder="Contoh: Lapangan ITPLN"
                    required
                >

            </div>


            <div class="form-group">

                <label for="description">
                    Deskripsi
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="5"
                    placeholder="Masukkan deskripsi jadwal"
                >{{ old('description') }}</textarea>

            </div>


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
                    Simpan Jadwal
                </button>

            </div>

        </form>

    </div>

</section>

@endsection```blade
@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')

<section class="schedule-form-page">

    <div class="schedule-form-header">

        <p class="section-subtitle">
            JADWAL
        </p>

        <h1>
            Tambah Jadwal
        </h1>

        <p>
            Tambahkan jadwal latihan atau kegiatan UKM Taekwondo ITPLN.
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
            action="{{ route('jadwal.store') }}"
            method="POST"
            class="schedule-form"
        >

            @csrf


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

                    <option value="Senin" {{ old('day') == 'Senin' ? 'selected' : '' }}>
                        Senin
                    </option>

                    <option value="Selasa" {{ old('day') == 'Selasa' ? 'selected' : '' }}>
                        Selasa
                    </option>

                    <option value="Rabu" {{ old('day') == 'Rabu' ? 'selected' : '' }}>
                        Rabu
                    </option>

                    <option value="Kamis" {{ old('day') == 'Kamis' ? 'selected' : '' }}>
                        Kamis
                    </option>

                    <option value="Jumat" {{ old('day') == 'Jumat' ? 'selected' : '' }}>
                        Jumat
                    </option>

                    <option value="Sabtu" {{ old('day') == 'Sabtu' ? 'selected' : '' }}>
                        Sabtu
                    </option>

                    <option value="Minggu" {{ old('day') == 'Minggu' ? 'selected' : '' }}>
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
                        value="{{ old('start_time') }}"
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
                        value="{{ old('end_time') }}"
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
                    value="{{ old('activity') }}"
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
                    value="{{ old('location') }}"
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
                >{{ old('description') }}</textarea>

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
                    Simpan Jadwal
                </button>

            </div>

        </form>

    </div>

</section>

@endsection
```
