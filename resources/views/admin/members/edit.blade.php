@extends('layouts.admin')

@section('title', 'Edit Anggota')

@section('content')

    <section class="admin-page">

        <div class="admin-header">
            <p class="section-subtitle">ADMIN AREA</p>

            <h1>Edit Anggota</h1>

            <p>
                Perbarui data anggota UKM Taekwondo ITPLN.
            </p>
        </div>

        <div class="admin-container">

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

            <form action="{{ route('admin.members.update', $member) }}" method="POST">
                @csrf
                @method('PUT')

                <div>
                    <label for="full_name">
                        Nama Lengkap
                    </label>

                    <input id="full_name" name="full_name" type="text" value="{{ old('full_name', $member->full_name) }}"
                        required>
                </div>

                <div>
                    <label for="nim">
                        NIM
                    </label>

                    <input id="nim" name="nim" type="text" value="{{ old('nim', $member->nim) }}" required>
                </div>

                <div>
                    <label for="email">
                        Email
                    </label>

                    <input id="email" name="email" type="email" value="{{ old('email', $member->email) }}" required>
                </div>

                <div>
                    <label for="phone">
                        Nomor WhatsApp
                    </label>

                    <input id="phone" name="phone" type="text" value="{{ old('phone', $member->phone) }}">
                </div>

                <div>
                    <label for="faculty_program">
                        Fakultas / Program Studi
                    </label>

                    <input id="faculty_program" name="faculty_program" type="text"
                        value="{{ old('faculty_program', $member->faculty_program) }}">
                </div>

                <div>
                    <label for="join_date">
                        Tanggal Bergabung
                    </label>

                    <input id="join_date" name="join_date" type="date"
                        value="{{ old('join_date', optional($member->join_date)->format('Y-m-d')) }}">
                </div>

                <div>
                    <label for="status">
                        Status
                    </label>

                    <select id="status" name="status" required>
                        <option value="active" @selected(old('status', $member->status) === 'active')>
                            Aktif
                        </option>

                        <option value="inactive" @selected(old('status', $member->status) === 'inactive')>
                            Tidak Aktif
                        </option>

                        <option value="alumni" @selected(old('status', $member->status) === 'alumni')>
                            Alumni
                        </option>
                    </select>
                </div>

                <div>
                    <label for="notes">
                        Catatan
                    </label>

                    <textarea id="notes" name="notes" rows="6">{{ old('notes', $member->notes) }}</textarea>
                </div>

                <button type="submit">
                    Simpan Perubahan
                </button>

            </form>

        </div>

    </section>

@endsection
