@extends('layouts.app')

@section('title', 'MOV Pilot')
@section('crumb', 'MOV Pilot')

@section('content')

    <div class="page-heading">
        <div>
            <span class="eyebrow">PENGUKURAN HASIL</span>
            <h1>Monitoring MOV Pilot</h1>
            <p>Pilih periode pengukuran. M2, M3, dan M4 dihitung dari data aplikasi; M1 dan M5 dilengkapi dengan data validasi.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali input berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="panel-card form-panel mb-3">
        <h5>Hitung hasil pengukuran</h5>
        <p class="text-secondary small mb-3">
            Sistem mengambil data berdasarkan rentang tanggal yang dipilih. Angka yang belum memiliki sumber data tidak akan dibuat-buat dan akan disimpan sebagai belum tersedia.
        </p>

        <form method="POST" action="{{ route('metrics.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="period_start" class="form-label">Tanggal awal periode</label>
                    <input
                        id="period_start"
                        type="date"
                        name="period_start"
                        class="form-control"
                        value="{{ old('period_start') }}"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label for="period_end" class="form-label">Tanggal akhir periode</label>
                    <input
                        id="period_end"
                        type="date"
                        name="period_end"
                        class="form-control"
                        value="{{ old('period_end') }}"
                        required
                    >
                </div>
            </div>

            <hr class="my-4">

            <h6 class="mb-1">M1 · Validasi selisih catatan</h6>
            <p class="text-secondary small">Masukkan hasil pemeriksaan sampel catatan. Sistem menghitung persentase selisihnya.</p>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="m1_sample_count" class="form-label">Jumlah sampel yang diperiksa</label>
                    <input
                        id="m1_sample_count"
                        type="number"
                        name="m1_sample_count"
                        class="form-control"
                        min="0"
                        step="1"
                        value="{{ old('m1_sample_count') }}"
                        placeholder="Contoh: 40"
                    >
                </div>
                <div class="col-md-6">
                    <label for="m1_mismatch_count" class="form-label">Jumlah sampel yang memiliki selisih</label>
                    <input
                        id="m1_mismatch_count"
                        type="number"
                        name="m1_mismatch_count"
                        class="form-control"
                        min="0"
                        step="1"
                        value="{{ old('m1_mismatch_count') }}"
                        placeholder="Contoh: 2"
                    >
                </div>
            </div>

            <hr class="my-4">

            <h6 class="mb-1">M5 · Data biaya transaksi</h6>
            <p class="text-secondary small">Masukkan total biaya operasional aktual periode ini dan baseline biaya per transaksi sebelum pilot. Jumlah reservasi aktif/selesai dihitung otomatis.</p>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="actual_operational_cost" class="form-label">Total biaya operasional aktual (Rp)</label>
                    <input
                        id="actual_operational_cost"
                        type="number"
                        name="actual_operational_cost"
                        class="form-control"
                        min="0"
                        step="0.01"
                        value="{{ old('actual_operational_cost') }}"
                        placeholder="Contoh: 500000"
                    >
                </div>
                <div class="col-md-6">
                    <label for="baseline_cost_per_transaction" class="form-label">Baseline biaya per transaksi (Rp)</label>
                    <input
                        id="baseline_cost_per_transaction"
                        type="number"
                        name="baseline_cost_per_transaction"
                        class="form-control"
                        min="0.01"
                        step="0.01"
                        value="{{ old('baseline_cost_per_transaction') }}"
                        placeholder="Contoh: 25000"
                    >
                </div>
            </div>

            <hr class="my-4">

            <h6 class="mb-1">Indikator yang dihitung otomatis</h6>
            <div class="row g-3 mt-1">
                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <strong>M2 · Median pembayaran</strong>
                        <p class="small text-secondary mb-0">Median hari dari check-out sampai pelunasan diverifikasi, untuk reservasi yang sudah lunas pada periode tersebut.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <strong>M3 · Ketidakpatuhan</strong>
                        <p class="small text-secondary mb-0">Persentase inspeksi berstatus perlu perbaikan dibanding seluruh inspeksi pada periode tersebut.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <strong>M4 · Penggunaan mandiri</strong>
                        <p class="small text-secondary mb-0">Persentase owner aktif dengan homestay aktif yang memiliki aktivitas tercatat di audit log.</p>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <label for="notes" class="form-label">Catatan / sumber pengukuran</label>
                <textarea id="notes" name="notes" class="form-control" rows="2" maxlength="2000" placeholder="Tuliskan sumber data validasi M1, rincian biaya M5, atau catatan lain.">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary mt-3">
                Hitung &amp; Simpan Pengukuran
            </button>
        </form>
    </div>

    <div class="panel-card table-panel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="mb-1">Riwayat hasil pengukuran</h5>
                <p class="text-secondary small mb-0">Nilai merupakan snapshot hasil perhitungan saat tombol simpan ditekan.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>M1 Selisih</th>
                        <th>M2 Pembayaran</th>
                        <th>M3 Tidak patuh</th>
                        <th>M4 Mandiri</th>
                        <th>M5 Biaya</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $m)
                        <tr>
                            <td>
                                <strong>{{ $m->period_start ? $m->period_start->format('d/m/Y') : '—' }}</strong>
                                <div class="small text-secondary">s.d. {{ $m->period_end->format('d/m/Y') }}</div>
                            </td>
                            <td>
                                @if ($m->record_discrepancy_percent !== null)
                                    {{ number_format((float) $m->record_discrepancy_percent, 2, ',', '.') }}%
                                    <div class="small text-secondary">{{ $m->m1_mismatch_count ?? '—' }} / {{ $m->m1_sample_count ?? '—' }} sampel</div>
                                @else
                                    <span class="text-secondary">Belum tersedia</span>
                                @endif
                            </td>
                            <td>
                                @if ($m->median_payment_days !== null)
                                    {{ number_format((float) $m->median_payment_days, 2, ',', '.') }} hari
                                    <div class="small text-secondary">{{ $m->m2_payment_count ?? 0 }} reservasi lunas</div>
                                @else
                                    <span class="text-secondary">Belum tersedia</span>
                                    <div class="small text-secondary">{{ $m->m2_payment_count ?? 0 }} reservasi lunas</div>
                                @endif
                            </td>
                            <td>
                                @if ($m->non_compliance_percent !== null)
                                    {{ number_format((float) $m->non_compliance_percent, 2, ',', '.') }}%
                                    <div class="small text-secondary">{{ $m->m3_inspection_count ?? 0 }} inspeksi</div>
                                @else
                                    <span class="text-secondary">Belum tersedia</span>
                                    <div class="small text-secondary">{{ $m->m3_inspection_count ?? 0 }} inspeksi</div>
                                @endif
                            </td>
                            <td>
                                @if ($m->independent_usage_percent !== null)
                                    {{ number_format((float) $m->independent_usage_percent, 2, ',', '.') }}%
                                    <div class="small text-secondary">{{ $m->m4_active_owner_count ?? 0 }} / {{ $m->m4_total_owner_count ?? 0 }} owner</div>
                                @else
                                    <span class="text-secondary">Belum tersedia</span>
                                    <div class="small text-secondary">{{ $m->m4_active_owner_count ?? 0 }} / {{ $m->m4_total_owner_count ?? 0 }} owner</div>
                                @endif
                            </td>
                            <td>
                                @if ($m->cost_per_transaction_percent !== null)
                                    {{ number_format((float) $m->cost_per_transaction_percent, 2, ',', '.') }}%
                                    <div class="small text-secondary">{{ $m->m5_transaction_count ?? 0 }} reservasi</div>
                                @else
                                    <span class="text-secondary">Belum tersedia</span>
                                    <div class="small text-secondary">{{ $m->m5_transaction_count ?? 0 }} reservasi</div>
                                @endif
                            </td>
                            <td>{{ $m->notes ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">
                                Belum ada pengukuran MOV.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $items->links() }}
    </div>

@endsection
