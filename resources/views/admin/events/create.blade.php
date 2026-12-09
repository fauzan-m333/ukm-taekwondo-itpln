@extends('layouts.admin')

@section('title', 'Tambah Kegiatan')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Tambah Kegiatan</h1>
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
            action="{{ route('admin.events.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div>
                <label for="title">
                    Judul Kegiatan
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
                <label for="location">
                    Lokasi
                </label>

                <input
                    id="location"
                    name="location"
                    type="text"
                    value="{{ old('location') }}"
                >
            </div>

            <div>
                <label for="date_start">
                    Waktu Mulai
                </label>

                <input
                    id="date_start"
                    name="date_start"
                    type="datetime-local"
                    value="{{ old('date_start') }}"
                    required
                >
            </div>

            <div>
                <label for="date_end">
                    Waktu Selesai
                </label>

                <input
                    id="date_end"
                    name="date_end"
                    type="datetime-local"
                    value="{{ old('date_end') }}"
                    required
                >
            </div>

            <div>
                <label for="banner_image">
                    Banner
                </label>

                <input
                    id="banner_image"
                    name="banner_image"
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
