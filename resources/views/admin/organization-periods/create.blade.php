@extends('layouts.admin')

@section('title', 'Tambah Periode Kepengurusan')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Tambah Periode Kepengurusan</h1>
    </div>

    <div class="admin-container">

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
            action="{{ route('admin.organization-periods.store') }}"
            method="POST"
        >
            @csrf

            <div>
                <label for="period_name">Nama Periode</label>

                <input
                    id="period_name"
                    name="period_name"
                    type="text"
                    value="{{ old('period_name') }}"
                    required
                >
            </div>

            <div>
                <label for="start_date">Tanggal Mulai</label>

                <input
                    id="start_date"
                    name="start_date"
                    type="date"
                    value="{{ old('start_date') }}"
                    required
                >
            </div>

            <div>
                <label for="end_date">Tanggal Selesai</label>

                <input
                    id="end_date"
                    name="end_date"
                    type="date"
                    value="{{ old('end_date') }}"
                    required
                >
            </div>

            <button type="submit">
                Simpan
            </button>
        </form>

    </div>

</section>

@endsection
