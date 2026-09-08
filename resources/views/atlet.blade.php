```blade
@extends('layouts.app')

@section('title', 'Data Atlet')

@section('content')

<section class="athletes-page">

    <div class="athletes-page-header">

        <p class="section-subtitle">
            DATA ATLET
        </p>

        <h1>
            Atlet UKM Taekwondo ITPLN
        </h1>

        <p>
            Daftar atlet dan anggota UKM Taekwondo ITPLN.
        </p>

    </div>


    <div class="athletes-page-container">

        @if (session('success'))

            <div class="success-message">
                {{ session('success') }}
            </div>

        @endif


        <div class="athletes-page-toolbar">

            <div>
                <strong>
                    {{ $athletes->count() }}
                </strong>

                Atlet Terdaftar
            </div>


            {{-- Tombol tambah hanya untuk admin --}}

            @auth

                @if (auth()->user()->role === 'admin')

                    <a
                        href="{{ route('atlet.create') }}"
                        class="btn-primary"
                    >
                        + Tambah Atlet
                    </a>

                @endif

            @endauth

        </div>


        @if ($athletes->count())

            <div class="athletes-table-wrapper">

                <table class="athletes-table">

                    <thead>

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                Nama
                            </th>

                            <th>
                                NIM
                            </th>

                            <th>
                                Gender
                            </th>

                            <th>
                                Kategori
                            </th>

                            <th>
                                Kelas
                            </th>

                            <th>
                                Prestasi
                            </th>


                            {{-- Kolom aksi hanya untuk admin --}}

                            @auth

                                @if (auth()->user()->role === 'admin')

                                    <th>
                                        Aksi
                                    </th>

                                @endif

                            @endauth

                        </tr>

                    </thead>


                    <tbody>

                        @foreach ($athletes as $athlete)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $athlete->name }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $athlete->nim ?? '-' }}
                                </td>

                                <td>
                                    {{ $athlete->gender ?? '-' }}
                                </td>

                                <td>
                                    {{ $athlete->category ?? '-' }}
                                </td>

                                <td>
                                    {{ $athlete->weight_class ?? '-' }}
                                </td>

                                <td>
                                    {{ $athlete->achievement ?? '-' }}
                                </td>


                                {{-- Aksi hanya untuk admin --}}

                                @auth

                                    @if (auth()->user()->role === 'admin')

                                        <td>

                                            <div class="athlete-actions">

                                                <a
                                                    href="{{ route('atlet.edit', $athlete) }}"
                                                    class="btn-edit"
                                                >
                                                    Edit
                                                </a>


                                                <form
                                                    action="{{ route('atlet.destroy', $athlete) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus atlet ini?')"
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

            <div class="empty-athletes">

                <div class="empty-icon">
                    🥋
                </div>

                <h2>
                    Belum ada atlet
                </h2>

                <p>
                    Belum ada data atlet yang terdaftar.
                </p>


                {{-- Tombol tambah hanya untuk admin --}}

                @auth

                    @if (auth()->user()->role === 'admin')

                        <a
                            href="{{ route('atlet.create') }}"
                            class="btn-primary"
                        >
                            Tambah Atlet
                        </a>

                    @endif

                @endauth

            </div>

        @endif

    </div>

</section>

@endsection
```
