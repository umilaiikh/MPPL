@extends('layouts.app')

@section('title', 'Pembayaran')
@section('crumb', 'Pembayaran')

@section('content')
<div class="page-heading">
    <div>
        <span class="eyebrow">KEUANGAN</span>
        <h1>Pemantauan Pembayaran</h1>
        <p>Pantau pencatatan, umur tagihan, dan status pembayaran reservasi.</p>
    </div>
</div>

<div class="alert alert-warning">
    {{ $overdueCount }} tagihan belum dibayar telah melewati tanggal jatuh tempo.
</div>

@if(in_array(auth()->user()->role, ['admin', 'finance'], true))
    <div class="panel-card form-panel mb-3">
        <h5>Catat Pembayaran</h5>

        <form method="POST" action="{{ route('payments.store') }}">
            @csrf

            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label">Reservasi</label>
                    <select class="form-select" name="reservation_id" required>
                        <option value="">Pilih reservasi</option>
                        @foreach($reservations as $r)
                            <option value="{{ $r->id }}">
                                {{ $r->code }} — {{ $r->guest_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Jumlah (Rp)</label>
                    <input class="form-control" name="amount" type="number" min="1" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Metode</label>
                    <select class="form-select" name="method" required>
                        <option value="transfer">Transfer</option>
                        <option value="cash">Tunai</option>
                        <option value="other">Lainnya</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Jatuh Tempo</label>
                    <input class="form-control" name="due_date" type="date">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Referensi</label>
                    <input class="form-control" name="reference">
                </div>
            </div>

            <button class="btn btn-primary mt-3" type="submit">
                Catat Pembayaran
            </button>
        </form>
    </div>
@endif

<div class="panel-card table-panel">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Reservasi</th>
                    <th>Tamu</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Jatuh Tempo</th>
                    <th>Umur Tagihan</th>
                    <th>Status</th>
                    <th>Pengingat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($items as $x)
                    <tr>
                        <td>{{ $x->reservation?->code }}</td>
                        <td>{{ $x->reservation?->guest_name }}</td>
                        <td>Rp {{ number_format($x->amount, 0, ',', '.') }}</td>
                        <td>
                            {{ ['transfer' => 'Transfer', 'cash' => 'Tunai', 'other' => 'Lainnya'][$x->method] ?? $x->method }}
                        </td>
                        <td>{{ $x->due_date?->format('d/m/Y') ?? '—' }}</td>
                        <td>{{ $x->aging_label }}</td>
                        <td>
                            {{ ['pending' => 'Menunggu', 'paid' => 'Lunas', 'rejected' => 'Ditolak'][$x->status] ?? $x->status }}
                        </td>
                        <td>{{ $x->reminders_count }} kali</td>
                        <td>
                            @if(in_array(auth()->user()->role, ['admin', 'finance'], true) && $x->status === 'pending')
                                <form method="POST" action="{{ route('payments.verify', $x) }}" class="d-flex gap-1">
                                    @csrf
                                    @method('PATCH')

                                    <button name="status" value="paid" class="btn btn-sm btn-success" type="submit">
                                        Verifikasi
                                    </button>
                                    <button name="status" value="rejected" class="btn btn-sm btn-outline-danger" type="submit">
                                        Tolak
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-secondary">
                            Belum ada transaksi.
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
