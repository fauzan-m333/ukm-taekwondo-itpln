@extends('layouts.admin')

@section('title', 'Tambah Anggota')

@section('content')

    <section class="admin-page">

        <div class="admin-header">
            <p class="section-subtitle">
                ADMIN AREA
            </p>

            <h1>
                Tambah Anggota
            </h1>

            <p>
                Tambahkan anggota resmi UKM Taekwondo ITPLN.
            </p>
        </div>

        <div class="admin-container">

            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error-message">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif


            @if ($registration)

                <div class="admin-member-source">

                    <div class="admin-member-source-badge">
                        ✓
                    </div>

                    <div>
                        <span class="admin-member-source-label">
                            DATA TERVERIFIKASI
                        </span>

                        <h2>
                            Data Pendaftaran Ditemukan
                        </h2>

                        <p>
                            Nama, NIM, email, nomor WhatsApp,
                            dan Fakultas / Program Studi telah
                            diambil otomatis dari pendaftaran
                            yang sudah disetujui.
                        </p>

                        <p class="admin-member-source-note">
                            Lengkapi tanggal bergabung, status,
                            dan catatan sebelum menyimpan anggota.
                        </p>
                    </div>

                </div>

            @endif


            <form action="{{ route('admin.members.store') }}" method="POST">
                @csrf


                @if ($registration)
                    <input type="hidden" name="membership_registration_id" value="{{ $registration->id }}">
                @endif


                <div>
                    <label for="full_name">
                        Nama Lengkap
                    </label>

                    <input id="full_name" name="full_name" type="text"
                        value="{{ old('full_name', $registration?->full_name) }}" required
                        @if ($registration) readonly @endif>
                </div>


                <div>
                    <label for="nim">
                        NIM
                    </label>

                    <input id="nim" name="nim" type="text" value="{{ old('nim', $registration?->nim) }}"
                        required @if ($registration) readonly @endif>
                </div>


                <div>
                    <label for="email">
                        Email
                    </label>

                    <input id="email" name="email" type="email" value="{{ old('email', $registration?->email) }}"
                        required @if ($registration) readonly @endif>
                </div>


                <div>
                    <label for="phone">
                        Nomor WhatsApp
                    </label>

                    <input id="phone" name="phone" type="text" value="{{ old('phone', $registration?->phone) }}"
                        @if ($registration) readonly @endif>
                </div>


                <div>
                    <label for="faculty_program">
                        Fakultas / Program Studi
                    </label>

                    <input id="faculty_program" name="faculty_program" type="text"
                        value="{{ old('faculty_program', $registration?->faculty_program) }}"
                        @if ($registration) readonly @endif>
                </div>


                <div>
                    <label for="join_date">
                        Tanggal Bergabung
                    </label>

                    <input id="join_date" name="join_date" type="date"
                        value="{{ old('join_date', now()->format('Y-m-d')) }}">
                </div>


                <div>
                    <label for="status">
                        Status
                    </label>

                    <select id="status" name="status" required>

                        <option value="active" @selected(old('status', 'active') === 'active')>
                            Aktif
                        </option>

                        <option value="inactive" @selected(old('status') === 'inactive')>
                            Tidak Aktif
                        </option>

                        <option value="alumni" @selected(old('status') === 'alumni')>
                            Alumni
                        </option>

                    </select>
                </div>


                <div>
                    <label for="notes">
                        Catatan
                    </label>

                    <textarea id="notes" name="notes" rows="6">{{ old('notes') }}</textarea>
                </div>


                <button type="submit">
                    Simpan Anggota
                </button>

            </form>

        </div>

    </section>

@endsection
