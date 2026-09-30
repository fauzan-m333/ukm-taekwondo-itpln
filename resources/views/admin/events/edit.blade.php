@extends('layouts.admin')

@section('title', 'Edit Kegiatan')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Edit Kegiatan</h1>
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

        <p>
            Status saat ini:
            <strong>
                {{ ucfirst($event->status) }}
            </strong>
        </p>

        <form
            action="{{ route(
                'admin.events.update',
                $event
            ) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="title">
                    Judul Kegiatan
                </label>

                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old(
                        'title',
                        $event->title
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
                >{{ old('description', $event->description) }}</textarea>
            </div>

            <div>
                <label for="location">
                    Lokasi
                </label>

                <input
                    id="location"
                    name="location"
                    type="text"
                    value="{{ old(
                        'location',
                        $event->location
                    ) }}"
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
                    value="{{ old(
                        'date_start',
                        $event->date_start->format('Y-m-d\TH:i')
                    ) }}"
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
                    value="{{ old(
                        'date_end',
                        $event->date_end->format('Y-m-d\TH:i')
                    ) }}"
                    required
                >
            </div>

            <div>
                <label for="banner_image">
                    Ganti Banner
                </label>

                <input
                    id="banner_image"
                    name="banner_image"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                >
            </div>

            @if ($event->banner_image)
                <div>
                    <label>
                        <input
                            type="checkbox"
                            name="remove_banner"
                            value="1"
                        >

                        Hapus banner lama
                    </label>
                </div>
            @endif

            <button type="submit">
                Simpan Perubahan
            </button>

        </form>

        <hr>

        @if ($event->cancelled_at === null)

            <form
                action="{{ route(
                    'admin.events.cancel',
                    $event
                ) }}"
                method="POST"
            >
                @csrf
                @method('PATCH')

                <button type="submit">
                    Batalkan Kegiatan
                </button>
            </form>

        @else

            <form
                action="{{ route(
                    'admin.events.restore',
                    $event
                ) }}"
                method="POST"
            >
                @csrf
                @method('PATCH')

                <button type="submit">
                    Aktifkan Kembali Kegiatan
                </button>
            </form>

        @endif

        <form
            action="{{ route(
                'admin.events.destroy',
                $event
            ) }}"
            method="POST"
        >
            @csrf
            @method('DELETE')

            <button type="submit">
                Hapus Kegiatan
            </button>
        </form>

    </div>

</section>

@endsection
