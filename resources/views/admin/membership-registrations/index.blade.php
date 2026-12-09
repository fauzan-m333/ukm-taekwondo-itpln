@extends('layouts.admin')

@section('title', 'Pendaftaran Anggota')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">
            ADMIN AREA
        </p>

        <h1>
            Pendaftaran Anggota
        </h1>

        <p>
            Daftar pengajuan keanggotaan UKM Taekwondo ITPLN.
        </p>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @forelse ($registrations as $registration)

            <div class="admin-list-item">

                <div>
                    <strong>
                        {{ $registration->full_name }}
                    </strong>

                    <span>
                        NIM: {{ $registration->nim }}
                        ·
                        Status: {{ ucfirst($registration->status) }}
                    </span>
                </div>

                <div>
                    <a
                        href="{{ route(
                            'admin.membership-registrations.show',
                            $registration
                        ) }}"
                    >
                        Detail
                    </a>
                </div>

            </div>

        @empty

            <div class="admin-empty">
                Belum ada pendaftaran anggota.
            </div>

        @endforelse

        <div>
            {{ $registrations->links() }}
        </div>

    </div>

</section>

@endsection
