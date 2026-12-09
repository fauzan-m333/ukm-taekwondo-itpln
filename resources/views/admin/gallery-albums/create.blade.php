@extends('layouts.admin')

@section('title', 'Tambah Album Galeri')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>

        <h1>Tambah Album Galeri</h1>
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
            action="{{ route('admin.gallery-albums.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div>
                <label for="title">
                    Judul Album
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
                <label for="event_id">
                    Kegiatan
                </label>

                <select
                    id="event_id"
                    name="event_id"
                >
                    <option value="">
                        Tidak terkait kegiatan
                    </option>

                    @foreach ($events as $event)
                        <option
                            value="{{ $event->id }}"
                            @selected(
                                old('event_id') == $event->id
                            )
                        >
                            {{ $event->title }}
                        </option>
                    @endforeach
                </select>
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
                <label for="cover_image">
                    Cover Album
                </label>

                <input
                    id="cover_image"
                    name="cover_image"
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
