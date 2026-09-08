```blade
@extends('layouts.app')

@section('title', 'Kegiatan')

@section('content')

<section class="activities-page">

    <div class="activities-page-header">

        <p class="section-subtitle">
            KEGIATAN
        </p>

        <h1>
            Kegiatan UKM Taekwondo ITPLN
        </h1>

        <p>
            Informasi latihan, kompetisi, dan kegiatan UKM Taekwondo ITPLN.
        </p>

    </div>


    <div class="activities-page-container">

        @if (session('success'))

            <div class="success-message">
                {{ session('success') }}
            </div>

        @endif


        <div class="activities-page-toolbar">

            <div>
                <strong>
                    {{ $activities->count() }}
                </strong>

                Kegiatan Terdaftar
            </div>


            {{-- Tombol tambah hanya untuk admin --}}

            @auth

                @if (auth()->user()->role === 'admin')

                    <a
                        href="{{ route('kegiatan.create') }}"
                        class="btn-primary"
                    >
                        + Tambah Kegiatan
                    </a>

                @endif

            @endauth

        </div>


        @if ($activities->count())

            <div class="activities-table-wrapper">

                <table class="activities-table">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Nama Kegiatan</th>

                            <th>Kategori</th>

                            <th>Deskripsi</th>

                            <th>Tanggal</th>

                            <th>Lokasi</th>


                            {{-- Kolom aksi hanya untuk admin --}}

                            @auth

                                @if (auth()->user()->role === 'admin')

                                    <th>Aksi</th>

                                @endif

                            @endauth

                        </tr>

                    </thead>


                    <tbody>

                        @foreach ($activities as $activity)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $activity->title }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $activity->category }}
                                </td>

                                <td>
                                    {{ $activity->description ?? '-' }}
                                </td>

                                <td>
                                    {{ $activity->activity_date?->format('d M Y') ?? '-' }}
                                </td>

                                <td>
                                    {{ $activity->location }}
                                </td>


                                {{-- Aksi hanya untuk admin --}}

                                @auth

                                    @if (auth()->user()->role === 'admin')

                                        <td>

                                            <div class="activity-actions">

                                                <a
                                                    href="{{ route('kegiatan.edit', $activity) }}"
                                                    class="btn-edit"
                                                >
                                                    Edit
                                                </a>


                                                <form
                                                    action="{{ route('kegiatan.destroy', $activity) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')"
                                                >

                                                    @csrf

                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="btn-delete"
                                                    >
                                                        Hapus
                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    @endif

                                @endauth

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty-activities">

                <div class="empty-icon">
                    🥋
                </div>

                <h2>
                    Belum ada kegiatan
                </h2>

                <p>
                    Belum ada data kegiatan yang terdaftar.
                </p>


                {{-- Tombol tambah hanya untuk admin --}}

                @auth

                    @if (auth()->user()->role === 'admin')

                        <a
                            href="{{ route('kegiatan.create') }}"
                            class="btn-primary"
                        >
                            Tambah Kegiatan
                        </a>

                    @endif

                @endauth

            </div>

        @endif

    </div>

</section>

@endsection
```
