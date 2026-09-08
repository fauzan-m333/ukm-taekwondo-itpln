```blade
@extends('layouts.app')

@section('title', 'Tambah Atlet')

@section('content')

<section class="athlete-form-page">

    <div class="athlete-form-header">

        <p class="section-subtitle">
            DATA ATLET
        </p>

        <h1>
            Tambah Atlet
        </h1>

        <p>
            Tambahkan data anggota atau atlet UKM Taekwondo ITPLN.
        </p>

    </div>


    <div class="athlete-form-container">

        @if ($errors->any())

            <div class="form-error">

                <strong>
                    Terdapat kesalahan pada data yang dimasukkan.
                </strong>

                <p>
                    Silakan periksa kembali form di bawah.
                </p>

            </div>

        @endif


        <form
            action="{{ route('atlet.store') }}"
            method="POST"
            class="athlete-form"
        >

            @csrf


            {{-- Nama --}}

            <div class="form-group">

                <label for="name">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >

                @error('name')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>


            {{-- NIM --}}

            <div class="form-group">

                <label for="nim">
                    NIM
                </label>

                <input
                    type="text"
                    id="nim"
                    name="nim"
                    value="{{ old('nim') }}"
                    placeholder="Masukkan NIM"
                >

                @error('nim')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>


            {{-- Jenis Kelamin --}}

            <div class="form-group">

                <label for="gender">
                    Jenis Kelamin
                </label>

                <select
                    id="gender"
                    name="gender"
                >

                    <option value="">
                        Pilih jenis kelamin
                    </option>

                    <option
                        value="Putra"
                        {{ old('gender') == 'Putra' ? 'selected' : '' }}
                    >
                        Putra
                    </option>

                    <option
                        value="Putri"
                        {{ old('gender') == 'Putri' ? 'selected' : '' }}
                    >
                        Putri
                    </option>

                </select>

                @error('gender')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>


            {{-- Kategori --}}

            <div class="form-group">

                <label for="category">
                    Kategori
                </label>

                <select
                    id="category"
                    name="category"
                >

                    <option value="">
                        Pilih kategori
                    </option>

                    <option
                        value="Kyorugi"
                        {{ old('category') == 'Kyorugi' ? 'selected' : '' }}
                    >
                        Kyorugi
                    </option>

                    <option
                        value="Poomsae"
                        {{ old('category') == 'Poomsae' ? 'selected' : '' }}
                    >
                        Poomsae
                    </option>

                </select>

                @error('category')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>


            {{-- Kelas Berat --}}

            <div class="form-group">

                <label for="weight_class">
                    Kelas Berat
                </label>

                <input
                    type="text"
                    id="weight_class"
                    name="weight_class"
                    value="{{ old('weight_class') }}"
                    placeholder="Contoh: -68 Kg"
                >

                @error('weight_class')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>


            {{-- Prestasi --}}

            <div class="form-group">

                <label for="achievement">
                    Prestasi
                </label>

                <textarea
                    id="achievement"
                    name="achievement"
                    rows="4"
                    placeholder="Masukkan prestasi atlet"
                >{{ old('achievement') }}</textarea>

                @error('achievement')

                    <small class="field-error">
                        {{ $message }}
                    </small>

                @enderror

            </div>


            {{-- Tombol --}}

            <div class="form-actions">

                <a
                    href="{{ route('atlet') }}"
                    class="btn-secondary"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn-primary"
                >
                    Simpan Atlet
                </button>

            </div>

        </form>

    </div>

</section>

@endsection
```
