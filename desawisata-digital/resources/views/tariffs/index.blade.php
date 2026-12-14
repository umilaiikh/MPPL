@extends('layouts.app')

@section('title', 'Manajemen Tarif')
@section('crumb', 'Manajemen Tarif')

@section('content')

    <div class="page-heading">
        <div>
            <span class="eyebrow">DATA ACUAN</span>
            <h1>Manajemen Tarif</h1>
            <p>Tarif resmi, rentang penetapan, dasar kebijakan, dan histori perubahan.</p>
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
        <div class="panel-card form-panel mb-3">
            <h5 class="mb-3">Tambah Tarif</h5>

            <form method="POST" action="{{ route('tariffs.store') }}">
                @csrf

                <div class="row g-2">
                    <div class="col-md-3">
                        <input class="form-control" name="name" placeholder="Nama tipe" required>
                    </div>

                    <div class="col-md-2">
                        <input class="form-control" type="number" min="1" name="amount" placeholder="Tarif acuan" required>
                    </div>

                    <div class="col-md-2">
                        <input class="form-control" type="number" min="0" name="min_amount" placeholder="Batas bawah" required>
                    </div>

                    <div class="col-md-2">
                        <input class="form-control" type="number" min="0" name="max_amount" placeholder="Batas atas" required>
                    </div>

                    <div class="col-md-3">
                        <input class="form-control" name="basis" placeholder="Dasar penetapan" required>
                    </div>
                </div>

                <button class="btn btn-primary mt-3">
                    Simpan Tarif
                </button>
            </form>
        </div>
    @endif

    <div class="panel-card table-panel">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Tipe</th>
                        <th>Tarif Acuan</th>
                        <th>Rentang</th>
                        <th>Dasar Penetapan</th>
                        <th>Riwayat Perubahan</th>

                        @if(auth()->user()->role === 'admin')
                            <th>Kelola</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $x)
                        <tr>
                            <td>
                                <b>{{ $x->name }}</b>
                            </td>

                            <td>
                                Rp {{ number_format($x->amount, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format($x->min_amount, 0, ',', '.') }} – Rp {{ number_format($x->max_amount, 0, ',', '.') }}
                            </td>

                            <td>{{ $x->basis }}</td>

                            <td>
                                <details>
                                    <summary>
                                        {{ $x->histories->count() }} catatan
                                    </summary>

                                    <div class="small mt-2">
                                        @foreach($x->histories as $history)
                                            <div class="border-bottom py-2">
                                                <b>{{ $history->created_at?->format('d/m/Y H:i') }}</b>
                                                <br>
                                                Rp {{ number_format($history->amount, 0, ',', '.') }} ({{ $history->min_amount }}–{{ $history->max_amount }})
                                                <br>
                                                {{ $history->basis }}
                                                <br>
                                                <span class="text-secondary">
                                                    {{ $history->change_note }}
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </details>
                            </td>

                            @if(auth()->user()->role === 'admin')
                                <td>
                                    <details>
                                        <summary class="btn btn-sm btn-outline-primary">
                                            Ubah tarif
                                        </summary>

                                        <form class="mt-2" method="POST" action="{{ route('tariffs.update', $x) }}">
                                            @csrf
                                            @method('PATCH')

                                            <input
                                                class="form-control form-control-sm mb-1"
                                                name="name"
                                                value="{{ $x->name }}"
                                                required
                                            >

                                            <input
                                                class="form-control form-control-sm mb-1"
                                                type="number"
                                                name="amount"
                                                value="{{ $x->amount }}"
                                                min="1"
                                                required
                                            >

                                            <input
                                                class="form-control form-control-sm mb-1"
                                                type="number"
                                                name="min_amount"
                                                value="{{ $x->min_amount }}"
                                                min="0"
                                                required
                                            >

                                            <input
                                                class="form-control form-control-sm mb-1"
                                                type="number"
                                                name="max_amount"
                                                value="{{ $x->max_amount }}"
                                                min="0"
                                                required
                                            >

                                            <input
                                                class="form-control form-control-sm mb-1"
                                                name="basis"
                                                value="{{ $x->basis }}"
                                                required
                                            >

                                            <textarea
                                                class="form-control form-control-sm mb-1"
                                                name="change_note"
                                                placeholder="Alasan perubahan"
                                                rows="2"
                                            ></textarea>

                                            <button class="btn btn-sm btn-primary">
                                                Simpan perubahan
                                            </button>
                                        </form>
                                    </details>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">
                                Belum ada tarif.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $items->links() }}
    </div>

@endsection
