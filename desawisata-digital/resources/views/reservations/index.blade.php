@extends('layouts.app')
@section('title','Reservasi')
@section('crumb','Reservasi')
@section('content')
<div class="page-heading"><div><span class="eyebrow">TRANSAKSI</span><h1>Data Reservasi</h1><p>Pantau pemesanan, periode menginap, kunjungan, dan status reservasi.</p></div>@if(in_array(auth()->user()->role,['admin','owner','assistant','agent']))<a class="btn btn-primary" href="{{ route('reservations.create') }}">Buat Reservasi</a>@endif</div>
<div class="panel-card table-panel"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Kode / QR</th><th>Tamu</th><th>Homestay</th><th>Periode</th><th>Tamu</th><th>Estimasi</th><th>Aktual</th><th>Tarif/Malam</th><th>Status</th>@if(in_array(auth()->user()->role,['admin','owner']))<th>Aksi</th>@endif</tr></thead><tbody>
@forelse($items as $x)
<tr>
<td><b>{{ $x->code }}</b><div class="reservation-qr my-1" data-url="{{ route('reservations.verify',$x->qr_token) }}"></div><a class="d-block small" href="{{ route('reservations.verify',$x->qr_token) }}" target="_blank" rel="noopener">Buka verifikasi</a></td>
<td>{{ $x->guest_name }}<small class="d-block text-secondary">{{ $x->guest_phone }}</small></td>
<td>{{ $x->homestay?->name }}</td><td>{{ $x->check_in->format('d/m/Y') }} – {{ $x->check_out->format('d/m/Y') }}</td>
<td>{{ $x->guests }}</td><td>{{ $x->estimated_visitors ?? '—' }}</td><td>{{ $x->actual_visitors ?? 'Belum dicatat' }}</td>
<td>Rp {{ number_format($x->rate,0,',','.') }}</td>
<td><span class="status {{ $x->status==='active'?'ok':'muted' }}">{{ ['active'=>'Aktif','cancelled'=>'Dibatalkan','completed'=>'Selesai'][$x->status]??$x->status }}</span></td>
@if(in_array(auth()->user()->role,['admin','owner']))
<td class="d-flex flex-column gap-2">
<form method="POST" action="{{ route('reservations.status',$x) }}" class="d-flex gap-1">@csrf @method('PATCH')<select name="status" class="form-select form-select-sm"><option value="active" @selected($x->status==='active')>Aktif</option><option value="completed" @selected($x->status==='completed')>Selesai</option><option value="cancelled" @selected($x->status==='cancelled')>Dibatalkan</option></select><button class="btn btn-sm btn-light">Simpan</button></form>
<form method="POST" action="{{ route('reservations.visitors',$x) }}" class="d-flex gap-1">@csrf @method('PATCH')<input type="number" min="0" max="5000" name="actual_visitors" value="{{ $x->actual_visitors }}" class="form-control form-control-sm" placeholder="Aktual" required><button class="btn btn-sm btn-outline-primary">Catat</button></form>
</td>@endif
</tr>
@empty<tr><td colspan="10" class="text-center text-secondary py-5">Belum ada reservasi.</td></tr>@endforelse
</tbody></table></div>{{ $items->links() }}</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
document.querySelectorAll('.reservation-qr').forEach(function (el) {
    if (window.QRCode) new QRCode(el, { text: el.dataset.url, width: 76, height: 76, correctLevel: QRCode.CorrectLevel.M });
});
</script>
<style>.reservation-qr{width:76px;min-height:76px}.reservation-qr img{display:block}</style>
@endsection
