@extends('layouts.admin')

@section('title', 'Pengurus Organisasi')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>

        <h1>Pengurus Organisasi</h1>

        <p>
            Kelola struktur kepengurusan UKM Taekwondo ITPLN.
        </p>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <p>
            <a href="{{ route('admin.organization-members.create') }}">
                Tambah Pengurus
            </a>
        </p>

        @forelse ($members as $member)

            <div class="admin-list-item">

                <div>
                    <strong>
                        {{ $member->name }}
                    </strong>

                    <div>
                        {{ $member->position }}
                    </div>

                    <div>
                        Periode:
                        {{ $member->period->period_name }}
                    </div>

                    <div>
                        Urutan:
                        {{ $member->sort_order }}
                    </div>
                </div>

                <div>
                    <a href="{{ route(
                        'admin.organization-members.edit',
                        $member
                    ) }}">
                        Edit
                    </a>

                    <form
                        action="{{ route(
                            'admin.organization-members.destroy',
                            $member
                        ) }}"
                        method="POST"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit">
                            Hapus
                        </button>
                    </form>
                </div>

            </div>

        @empty

            <div class="admin-empty">
                Belum ada data pengurus.
            </div>

        @endforelse

        {{ $members->links() }}

    </div>

</section>

@endsection
