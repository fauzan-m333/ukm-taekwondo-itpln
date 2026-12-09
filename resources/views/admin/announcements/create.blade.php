@extends('layouts.admin')

@section('title', 'Tambah Berita')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Tambah Berita</h1>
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
            action="{{ route('admin.announcements.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div>
                <label for="title">
                    Judul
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
                <label for="content">
                    Isi Berita
                </label>

                <textarea
                    id="content"
                    name="content"
                    rows="12"
                    required
                >{{ old('content') }}</textarea>
            </div>

            <div>
                <label for="cover_image">
                    Cover
                </label>

                <input
                    id="cover_image"
                    name="cover_image"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                >
            </div>

            <div>
                <label for="published_at">
                    Waktu Publikasi
                </label>

                <input
                    id="published_at"
                    name="published_at"
                    type="datetime-local"
                    value="{{ old('published_at') }}"
                >
            </div>

            <div>
                <input
                    type="hidden"
                    name="is_published"
                    value="0"
                >

                <label>
                    <input
                        type="checkbox"
                        name="is_published"
                        value="1"
                        @checked(old('is_published') == '1')
                    >

                    Publikasikan berita
                </label>
            </div>

            <button type="submit">
                Simpan
            </button>

        </form>

    </div>

</section>

@endsection
