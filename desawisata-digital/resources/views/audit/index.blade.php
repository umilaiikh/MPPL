@extends('layouts.app')

@section('title', 'Riwayat Audit')
@section('crumb', 'Riwayat Audit')

@section('content')

    <div class="page-heading">
        <div>
            <span class="eyebrow">AKUNTABILITAS</span>
            <h1>Riwayat Audit</h1>
            <p>Riwayat aktivitas yang tercatat pada aplikasi.</p>
        </div>
    </div>

    <div class="panel-card table-panel">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>Modul</th>
                        <th>Deskripsi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $x)
                        <tr>
                            <td>{{ $x->created_at }}</td>
                            <td>{{ $x->actor_name }}</td>
                            <td>{{ $x->action }}</td>
                            <td>{{ $x->entity }}</td>
                            <td>{{ $x->description }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary">
                                Belum ada aktivitas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $items->links() }}
    </div>

@endsection
