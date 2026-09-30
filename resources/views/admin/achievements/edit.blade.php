@extends('layouts.admin')

@section('title', 'Edit Prestasi')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Edit Prestasi</h1>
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
                'admin.achievements.update',
                $achievement
            ) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="type">
                    Jenis Prestasi
                </label>

                <select
                    id="type"
                    name="type"
                    required
                >
                    <option
                        value="individual"
                        @selected(
                            old(
                                'type',
                                $achievement->type
                            ) === 'individual'
                        )
                    >
                        Individu
                    </option>

                    <option
                        value="team"
                        @selected(
                            old(
                                'type',
                                $achievement->type
                            ) === 'team'
                        )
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
                                old(
                                    'athlete_id',
                                    $achievement->athlete_id
                                ) == $athlete->id
                            )
                        >
                            {{ $athlete->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="title">
                    Judul Prestasi
                </label>

                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old(
                        'title',
                        $achievement->title
                    ) }}"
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
                    @foreach ($levels as $value => $label)
                        <option
                            value="{{ $value }}"
                            @selected(
                                old(
                                    'level',
                                    $achievement->level
                                ) === $value
                            )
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
                    value="{{ old(
                        'category',
                        $achievement->category
                    ) }}"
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
                    value="{{ old(
                        'year',
                        $achievement->year
                    ) }}"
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
                >{{ old('description', $achievement->description) }}</textarea>
            </div>

            <div>
                <label for="image">
                    Ganti Gambar
                </label>

                <input
                    id="image"
                    name="image"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                >
            </div>

            @if ($achievement->image)
                <div>
                    <label>
                        <input
                            type="checkbox"
                            name="remove_image"
                            value="1"
                        >

                        Hapus gambar lama
                    </label>
                </div>
            @endif

            <button type="submit">
                Simpan Perubahan
            </button>

        </form>

        <form
            action="{{ route(
                'admin.achievements.destroy',
                $achievement
            ) }}"
            method="POST"
        >
            @csrf
            @method('DELETE')

            <button type="submit">
                Hapus Prestasi
            </button>
        </form>

    </div>

</section>

@endsection
