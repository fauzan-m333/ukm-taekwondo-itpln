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
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <div class="admin-content-card">

            <p>
                <strong>Nama:</strong>
                {{ $contactMessage->name }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $contactMessage->email }}
            </p>

            <p>
                <strong>Subjek:</strong>
                {{ $contactMessage->subject ?? '-' }}
            </p>

            <p>
                <strong>Dikirim:</strong>
                {{ $contactMessage->created_at->format(
                    'd M Y H:i'
                ) }}
            </p>

            <p>
                <strong>Status:</strong>

                {{ $contactMessage->is_read
                    ? 'Sudah Dibaca'
                    : 'Belum Dibaca' }}
            </p>

            <div>
                <strong>Pesan:</strong>

                <p>
                    {{ $contactMessage->message }}
                </p>
            </div>

        </div>

        @if (! $contactMessage->is_read)

            <form
                action="{{ route(
                    'admin.contact-messages.read',
                    $contactMessage
                ) }}"
                method="POST"
            >
                @csrf
                @method('PATCH')

                <button type="submit">
                    Tandai Sudah Dibaca
                </button>
            </form>

        @else

            <form
                action="{{ route(
                    'admin.contact-messages.unread',
                    $contactMessage
                ) }}"
                method="POST"
            >
                @csrf
                @method('PATCH')

                <button type="submit">
                    Tandai Belum Dibaca
                </button>
            </form>

        @endif

        <form
            action="{{ route(
                'admin.contact-messages.destroy',
                $contactMessage
            ) }}"
            method="POST"
        >
            @csrf
            @method('DELETE')

            <button type="submit">
                Hapus Pesan
            </button>
        </form>

        <p>
            <a href="{{ route(
                'admin.contact-messages.index'
            ) }}">
                Kembali ke Pesan Masuk
            </a>
        </p>

    </div>

</section>

@endsection
