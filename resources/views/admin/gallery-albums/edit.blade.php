@extends('layouts.admin')

@section('title', 'Edit Album Galeri')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>

        <h1>Edit Album Galeri</h1>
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
                'admin.gallery-albums.update',
                $galleryAlbum
            ) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="title">
                    Judul Album
                </label>

                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old(
                        'title',
                        $galleryAlbum->title
                    ) }}"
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
                                old(
                                    'event_id',
                                    $galleryAlbum->event_id
                                ) == $event->id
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
                >{{ old(
                    'description',
                    $galleryAlbum->description
                ) }}</textarea>
            </div>

            <div>
                <label for="cover_image">
                    Ganti Cover
                </label>

                <input
                    id="cover_image"
                    name="cover_image"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                >
            </div>

            @if ($galleryAlbum->cover_image)
                <div>
                    <label>
                        <input
                            type="checkbox"
                            name="remove_cover"
                            value="1"
                        >

                        Hapus cover lama
                    </label>
                </div>
            @endif

            <button type="submit">
                Simpan Perubahan
            </button>
        </form>

        <hr>

        <h2>Tambah Media</h2>

        <form
            action="{{ route(
                'admin.gallery-media.store',
                $galleryAlbum
            ) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div>
                <label for="image">
                    Gambar
                </label>

                <input
                    id="image"
                    name="image"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                    required
                >
            </div>

            <div>
                <label for="caption">
                    Caption
                </label>

                <input
                    id="caption"
                    name="caption"
                    type="text"
                >
            </div>

            <div>
                <label for="sort_order">
                    Urutan
                </label>

                <input
                    id="sort_order"
                    name="sort_order"
                    type="number"
                    min="0"
                    value="0"
                >
            </div>

            <button type="submit">
                Tambah Media
            </button>
        </form>

        <hr>

        <h2>Media Album</h2>

        @forelse ($galleryAlbum->media as $media)

            <div class="admin-list-item">

                <div>
                    <strong>
                        {{ $media->caption ?? 'Tanpa caption' }}
                    </strong>

                    <div>
                        Urutan:
                        {{ $media->sort_order }}
                    </div>

                    <div>
                        File:
                        {{ $media->file_path }}
                    </div>
                </div>

                <form
                    action="{{ route(
                        'admin.gallery-media.update',
                        [
                            $galleryAlbum,
                            $media,
                        ]
                    ) }}"
                    method="POST"
                >
                    @csrf
                    @method('PUT')

                    <input
                        name="caption"
                        type="text"
                        value="{{ $media->caption }}"
                        placeholder="Caption"
                    >

                    <input
                        name="sort_order"
                        type="number"
                        min="0"
                        value="{{ $media->sort_order }}"
                    >

                    <button type="submit">
                        Perbarui Media
                    </button>
                </form>

                <form
                    action="{{ route(
                        'admin.gallery-media.destroy',
                        [
                            $galleryAlbum,
                            $media,
                        ]
                    ) }}"
                    method="POST"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit">
                        Hapus Media
                    </button>
                </form>

            </div>

        @empty

            <p>
                Album belum memiliki media.
            </p>

        @endforelse

        <hr>

        <form
            action="{{ route(
                'admin.gallery-albums.destroy',
                $galleryAlbum
            ) }}"
            method="POST"
        >
            @csrf
            @method('DELETE')

            <button type="submit">
                Hapus Album
            </button>
        </form>

    </div>

</section>

@endsection
