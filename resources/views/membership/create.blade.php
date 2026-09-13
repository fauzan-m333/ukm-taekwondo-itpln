@extends('layouts.app')

@section('title', 'Pendaftaran Anggota')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">
            PENDAFTARAN
        </p>

        <h1>
            Bergabung dengan UKM Taekwondo ITPLN
        </h1>

        <p>
            Lengkapi formulir berikut untuk mengajukan pendaftaran anggota.
        </p>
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

            <div>
                <label for="full_name">
                    Nama Lengkap
                </label>

                <input
                    id="full_name"
                    name="full_name"
                    type="text"
                    value="{{ old('full_name') }}"
                    required
                >
            </div>

            <div>
                <label for="nim">
                    NIM
                </label>

                <input
                    id="nim"
                    name="nim"
                    type="text"
                    value="{{ old('nim') }}"
                    required
                >
            </div>

            <div>
                <label for="email">
                    Email
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div>
                <label for="phone">
                    Nomor Telepon
                </label>

                <input
                    id="phone"
                    name="phone"
                    type="text"
                    value="{{ old('phone') }}"
                    required
                >
            </div>

            <div>
                <label for="faculty_program">
                    Fakultas / Program Studi
                </label>

                <input
                    id="faculty_program"
                    name="faculty_program"
                    type="text"
                    value="{{ old('faculty_program') }}"
                >
            </div>

            <div>
                <label for="message">
                    Pesan
                </label>

                <textarea
                    id="message"
                    name="message"
                    rows="5"
                >{{ old('message') }}</textarea>
            </div>

            <button type="submit">
                Kirim Pendaftaran
            </button>
        </form>

    </div>

</section>

@endsection