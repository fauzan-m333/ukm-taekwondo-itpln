@extends('layouts.admin')

@section('title', 'Pesan Masuk')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">
            ADMIN AREA
        </p>

        <h1>
            Pesan Masuk
        </h1>

        <p>
            Kelola pesan yang dikirim melalui website
            UKM Taekwondo ITPLN.
        </p>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @forelse ($messages as $message)

            <div class="admin-list-item">

                <div>
                    <strong>
                        {{ $message->name }}
                    </strong>

                    <div>
                        {{ $message->email }}
                    </div>

                    <div>
                        Subjek:
                        {{ $message->subject ?? '-' }}
                    </div>

                    <div>
                        Status:
                        {{ $message->is_read
                            ? 'Sudah Dibaca'
                            : 'Belum Dibaca' }}
                    </div>

                    <div>
                        Dikirim:
                        {{ $message->created_at->format(
                            'd M Y H:i'
                        ) }}
                    </div>
                </div>

                <div>
                    <a href="{{ route(
                        'admin.contact-messages.show',
                        $message
                    ) }}">
                        Detail
                    </a>
                </div>

            </div>

        @empty

            <div class="admin-empty">
                Belum ada pesan masuk.
            </div>

        @endforelse

        {{ $messages->links() }}

    </div>

</section>

@endsection
