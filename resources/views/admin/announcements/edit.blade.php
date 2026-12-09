@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Edit Berita</h1>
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
                'admin.announcements.update',
                $announcement
            ) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="title">
                    Judul
                </label>

                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old(
                        'title',
                        $announcement->title
                    ) }}"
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
                >{{ old('content', $announcement->content) }}</textarea>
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

            @if ($announcement->cover_image)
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

            <div>
                <label for="published_at">
                    Waktu Publikasi
                </label>

                <input
                    id="published_at"
                    name="published_at"
                    type="datetime-local"
                    value="{{ old(
                        'published_at',
                        $announcement->published_at
                            ? $announcement->published_at->format('Y-m-d\TH:i')
                            : ''
                    ) }}"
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
                        @checked(
                            old(
                                'is_published',
                                $announcement->is_published ? '1' : '0'
                            ) == '1'
                        )
                    >

                    Publikasikan berita
                </label>
            </div>

            <button type="submit">
                Simpan Perubahan
            </button>

        </form>

        <form
            action="{{ route(
                'admin.announcements.destroy',
                $announcement
            ) }}"
            method="POST"
        >
            @csrf
            @method('DELETE')

            <button type="submit">
                Hapus Berita
            </button>
        </form>

    </div>

</section>

@endsection
