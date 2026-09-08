```blade
@extends('layouts.app')

@section('title', 'Edit Kegiatan')

@section('content')

<section class="activity-form-page">

    <div class="activity-form-header">

        <p class="section-subtitle">
            KEGIATAN
        </p>

        <h1>
            Edit Kegiatan
        </h1>

        <p>
            Perbarui informasi kegiatan UKM Taekwondo ITPLN.
        </p>

    </div>


    <div class="activity-form-container">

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
            action="{{ route('kegiatan.update', ['activity' => $activity->id]) }}"
            method="POST"
            class="activity-form"
        >

            @csrf
            @method('PUT')


            {{-- Nama Kegiatan --}}

            <div class="form-group">

                <label for="title">
                    Nama Kegiatan
                </label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $activity->title) }}"
                    placeholder="Contoh: Latihan Rutin"
                    required
                >

                @error('title')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>


            {{-- Kategori --}}

            <div class="form-group">

                <label for="category">
                    Kategori
                </label>

                <select
                    id="category"
                    name="category"
                    required
                >

                    <option value="">
                        Pilih kategori
                    </option>

                    <option
                        value="Latihan"
                        {{ old('category', $activity->category) == 'Latihan' ? 'selected' : '' }}
                    >
                        Latihan
                    </option>

                    <option
                        value="Kompetisi"
                        {{ old('category', $activity->category) == 'Kompetisi' ? 'selected' : '' }}
                    >
                        Kompetisi
                    </option>

                    <option
                        value="Organisasi"
                        {{ old('category', $activity->category) == 'Organisasi' ? 'selected' : '' }}
                    >
                        Organisasi
                    </option>

                    <option
                        value="Seminar"
                        {{ old('category', $activity->category) == 'Seminar' ? 'selected' : '' }}
                    >
                        Seminar
                    </option>

                    <option
                        value="Lainnya"
                        {{ old('category', $activity->category) == 'Lainnya' ? 'selected' : '' }}
                    >
                        Lainnya
                    </option>

                </select>

                @error('category')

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
                    placeholder="Masukkan deskripsi kegiatan"
                >{{ old('description', $activity->description) }}</textarea>

                @error('description')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>


            {{-- Tanggal --}}

            <div class="form-group">

                <label for="activity_date">
                    Tanggal Kegiatan
                </label>

                <input
                    type="date"
                    id="activity_date"
                    name="activity_date"
                    value="{{ old('activity_date', $activity->activity_date?->format('Y-m-d')) }}"
                    required
                >

                @error('activity_date')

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
                    value="{{ old('location', $activity->location) }}"
                    placeholder="Contoh: Lapangan ITPLN"
                    required
                >

                @error('location')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>


            {{-- Tombol --}}

            <div class="form-actions">

                <a
                    href="{{ route('kegiatan') }}"
                    class="btn-secondary"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn-primary"
                >
                    Update Kegiatan
                </button>

            </div>

        </form>

    </div>

</section>

@endsection
```
