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


        <div
            class="card"
            style="
                max-width: 820px;
                margin: 0 auto;
            "
        >

            <div class="card-body">

                @if (session('success'))

                    <div
                        style="
                            padding: 16px;
                            margin-bottom: 24px;
                            border: 1px solid #16a34a;
                            border-radius: 8px;
                        "
                    >
                        {{ session('success') }}
                    </div>

                @endif


                @if ($errors->any())

                    <div
                        style="
                            padding: 16px;
                            margin-bottom: 24px;
                            border: 1px solid #dc2626;
                            border-radius: 8px;
                        "
                    >

                        <strong>
                            Periksa kembali data berikut:
                        </strong>

                        <ul style="margin-top: 10px;">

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


                    <div style="margin-bottom: 20px;">

                        <label
                            for="full_name"
                            style="
                                display: block;
                                margin-bottom: 8px;
                                font-weight: 600;
                            "
                        >
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            value="{{ old('full_name') }}"
                            required
                            autocomplete="name"
                            placeholder="Masukkan nama lengkap"
                            style="
                                width: 100%;
                                padding: 12px 14px;
                                border: 1px solid #d1d5db;
                                border-radius: 8px;
                            "
                        >

                        @error('full_name')
                            <small style="color: #dc2626;">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    <div style="margin-bottom: 20px;">

                        <label
                            for="nim"
                            style="
                                display: block;
                                margin-bottom: 8px;
                                font-weight: 600;
                            "
                        >
                            NIM
                        </label>

                        <input
                            type="text"
                            id="nim"
                            name="nim"
                            value="{{ old('nim') }}"
                            required
                            autocomplete="off"
                            placeholder="Masukkan NIM"
                            style="
                                width: 100%;
                                padding: 12px 14px;
                                border: 1px solid #d1d5db;
                                border-radius: 8px;
                            "
                        >

                        @error('nim')
                            <small style="color: #dc2626;">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    <div style="margin-bottom: 20px;">

                        <label
                            for="email"
                            style="
                                display: block;
                                margin-bottom: 8px;
                                font-weight: 600;
                            "
                        >
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            placeholder="nama@email.com"
                            style="
                                width: 100%;
                                padding: 12px 14px;
                                border: 1px solid #d1d5db;
                                border-radius: 8px;
                            "
                        >

                        @error('email')
                            <small style="color: #dc2626;">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    <div style="margin-bottom: 20px;">

                        <label
                            for="phone"
                            style="
                                display: block;
                                margin-bottom: 8px;
                                font-weight: 600;
                            "
                        >
                            Nomor WhatsApp
                        </label>

                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            required
                            autocomplete="tel"
                            placeholder="Contoh: 081234567890"
                            style="
                                width: 100%;
                                padding: 12px 14px;
                                border: 1px solid #d1d5db;
                                border-radius: 8px;
                            "
                        >

                        @error('phone')
                            <small style="color: #dc2626;">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    <div style="margin-bottom: 20px;">

                        <label
                            for="faculty_program"
                            style="
                                display: block;
                                margin-bottom: 8px;
                                font-weight: 600;
                            "
                        >
                            Fakultas / Program Studi
                        </label>

                        <input
                            type="text"
                            id="faculty_program"
                            name="faculty_program"
                            value="{{ old('faculty_program') }}"
                            required
                            placeholder="Contoh: Fakultas Telematika Energi / Teknik Informatika"
                            style="
                                width: 100%;
                                padding: 12px 14px;
                                border: 1px solid #d1d5db;
                                border-radius: 8px;
                            "
                        >

                        @error('faculty_program')
                            <small style="color: #dc2626;">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    <div style="margin-bottom: 25px;">

                        <label
                            for="message"
                            style="
                                display: block;
                                margin-bottom: 8px;
                                font-weight: 600;
                            "
                        >
                            Pesan atau Motivasi
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            placeholder="Ceritakan secara singkat alasan Anda ingin bergabung"
                            style="
                                width: 100%;
                                padding: 12px 14px;
                                border: 1px solid #d1d5db;
                                border-radius: 8px;
                                resize: vertical;
                            "
                        >{{ old('message') }}</textarea>

                        @error('message')
                            <small style="color: #dc2626;">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>


                    <div
                        style="
                            padding: 16px;
                            margin-bottom: 25px;
                            background: #f8fafc;
                            border-radius: 8px;
                        "
                    >

                        <strong>
                            Informasi:
                        </strong>

                        <p style="margin-top: 8px; margin-bottom: 0;">
                            Setelah formulir dikirim, data pendaftaran
                            akan ditinjau oleh pengurus UKM Taekwondo ITPLN.
                        </p>

                    </div>


                    <button
                        type="submit"
                        class="btn btn-primary"
                        style="width: 100%;"
                    >
                        Kirim Pendaftaran
                    </button>

                </form>

            </div>

        </div>

    </div>

</section>

@endsection