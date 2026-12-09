@extends('layouts.admin')

@section('title', 'Edit Pengurus')

@section('content')

<section class="admin-page">

    <div class="admin-header">
        <p class="section-subtitle">ADMIN AREA</p>
        <h1>Edit Pengurus</h1>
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
                'admin.organization-members.update',
                $organizationMember
            ) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="period_id">
                    Periode Kepengurusan
                </label>

                <select
                    id="period_id"
                    name="period_id"
                    required
                >
                    @foreach ($periods as $period)
                        <option
                            value="{{ $period->id }}"
                            @selected(
                                old(
                                    'period_id',
                                    $organizationMember->period_id
                                ) == $period->id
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
                    value="{{ old(
                        'name',
                        $organizationMember->name
                    ) }}"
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
                    value="{{ old(
                        'position',
                        $organizationMember->position
                    ) }}"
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
                    value="{{ old(
                        'sort_order',
                        $organizationMember->sort_order
                    ) }}"
                >
            </div>

            <div>
                <label for="photo">
                    Ganti Foto
                </label>

                <input
                    id="photo"
                    name="photo"
                    type="file"
                    accept=".jpg,.jpeg,.png,.webp"
                >
            </div>

            @if ($organizationMember->photo)
                <div>
                    <label>
                        <input
                            type="checkbox"
                            name="remove_photo"
                            value="1"
                        >

                        Hapus foto lama
                    </label>
                </div>
            @endif

            <button type="submit">
                Simpan Perubahan
            </button>

        </form>

    </div>

</section>

@endsection
