@extends('layouts.app')

@section('title', 'Data Homestay')
@section('crumb', 'Data Homestay')

@section('content')

    <div class="page-heading">
        <div>
            <span class="eyebrow">DATA UTAMA</span>
            <h1>Data Homestay</h1>
            <p>Kelola informasi pengelola, lokasi, kamar, dan kapasitas tamu.</p>
        </div>

        @if(in_array(auth()->user()->role, ['admin', 'owner', 'assistant']))
            <a class="btn btn-primary" href="{{ route('homestays.create') }}">
                <i class="bi bi-plus-lg me-1"></i>Tambah Homestay
            </a>
        @endif
    </div>

    <div class="panel-card table-panel">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Nama Homestay</th>
                        <th>QR Verifikasi</th>
                        <th>Pengelola</th>
                        <th>Kecamatan</th>
                        <th>Tipe</th>
                        <th>Kamar</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $x)
                        <tr>
                            <td>
                                <b>{{ $x->name }}</b>
                                <small class="d-block text-secondary">{{ $x->address }}</small>
                            </td>

                            <td>
                                <div class="homestay-qr" data-url="{{ route('homestays.verify', $x->qr_token) }}"></div>
                                <a class="small" target="_blank" rel="noopener" href="{{ route('homestays.verify', $x->qr_token) }}">
                                    Buka verifikasi
                                </a>
                            </td>

                            <td>{{ $x->owner?->name }}</td>
                            <td>{{ $x->district }}</td>
                            <td>{{ $x->type }}</td>
                            <td>{{ $x->rooms }}</td>
                            <td>{{ $x->max_guests }} tamu</td>

                            <td>
                                <span class="status {{ $x->status === 'active' ? 'ok' : 'muted' }}">
                                    {{ $x->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>

                            <td>
                                @if(auth()->user()->role === 'admin' || (auth()->user()->role === 'owner' && $x->owner_id === auth()->id()) || (auth()->user()->role === 'assistant' && $x->district === auth()->user()->district))
                                    <a href="{{ route('homestays.edit', $x) }}" class="btn btn-sm btn-light">
                                        Edit
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-secondary py-5">
                                Belum ada data homestay.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $items->links() }}
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <script>
        document.querySelectorAll('.homestay-qr').forEach(el => {
            if (window.QRCode) {
                new QRCode(el, {
                    text: el.dataset.url,
                    width: 76,
                    height: 76,
                    correctLevel: QRCode.CorrectLevel.M
                });
            }
        });
    </script>

    <style>
        .homestay-qr {
            width: 76px;
            min-height: 76px;
        }

        .homestay-qr img {
            display: block;
        }
    </style>

@endsection
