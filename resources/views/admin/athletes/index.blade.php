@extends('layouts.admin')

@section('title', 'Data Atlet')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>

        <h1>Data Atlet</h1>

        <p>
            Kelola data atlet UKM Taekwondo ITPLN.
        </p>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <p>
            <a href="{{ route('admin.athletes.create') }}">
                Tambah Atlet
            </a>
        </p>

        @forelse ($athletes as $athlete)

            <div class="admin-list-item">

                <div>
                    <strong>
                        {{ $athlete->name }}
                    </strong>

                    <div>
                        Sabuk:
                        {{ $athlete->belt_level ?? '-' }}
                    </div>

                    <div>
                        Jenis Kelamin:
                        {{ $athlete->gender ?? '-' }}
                    </div>

                    <div>
                        Status:
                        {{ ucfirst($athlete->status) }}
                    </div>

                    <div>
                        Bergabung:
                        {{ $athlete->join_date
                            ? $athlete->join_date->format('d M Y')
                            : '-' }}
                    </div>
                </div>

                <div>
                    <a href="{{ route(
                        'admin.athletes.edit',
                        $athlete
                    ) }}">
                        Edit
                    </a>
                </div>

            </div>

        @empty

            <div class="admin-empty">
                Belum ada data atlet.
            </div>

        @endforelse

        {{ $athletes->links() }}

    </div>

</section>

@endsection
