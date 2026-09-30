@extends('layouts.app')

@section('title', 'Kontak - UKM Taekwondo ITPLN')

@section('content')

<section class="programs-section">

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                KONTAK
            </span>

            <h1>
                Hubungi UKM Taekwondo ITPLN
            </h1>

            <p>
                Punya pertanyaan tentang latihan,
                keanggotaan, kegiatan, atau UKM Taekwondo ITPLN?
                Silakan kirim pesan melalui formulir berikut.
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
                    action="{{ route('kontak.store') }}"
                    method="POST"
                >

                    @csrf


                    <div style="margin-bottom: 20px;">

                        <label
                            for="name"
                            style="
                                display: block;
                                margin-bottom: 8px;
                                font-weight: 600;
                            "
                        >
                            Nama
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autocomplete="name"
                            placeholder="Masukkan nama Anda"
                            style="
                                width: 100%;
                                padding: 12px 14px;
                                border: 1px solid #d1d5db;
                                border-radius: 8px;
                            "
                        >

                        @error('name')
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
                            for="subject"
                            style="
                                display: block;
                                margin-bottom: 8px;
                                font-weight: 600;
                            "
                        >
                            Subjek
                        </label>

                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            value="{{ old('subject') }}"
                            required
                            placeholder="Contoh: Informasi Pendaftaran Anggota"
                            style="
                                width: 100%;
                                padding: 12px 14px;
                                border: 1px solid #d1d5db;
                                border-radius: 8px;
                            "
                        >

                        @error('subject')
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
                            Pesan
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="7"
                            required
                            placeholder="Tuliskan pesan Anda"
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


                    <button
                        type="submit"
                        class="btn btn-primary"
                        style="width: 100%;"
                    >
                        Kirim Pesan
                    </button>

                </form>

            </div>

        </div>


        <div
            style="
                max-width: 820px;
                margin: 40px auto 0;
            "
        >

            <div class="programs-grid">

                <div class="card">

                    <div class="card-body">

                        <h3>
                            Lokasi Dojo
                        </h3>

                        <p>
                            Gedung Olahraga ITPLN, Lt. 2
                        </p>

                    </div>

                </div>


                <div class="card">

                    <div class="card-body">

                        <h3>
                            Email
                        </h3>

                        <p>
                            taekwondo@itpln.ac.id
                        </p>

                    </div>

                </div>


                <div class="card">

                    <div class="card-body">

                        <h3>
                            WhatsApp
                        </h3>

                        <p>
                            +62 812-3456-7890
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection