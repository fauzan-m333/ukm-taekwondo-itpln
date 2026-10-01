@extends('layouts.admin')

@section('title', 'Detail Pendaftaran')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">
            ADMIN AREA
        </p>

        <h1>
            Detail Pendaftaran
        </h1>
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

        <div class="admin-content-card admin-detail-card">

            <p>
                <strong>Nama:</strong>
                {{ $membershipRegistration->full_name }}
            </p>

            <p>
                <strong>NIM:</strong>
                {{ $membershipRegistration->nim }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $membershipRegistration->email }}
            </p>

            <p>
                <strong>Telepon:</strong>
                {{ $membershipRegistration->phone }}
            </p>

            <p>
                <strong>Fakultas / Program Studi:</strong>
                {{ $membershipRegistration->faculty_program ?? '-' }}
            </p>

            <p>
                <strong>Pesan:</strong>
                {{ $membershipRegistration->message ?? '-' }}
            </p>

            <p>
                <strong>Status:</strong>

                @switch($membershipRegistration->status)

                    @case('pending')
                        Menunggu
                        @break

                    @case('approved')
                        Disetujui
                        @break

                    @case('rejected')
                        Ditolak
                        @break

                    @default
                        {{ $membershipRegistration->status }}

                @endswitch
            </p>

            @if ($membershipRegistration->reviewer)

                <p>
                    <strong>Diproses oleh:</strong>
                    {{ $membershipRegistration->reviewer->name }}
                </p>

                <p>
                    <strong>Waktu review:</strong>
                    {{ $membershipRegistration->reviewed_at?->format('d M Y H:i') }}
                </p>

                <p>
                    <strong>Catatan Admin:</strong>
                    {{ $membershipRegistration->admin_note ?? '-' }}
                </p>

            @endif

        </div>

        @if ($membershipRegistration->isPending())

            <form
                action="{{ route(
                    'admin.membership-registrations.review',
                    $membershipRegistration
                ) }}"
                method="POST"
            >
                @csrf
                @method('PATCH')

                <div>
                    <label for="admin_note">
                        Catatan Admin
                    </label>

                    <textarea
                        id="admin_note"
                        name="admin_note"
                        rows="5"
                    >{{ old('admin_note') }}</textarea>
                </div>

                <button
                    type="submit"
                    name="decision"
                    value="approved"
                >
                    Setujui
                </button>

                <button
                    type="submit"
                    name="decision"
                    value="rejected"
                >
                    Tolak
                </button>
            </form>

        @elseif (
            $membershipRegistration->status === 'approved'
        )

            @if ($member)

                <div class="success-message">
                    Pendaftaran ini sudah tercatat sebagai
                    anggota resmi UKM Taekwondo ITPLN.
                </div>

                <p>
                    <a
                        href="{{ route(
                            'admin.members.edit',
                            $member
                        ) }}"
                    >
                        Lihat / Edit Data Anggota
                    </a>
                </p>

            @else

            <div class="admin-member-conversion">

                <div class="admin-member-conversion-icon">
                    ✓
                </div>

                <div class="admin-member-conversion-content">

                    <span class="admin-member-conversion-label">
                        PENDAFTARAN DISETUJUI
                    </span>

                    <h2>
                        Siap Dijadikan Anggota
                    </h2>

                    <p>
                        Pendaftar telah lolos proses verifikasi.
                        Data identitas dapat diteruskan menjadi
                        data anggota resmi UKM Taekwondo ITPLN.
                    </p>

                    <a
                        href="{{ route(
                            'admin.members.create-from-registration',
                            $membershipRegistration
                        ) }}"
                        class="admin-primary-action"
                    >
                        Jadikan Anggota
                    </a>

                </div>

            </div>

            @endif

        @else

            <div>
                Pendaftaran ini telah ditolak dan
                tidak dapat dijadikan anggota.
            </div>

        @endif

        <p>
            <a href="{{ route(
                'admin.membership-registrations.index'
            ) }}">
                Kembali ke daftar pendaftaran
            </a>
        </p>

    </div>

</section>

@endsection