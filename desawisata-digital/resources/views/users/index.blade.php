@extends('layouts.app')

@section('title', 'Pengguna')
@section('crumb', 'Pengguna')

@section('content')

<div class="page-heading">
    <div>
        <span class="eyebrow">ADMINISTRASI</span>
        <h1>Manajemen Pengguna</h1>
        <p>Kelola akun dan hak akses aplikasi.</p>
    </div>
</div>

<div class="panel-card form-panel mb-3">
    <h5>Tambah Pengguna</h5>

    <form method="POST" action="{{ route('users.store') }}">
        @csrf

        <div class="row g-2">
            <div class="col-md-3">
                <input class="form-control" name="name"
                    placeholder="Nama lengkap" required>
            </div>

            <div class="col-md-2">
                <input class="form-control" name="username"
                    placeholder="Username" required>
            </div>

            <div class="col-md-2">
                <input class="form-control" type="email" name="email"
                    placeholder="Email">
            </div>

            <div class="col-md-2">
                <input class="form-control" type="password" name="password"
                    placeholder="Password min. 8" required>
            </div>

            <div class="col-md-2">
                <select class="form-select" name="role">
                    <option value="owner">Pengelola</option>
                    <option value="assistant">Pendamping</option>
                    <option value="agent">Agen</option>
                    <option value="quality">Petugas Mutu</option>
                    <option value="finance">Keuangan</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="col-md-1">
                <input class="form-control" name="district"
                    placeholder="Kecamatan (wajib untuk pengelola/agen/pendamping/mutu)">
            </div>
        </div>

        <button class="btn btn-primary mt-3" type="submit">
            Buat Akun
        </button>
    </form>
</div>

<div class="panel-card table-panel">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Kecamatan</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                @forelse($items as $x)
                    <tr>
                        <td>{{ $x->name }}</td>
                        <td>{{ $x->username }}</td>
                        <td>{{ $x->role_label }}</td>
                        <td>{{ $x->district }}</td>
                        <td>
                            {{ $x->is_active ? 'Aktif' : 'Nonaktif' }}
                        </td>
                        <td>
                            @if($x->id !== auth()->id())
                                <form method="POST"
                                    action="{{ route('users.toggle', $x) }}">
                                    @csrf
                                    @method('PATCH')

                                    <button class="btn btn-sm btn-light" type="submit">
                                        {{ $x->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $items->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection