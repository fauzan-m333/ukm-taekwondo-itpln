@extends('layouts.admin')

@section('title', 'Periode Kepengurusan')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>

        <h1>Periode Kepengurusan</h1>

        <p>
            Kelola periode organisasi UKM Taekwondo ITPLN.
        </p>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <p>
            <a href="{{ route('admin.organization-periods.create') }}">
                Tambah Periode
            </a>
        </p>

        @forelse ($periods as $period)

            <div class="admin-list-item">

                <div>
                    <strong>
                        {{ $period->period_name }}
                    </strong>

                    <span>
                        {{ $period->start_date->format('d M Y') }}
                        -
                        {{ $period->end_date->format('d M Y') }}
                        ·
                        {{ $period->is_active ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                </div>

                <div>
                    <a href="{{ route(
                        'admin.organization-periods.edit',
                        $period
                    ) }}">
                        Edit
                    </a>

                    @unless ($period->is_active)
                        <form
                            action="{{ route(
                                'admin.organization-periods.activate',
                                $period
                            ) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit">
                                Aktifkan
                            </button>
                        </form>
                    @endunless
                </div>

            </div>

        @empty

            <div class="admin-empty">
                Belum ada periode kepengurusan.
            </div>

        @endforelse

        {{ $periods->links() }}

    </div>

</section>

@endsection
