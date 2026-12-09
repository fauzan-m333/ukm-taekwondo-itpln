@extends('layouts.admin')

@section('title', 'Tambah Prestasi')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Tambah Prestasi</h1>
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
            action="{{ route('admin.achievements.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div>
                <label for="type">
                    Jenis Prestasi
                </label>

                <select
                    id="type"
                    name="type"
                    required
                >
                    <option value="">Pilih jenis</option>

                    <option
                        value="individual"
                        @selected(old('type') === 'individual')
                    >
                        Individu
                    </option>

                    <option
                        value="team"
                        @selected(old('type') === 'team')
                    >
                        Tim
                    </option>
                </select>
            </div>

            <div>
                <label for="athlete_id">
                    Atlet
                </label>

                <select
                    id="athlete_id"
                    name="athlete_id"
                >
                    <option value="">
                        Tidak ada / prestasi tim
                    </option>

                    @foreach ($athletes as $athlete)
                        <option
                            value="{{ $athlete->id }}"
                            @selected(
                                old('athlete_id') == $athlete->id
                            )
                        >
                            {{ $athlete->name }}
                        </option>
                    @endforeach
                </select>

                <small>
                    Wajib untuk prestasi individu dan harus kosong untuk prestasi tim.
                </small>
            </div>

            <div>
                <label for="title">
                    Judul Prestasi
                </label>

                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title') }}"
                    required
                >
            </div>

            <div>
                <label for="level">
                    Tingkat
                </label>

                <select
                    id="level"
                    name="level"
                    required
                >
                    <option value="">Pilih tingkat</option>

                    @foreach ($levels as $value => $label)
                        <option
                            value="{{ $value }}"
                            @selected(old('level') === $value)
                        >
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="category">
                    Kategori
                </label>

                <input
                    id="category"
                    name="category"
                    type="text"
                    value="{{ old('category') }}"
                >
            </div>

            <div>
                <label for="year">
                    Tahun
                </label>

                <input
                    id="year"
                    name="year"
                    type="number"
                    min="1900"
                    max="{{ now()->year }}"
                    value="{{ old('year', now()->year) }}"
                    required
                >
            </div>

            <div>
                <label for="description">
                    Deskripsi
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="6"
                >{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="image">
                    Gambar Prestasi
                </label>

                <input
                    id="image"
                    name="image"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                >
            </div>

            <button type="submit">
                Simpan
            </button>

        </form>

    </div>

</section>

@endsection
