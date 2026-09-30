@extends('layouts.admin')

@section('title', 'Tambah Pengurus')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Tambah Pengurus</h1>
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
            action="{{ route('admin.organization-members.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div>
                <label for="period_id">
                    Periode Kepengurusan
                </label>

                <select
                    id="period_id"
                    name="period_id"
                    required
                >
                    <option value="">
                        Pilih periode
                    </option>

                    @foreach ($periods as $period)
                        <option
                            value="{{ $period->id }}"
                            @selected(
                                old('period_id') == $period->id
                            )
                        >
                            {{ $period->period_name }}
                            {{ $period->is_active ? '(Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="name">
                    Nama
                </label>

                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                >
            </div>

            <div>
                <label for="position">
                    Jabatan
                </label>

                <input
                    id="position"
                    name="position"
                    type="text"
                    value="{{ old('position') }}"
                    required
                >
            </div>

            <div>
                <label for="sort_order">
                    Urutan
                </label>

                <input
                    id="sort_order"
                    name="sort_order"
                    type="number"
                    min="0"
                    value="{{ old('sort_order', 0) }}"
                >
            </div>

            <div>
                <label for="photo">
                    Foto
                </label>

                <input
                    id="photo"
                    name="photo"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                >
            </div>

            <button type="submit">
                Simpan
            </button>
        </form>

    </div>

</section>

@endsection
