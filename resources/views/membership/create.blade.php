@extends('layouts.app')

@section('title', 'Pendaftaran Anggota - UKM Taekwondo ITPLN')

@section('content')

<section class="programs-section">

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                PENDAFTARAN
            </span>

            <h1>
                Bergabung dengan UKM Taekwondo ITPLN
            </h1>

            <p>
                Isi formulir berikut untuk mendaftarkan diri
                sebagai calon anggota UKM Taekwondo ITPLN.
            </p>

        </div>


        <div class="card form-card">

            <div class="card-body">

                @if (session('success'))

                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>

                @endif


                @if ($errors->any())

                    <div class="alert alert-danger">

                        <strong>
                            Periksa kembali data berikut:
                        </strong>

                        <ul>

                            @foreach ($errors->all() as $error)

                                <li>
                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                <form
                    action="{{ route('membership.store') }}"
                    method="POST"
                >

                    @csrf


                    <div class="form-group">

                        <label for="full_name">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            value="{{ old('full_name') }}"
                            class="{{ $errors->has('full_name') ? 'input-error' : '' }}"
                            required
                            autocomplete="name"
                            placeholder="Masukkan nama lengkap"
                        >

                        @error('full_name')
                            <span class="form-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="nim">
                            NIM
                        </label>

                        <input
                            type="text"
                            id="nim"
                            name="nim"
                            value="{{ old('nim') }}"
                            class="{{ $errors->has('nim') ? 'input-error' : '' }}"
                            required
                            autocomplete="off"
                            placeholder="Masukkan NIM"
                        >

                        @error('nim')
                            <span class="form-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="{{ $errors->has('email') ? 'input-error' : '' }}"
                            required
                            autocomplete="email"
                            placeholder="nama@email.com"
                        >

                        @error('email')
                            <span class="form-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="phone">
                            Nomor WhatsApp
                        </label>

                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            class="{{ $errors->has('phone') ? 'input-error' : '' }}"
                            required
                            autocomplete="tel"
                            placeholder="Contoh: 081234567890"
                        >

                        @error('phone')
                            <span class="form-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="faculty_program">
                            Fakultas / Program Studi
                        </label>

                        <input
                            type="text"
                            id="faculty_program"
                            name="faculty_program"
                            value="{{ old('faculty_program') }}"
                            class="{{ $errors->has('faculty_program') ? 'input-error' : '' }}"
                            required
                            placeholder="Contoh: Fakultas Telematika Energi / Teknik Informatika"
                        >

                        @error('faculty_program')
                            <span class="form-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="message">
                            Pesan atau Motivasi
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            class="{{ $errors->has('message') ? 'input-error' : '' }}"
                            placeholder="Ceritakan secara singkat alasan Anda ingin bergabung"
                        >{{ old('message') }}</textarea>

                        @error('message')
                            <span class="form-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <div class="form-info">

                        <strong>
                            Informasi Pendaftaran
                        </strong>

                        <p>
                            Setelah formulir dikirim, data pendaftaran
                            akan ditinjau oleh pengurus UKM Taekwondo ITPLN.
                        </p>

                    </div>


                    <div class="form-actions">

                        <button
                            type="submit"
                            class="btn btn-primary btn-block"
                        >
                            Kirim Pendaftaran
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</section>

@endsection