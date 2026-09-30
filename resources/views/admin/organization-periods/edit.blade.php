@extends('layouts.admin')

@section('title', 'Edit Periode Kepengurusan')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Edit Periode Kepengurusan</h1>
    </div>

    <div class="admin-container">

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route(
                'admin.organization-periods.update',
                $organizationPeriod
            ) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="period_name">
                    Nama Periode
                </label>

                <input
                    id="period_name"
                    name="period_name"
                    type="text"
                    value="{{ old(
                        'period_name',
                        $organizationPeriod->period_name
                    ) }}"
                    required
                >
            </div>

            <div>
                <label for="start_date">
                    Tanggal Mulai
                </label>

                <input
                    id="start_date"
                    name="start_date"
                    type="date"
                    value="{{ old(
                        'start_date',
                        $organizationPeriod->start_date->format('Y-m-d')
                    ) }}"
                    required
                >
            </div>

            <div>
                <label for="end_date">
                    Tanggal Selesai
                </label>

                <input
                    id="end_date"
                    name="end_date"
                    type="date"
                    value="{{ old(
                        'end_date',
                        $organizationPeriod->end_date->format('Y-m-d')
                    ) }}"
                    required
                >
            </div>

            <button type="submit">
                Simpan Perubahan
            </button>
        </form>

        <p>
            Status:
            <strong>
                {{ $organizationPeriod->is_active
                    ? 'Aktif'
                    : 'Tidak Aktif' }}
            </strong>
        </p>

    </div>

</section>

@endsection
