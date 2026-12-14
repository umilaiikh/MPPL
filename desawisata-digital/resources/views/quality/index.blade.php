@extends('layouts.app')

@section('title', 'Pemeriksaan Mutu')
@section('crumb', 'Pemeriksaan Mutu')

@section('content')

    <div class="page-heading">
        <div>
            <span class="eyebrow">PENGENDALIAN KUALITAS</span>
            <h1>Pemeriksaan Mutu</h1>
            <p>Catat dan pantau hasil pemeriksaan homestay.</p>
        </div>
    </div>

    @if(in_array(auth()->user()->role, ['admin', 'quality']))
        <div class="panel-card form-panel mb-3">
            <h5>Catat Pemeriksaan</h5>

            <form method="POST" action="{{ route('quality.store') }}">
                @csrf

                <div class="row g-2">
                    <div class="col-md-3">
                        <select class="form-select" name="homestay_id" required>
                            <option value="">Pilih homestay</option>

                            @foreach($homes as $h)
                                <option value="{{ $h->id }}">
                                    {{ $h->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <input
                            class="form-control"
                            type="date"
                            name="inspection_date"
                            required
                        >
                    </div>

                    <div class="col-md-2">
                        <input
                            class="form-control"
                            type="number"
                            name="score"
                            min="0"
                            max="100"
                            placeholder="Skor 0-100"
                            required
                        >
                    </div>

                    <div class="col-md-2">
                        <select class="form-select" name="status">
                            <option value="passed">Lulus</option>
                            <option value="needs_improvement">Perlu Perbaikan</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <input
                            class="form-control"
                            name="notes"
                            placeholder="Catatan"
                        >
                    </div>
                </div>

                <button class="btn btn-primary mt-3">
                    Simpan Pemeriksaan
                </button>
            </form>
        </div>
    @endif

    <div class="panel-card table-panel">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Homestay</th>
                        <th>Tanggal</th>
                        <th>Skor</th>
                        <th>Hasil</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $x)
                        <tr>
                            <td>{{ $x->homestay?->name }}</td>
                            <td>{{ $x->inspection_date->format('d/m/Y') }}</td>
                            <td>{{ $x->score }}/100</td>
                            <td>{{ $x->status === 'passed' ? 'Lulus' : 'Perlu Perbaikan' }}</td>
                            <td>{{ $x->notes }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary">
                                Belum ada pemeriksaan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $items->links() }}
    </div>

@endsection
