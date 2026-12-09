@extends('layouts.admin')

@section('title', 'Edit Atlet')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Edit Atlet</h1>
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
                'admin.athletes.update',
                $athlete
            ) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="name">Nama Atlet</label>

                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old(
                        'name',
                        $athlete->name
                    ) }}"
                    required
                >
            </div>

            <div>
                <label for="belt_level">
                    Tingkat Sabuk
                </label>

                <input
                    id="belt_level"
                    name="belt_level"
                    type="text"
                    value="{{ old(
                        'belt_level',
                        $athlete->belt_level
                    ) }}"
                >
            </div>

            <div>
                <label for="gender">
                    Jenis Kelamin
                </label>

                <select
                    id="gender"
                    name="gender"
                >
                    <option value="">
                        Tidak ditentukan
                    </option>

                    <option
                        value="L"
                        @selected(
                            old(
                                'gender',
                                $athlete->gender
                            ) === 'L'
                        )
                    >
                        Laki-laki
                    </option>

                    <option
                        value="P"
                        @selected(
                            old(
                                'gender',
                                $athlete->gender
                            ) === 'P'
                        )
                    >
                        Perempuan
                    </option>
                </select>
            </div>

            <div>
                <label for="join_date">
                    Tanggal Bergabung
                </label>

                <input
                    id="join_date"
                    name="join_date"
                    type="date"
                    value="{{ old(
                        'join_date',
                        $athlete->join_date
                            ? $athlete->join_date->format('Y-m-d')
                            : ''
                    ) }}"
                >
            </div>

            <div>
                <label for="status">
                    Status
                </label>

                <select
                    id="status"
                    name="status"
                    required
                >
                    <option
                        value="active"
                        @selected(
                            old(
                                'status',
                                $athlete->status
                            ) === 'active'
                        )
                    >
                        Aktif
                    </option>

                    <option
                        value="inactive"
                        @selected(
                            old(
                                'status',
                                $athlete->status
                            ) === 'inactive'
                        )
                    >
                        Tidak Aktif
                    </option>

                    <option
                        value="alumni"
                        @selected(
                            old(
                                'status',
                                $athlete->status
                            ) === 'alumni'
                        )
                    >
                        Alumni
                    </option>
                </select>
            </div>

            <div>
                <label for="bio">
                    Biodata
                </label>

                <textarea
                    id="bio"
                    name="bio"
                    rows="6"
                >{{ old('bio', $athlete->bio) }}</textarea>
            </div>

            <div>
                <label for="photo">
                    Ganti Foto
                </label>

                <input
                    id="photo"
                    name="photo"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                >
            </div>

            @if ($athlete->photo)
                <div>
                    <label>
                        <input
                            type="checkbox"
                            name="remove_photo"
                            value="1"
                        >

                        Hapus foto lama
                    </label>
                </div>
            @endif

            <button type="submit">
                Simpan Perubahan
            </button>

        </form>

        <form
            action="{{ route(
                'admin.athletes.destroy',
                $athlete
            ) }}"
            method="POST"
        >
            @csrf
            @method('DELETE')

            <button type="submit">
                Hapus Atlet
            </button>
        </form>

    </div>

</section>

@endsection
