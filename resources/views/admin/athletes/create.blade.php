@extends('layouts.admin')

@section('title', 'Tambah Atlet')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Tambah Atlet</h1>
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
            action="{{ route('admin.athletes.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div>
                <label for="name">Nama Atlet</label>

                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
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
                    value="{{ old('belt_level') }}"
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
                    <option value="">Tidak ditentukan</option>

                    <option
                        value="L"
                        @selected(old('gender') === 'L')
                    >
                        Laki-laki
                    </option>

                    <option
                        value="P"
                        @selected(old('gender') === 'P')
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
                    value="{{ old('join_date') }}"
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
                    <option value="active">
                        Aktif
                    </option>

                    <option value="inactive">
                        Tidak Aktif
                    </option>

                    <option value="alumni">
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
                >{{ old('bio') }}</textarea>
            </div>

            <div>
                <label for="photo">
                    Foto Atlet
                </label>

                <input
                    id="photo"
                    name="photo"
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
