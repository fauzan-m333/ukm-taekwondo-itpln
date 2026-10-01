@extends('layouts.admin')

@section('title', 'Data Anggota')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>

        <h1>Data Anggota</h1>

        <p>
            Kelola data anggota resmi UKM Taekwondo ITPLN.
        </p>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <p>
            <a href="{{ route('admin.members.create') }}">
                Tambah Anggota
            </a>
        </p>

        @forelse ($members as $member)

            <div class="admin-list-item">

                <div>
                    <strong>
                        {{ $member->full_name }}
                    </strong>

                    <div>
                        NIM:
                        {{ $member->nim }}
                    </div>

                    <div>
                        Email:
                        {{ $member->email }}
                    </div>

                    @if ($member->phone)
                        <div>
                            WhatsApp:
                            {{ $member->phone }}
                        </div>
                    @endif

                    @if ($member->faculty_program)
                        <div>
                            Fakultas / Program Studi:
                            {{ $member->faculty_program }}
                        </div>
                    @endif

                    <div>
                        Status:

                        @switch($member->status)
                            @case('active')
                                Aktif
                                @break

                            @case('inactive')
                                Tidak Aktif
                                @break

                            @case('alumni')
                                Alumni
                                @break

                            @default
                                {{ $member->status }}
                        @endswitch
                    </div>

                    @if ($member->join_date)
                        <div>
                            Bergabung:
                            {{ $member->join_date->format('d M Y') }}
                        </div>
                    @endif
                </div>

                <div class="admin-member-actions">

                    <a
                        href="{{ route('admin.members.edit', $member) }}"
                        class="admin-member-action admin-member-action-edit"
                    >
                        Edit
                    </a>

                    <form
                        action="{{ route('admin.members.destroy', $member) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus data anggota ini secara permanen?');"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="admin-member-action admin-member-action-delete"
                        >
                            Hapus
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <div class="admin-empty">
                Belum ada data anggota.
            </div>

        @endforelse

        <div>
            {{ $members->links() }}
        </div>

    </div>

</section>

@endsection