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
                    action="{{ route('kontak.store') }}"
                    method="POST"
                >

                    @csrf


                    <div class="form-group">

                        <label for="name">
                            Nama
                        </label>

                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            class="{{ $errors->has('name') ? 'input-error' : '' }}"
                            required
                            autocomplete="name"
                            placeholder="Masukkan nama Anda"
                        >

                        @error('name')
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

                        <label for="subject">
                            Subjek
                        </label>

                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            value="{{ old('subject') }}"
                            class="{{ $errors->has('subject') ? 'input-error' : '' }}"
                            required
                            placeholder="Contoh: Informasi Pendaftaran Anggota"
                        >

                        @error('subject')
                            <span class="form-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <div class="form-group">

                        <label for="message">
                            Pesan
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="7"
                            class="{{ $errors->has('message') ? 'input-error' : '' }}"
                            required
                            placeholder="Tuliskan pesan Anda"
                        >{{ old('message') }}</textarea>

                        @error('message')
                            <span class="form-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    <div class="form-actions">

                        <button
                            type="submit"
                            class="btn btn-primary btn-block"
                        >
                            Kirim Pesan
                        </button>

                    </div>

                </form>

            </div>

        </div>


        <div class="contact-info-grid">

            <div class="contact-info-card">

                <h3>
                    Lokasi Dojo
                </h3>

                <p>
                    Gedung Olahraga ITPLN, Lt. 2
                </p>

            </div>


            <div class="contact-info-card">

                <h3>
                    Email
                </h3>

                <p>
                    taekwondo@itpln.ac.id
                </p>

            </div>


            <div class="contact-info-card">

                <h3>
                    WhatsApp
                </h3>

                <p>
                    +62 812-3456-7890
                </p>

            </div>

        </div>

    </div>

</section>

@endsection