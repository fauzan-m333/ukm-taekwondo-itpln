@extends('layouts.admin')

@section('title', 'Prestasi')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>

        <h1>Prestasi</h1>

        <p>
            Kelola prestasi UKM Taekwondo ITPLN.
        </p>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <p>
            <a href="{{ route('admin.achievements.create') }}">
                Tambah Prestasi
            </a>
        </p>

        @forelse ($achievements as $achievement)

            <div class="admin-list-item">

                <div>
                    <strong>
                        {{ $achievement->title }}
                    </strong>

                    <div>
                        Jenis:
                        {{ $achievement->type === 'individual'
                            ? 'Individu'
                            : 'Tim' }}
                    </div>

                    <div>
                        Atlet:
                        {{ $achievement->athlete?->name ?? '-' }}
                    </div>

                    <div>
                        Tingkat:
                        {{ ucfirst($achievement->level) }}
                    </div>

                    <div>
                        Kategori:
                        {{ $achievement->category ?? '-' }}
                    </div>

                    <div>
                        Tahun:
                        {{ $achievement->year }}
                    </div>
                </div>

                <div>
                    <a href="{{ route(
                        'admin.achievements.edit',
                        $achievement
                    ) }}">
                        Edit
                    </a>
                </div>

            </div>

        @empty

            <div class="admin-empty">
                Belum ada data prestasi.
            </div>

        @endforelse

        {{ $achievements->links() }}

    </div>

</section>

@endsection
