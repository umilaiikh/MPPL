@extends('layouts.app')

@section('title', $item->exists ? 'Edit Data Homestay' : 'Tambah Data Homestay')
@section('crumb', 'Data Homestay')

@section('content')

    <div class="page-heading">
        <div>
            <span class="eyebrow">DATA UTAMA</span>
            <h1>{{ $item->exists ? 'Edit Data Homestay' : 'Tambah Data Homestay' }}</h1>
            <p>Masukkan informasi properti, pengelola, dan kapasitas layanan.</p>
        </div>
    </div>

    <div class="panel-card form-panel">
        <form method="POST" action="{{ $item->exists ? route('homestays.update', $item) : route('homestays.store') }}">
            @csrf

            @if($item->exists)
                @method('PUT')
            @endif

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Nama Homestay</label>
                    <input
                        class="form-control"
                        name="name"
                        value="{{ old('name', $item->name) }}"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tipe Akomodasi</label>
                    <input
                        class="form-control"
                        name="type"
                        value="{{ old('type', $item->type) }}"
                        placeholder="Contoh: Standard"
                        required
                    >
                </div>

                @if(in_array(auth()->user()->role, ['admin', 'assistant']))
                    <div class="col-md-6">
                        <label class="form-label">Pengelola</label>
                        <select class="form-select" name="owner_id" required>
                            <option value="">Pilih pengelola</option>

                            @foreach($owners as $owner)
                                <option
                                    value="{{ $owner->id }}"
                                    @selected(old('owner_id', $item->owner_id) == $owner->id)
                                >
                                    {{ $owner->name }} — {{ $owner->district }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="col-md-6">
                    <label class="form-label">Kecamatan</label>
                    <input
                        class="form-control"
                        name="district"
                        value="{{ old('district', $item->district ?? auth()->user()->district) }}"
                        {{ auth()->user()->role === 'admin' ? '' : 'readonly' }}
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jumlah Kamar</label>
                    <input
                        class="form-control"
                        type="number"
                        min="1"
                        name="rooms"
                        value="{{ old('rooms', $item->rooms) }}"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kapasitas Maksimal Tamu</label>
                    <input
                        class="form-control"
                        type="number"
                        min="1"
                        name="max_guests"
                        value="{{ old('max_guests', $item->max_guests ?? 30) }}"
                        required
                    >
                </div>

                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <input
                        class="form-control"
                        name="address"
                        value="{{ old('address', $item->address) }}"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        <option value="active" @selected(old('status', $item->status) === 'active')>
                            Aktif
                        </option>
                        <option value="inactive" @selected(old('status', $item->status) === 'inactive')>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea
                        class="form-control"
                        name="description"
                        rows="3"
                    >{{ old('description', $item->description) }}</textarea>
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('homestays.index') }}" class="btn btn-light">
                    Batal
                </a>

                <button class="btn btn-primary">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>

@endsection
