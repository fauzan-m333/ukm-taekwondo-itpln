@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">
            ADMIN AREA
        </p>

        <h1>
            Detail Pesan
        </h1>

        <p>
            Tinjau dan kelola pesan yang dikirim melalui website
            UKM Taekwondo ITPLN.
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


        <div class="contact-detail-card">

            <div class="contact-detail-row">
                <span class="contact-detail-label">
                    Nama
                </span>

                <span class="contact-detail-value">
                    {{ $contactMessage->name }}
                </span>
            </div>


            <div class="contact-detail-row">
                <span class="contact-detail-label">
                    Email
                </span>

                <span class="contact-detail-value">
                    {{ $contactMessage->email }}
                </span>
            </div>


            <div class="contact-detail-row">
                <span class="contact-detail-label">
                    Subjek
                </span>

                <span class="contact-detail-value">
                    {{ $contactMessage->subject }}
                </span>
            </div>


            <div class="contact-detail-row">
                <span class="contact-detail-label">
                    Dikirim
                </span>

                <span class="contact-detail-value">
                    {{ $contactMessage->created_at->format('d M Y H:i') }}
                </span>
            </div>


            <div class="contact-detail-row">
                <span class="contact-detail-label">
                    Status
                </span>

                <span
                    class="contact-status-badge
                    {{ $contactMessage->is_read
                        ? 'is-read'
                        : 'is-unread' }}"
                >
                    {{ $contactMessage->is_read
                        ? 'Sudah Dibaca'
                        : 'Belum Dibaca' }}
                </span>
            </div>


            <div class="contact-message-box">

                <span class="contact-detail-label">
                    Pesan
                </span>

                <p>
                    {{ $contactMessage->message }}
                </p>

            </div>

        </div>


        <div class="contact-action-panel">

            <div class="contact-action-main">

                @if ($contactMessage->is_read)

                    <form
                        action="{{ route(
                            'admin.contact-messages.unread',
                            $contactMessage
                        ) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="contact-action-btn contact-action-secondary"
                        >
                            Tandai Belum Dibaca
                        </button>
                    </form>

                @else

                    <form
                        action="{{ route(
                            'admin.contact-messages.read',
                            $contactMessage
                        ) }}"
                        method="POST"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="contact-action-btn contact-action-primary"
                        >
                            Tandai Sudah Dibaca
                        </button>
                    </form>

                @endif


                <form
                    action="{{ route(
                        'admin.contact-messages.destroy',
                        $contactMessage
                    ) }}"
                    method="POST"
                    onsubmit="return confirm(
                        'Yakin ingin menghapus pesan ini secara permanen?'
                    );"
                >
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="contact-action-btn contact-action-danger"
                    >
                        Hapus Pesan
                    </button>
                </form>

            </div>


            <div class="contact-back-area">

                <a
                    href="{{ route(
                        'admin.contact-messages.index'
                    ) }}"
                    class="contact-back-btn"
                >
                    ← Kembali ke Pesan Masuk
                </a>

            </div>

        </div>

    </div>

</section>

@endsection