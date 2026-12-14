@extends('layouts.app')

@section('title', 'Ringkasan Operasional')
@section('crumb', 'Ringkasan Operasional')

@section('content')

    <div class="page-heading">
        <div>
            <span class="eyebrow">RINGKASAN OPERASIONAL</span>
            <h1>Selamat datang, {{ auth()->user()->name }}</h1>
            <p>Ikhtisar aktivitas dan data yang dapat Anda akses.</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a class="btn btn-outline-primary" href="{{ asset('offline.html') }}">
                <i class="bi bi-wifi-off me-1"></i>Mode Offline
            </a>

            <span class="date-pill">
                <i class="bi bi-calendar3"></i>
                {{ now()->translatedFormat('d F Y') }}
            </span>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="bi bi-buildings"></i>
                </div>
                <span>Homestay Terdaftar</span>
                <strong>{{ $homestays }}</strong>
                <small>Sesuai cakupan akses akun</small>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon violet">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <span>Total Reservasi</span>
                <strong>{{ $reservationCount }}</strong>
                <small>Data reservasi yang dapat diakses</small>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon cyan">
                    <i class="bi bi-calendar2-check"></i>
                </div>
                <span>Reservasi Aktif</span>
                <strong>{{ $activeReservations }}</strong>
                <small>Belum selesai atau dibatalkan</small>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon amber">
                    <i class="bi bi-wallet2"></i>
                </div>
                <span>Pembayaran Menunggu</span>
                <strong>{{ $pendingPayments }}</strong>
                <small>{{ $overduePayments }} tagihan terlambat</small>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="panel-card">
                <div class="panel-head">
                    <div>
                        <h5>Status Sinkronisasi Offline</h5>
                        <p>Persentase record offline yang berhasil tersimpan di server.</p>
                    </div>
                </div>

                <div class="display-6 fw-bold">
                    {{ $syncRate === null ? 'Belum ada data' : $syncRate.'%' }}
                </div>

                <small class="text-secondary">
                    {{ $syncTotal }} record sinkronisasi tercatat. Target kasus: ≥98%.
                </small>
            </div>
        </div>

        @if(auth()->user()->role === 'admin')
            <div class="col-md-6">
                <div class="panel-card">
                    <div class="panel-head">
                        <div>
                            <h5>Pengukuran MOV Terakhir</h5>
                            <p>Diisi berdasarkan hasil pengukuran aktual pilot.</p>
                        </div>

                        <a href="{{ route('metrics.index') }}" class="btn btn-sm btn-outline-primary">
                            Kelola
                        </a>
                    </div>

                    @if($latestMetric)
                        <div class="row g-2 small">
                            <div class="col-6">
                                M1 Selisih:
                                <b>{{ $latestMetric->record_discrepancy_percent ?? '—' }}%</b>
                            </div>

                            <div class="col-6">
                                M2 Pembayaran:
                                <b>{{ $latestMetric->median_payment_days ?? '—' }} hari</b>
                            </div>

                            <div class="col-6">
                                M3 Tidak patuh:
                                <b>{{ $latestMetric->non_compliance_percent ?? '—' }}%</b>
                            </div>

                            <div class="col-6">
                                M4 Mandiri:
                                <b>{{ $latestMetric->independent_usage_percent ?? '—' }}%</b>
                            </div>

                            <div class="col-6">
                                M5 Biaya:
                                <b>{{ $latestMetric->cost_per_transaction_percent ?? '—' }}%</b>
                            </div>
                        </div>
                    @else
                        <p class="text-secondary mb-0">
                            Belum ada pengukuran aktual. Isi melalui menu MOV Pilot.
                        </p>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="panel-card">
                <div class="panel-head">
                    <div>
                        <h5>Akses Modul</h5>
                        <p>Pilih modul sesuai tugas dan kewenangan akun Anda.</p>
                    </div>
                </div>

                <div class="quick-grid">
                    @if(in_array(auth()->user()->role, ['admin', 'owner', 'assistant']))
                        <a href="{{ route('homestays.index') }}">
                            <i class="bi bi-buildings"></i>
                            <b>Data Homestay</b>
                            <small>Informasi pengelola, kamar, dan kapasitas</small>
                        </a>
                    @endif

                    @if(in_array(auth()->user()->role, ['admin', 'owner', 'assistant', 'agent', 'finance']))
                        <a href="{{ route('reservations.index') }}">
                            <i class="bi bi-calendar-check"></i>
                            <b>Reservasi</b>
                            <small>Pemesanan dan status reservasi</small>
                        </a>
                    @endif

                    <a href="{{ route('tariffs.index') }}">
                        <i class="bi bi-tags"></i>
                        <b>Manajemen Tarif</b>
                        <small>Tarif acuan dan dasar penetapan</small>
                    </a>

                    @if(in_array(auth()->user()->role, ['admin', 'finance', 'owner']))
                        <a href="{{ route('payments.index') }}">
                            <i class="bi bi-wallet2"></i>
                            <b>Pembayaran</b>
                            <small>Pemantauan status transaksi</small>
                        </a>
                    @endif

                    @if(in_array(auth()->user()->role, ['admin', 'quality']))
                        <a href="{{ route('quality.index') }}">
                            <i class="bi bi-clipboard2-check"></i>
                            <b>Inspeksi Mutu</b>
                            <small>Catatan hasil pemeriksaan</small>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel-card welcome-panel">
                <div class="welcome-art">
                    <i class="bi bi-diagram-3"></i>
                </div>

                <h5>DesaWisata Digital</h5>

                <p>
                    Sistem untuk pencatatan reservasi, pengelolaan homestay, pemantauan pembayaran, tarif, dan pengendalian mutu.
                </p>

                <span class="role-chip">
                    {{ auth()->user()->role_label }}
                </span>
            </div>
        </div>
    </div>

@endsection
