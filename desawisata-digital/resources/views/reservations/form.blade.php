@extends('layouts.app')

@section('title', 'Buat Reservasi')
@section('crumb', 'Reservasi')

@section('content')

    <div class="page-heading">
        <div>
            <span class="eyebrow">TRANSAKSI BARU</span>
            <h1>Buat Reservasi</h1>
            <p>Proses pencatatan reservasi dalam tiga langkah.</p>
        </div>
    </div>

    <div class="panel-card form-panel">
        <div class="step-indicator" id="stepIndicator">
            <span class="current">01 <small>Data Tamu</small></span>
            <span>02 <small>Detail Menginap</small></span>
            <span>03 <small>Konfirmasi</small></span>
        </div>

        <form id="reservationWizard" method="POST" action="{{ route('reservations.store') }}">
            @csrf

            <section class="wizard-step">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Nama Tamu</label>
                        <input class="form-control" name="guest_name" required maxlength="150">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Nomor Telepon</label>
                        <input class="form-control" name="guest_phone" required maxlength="30">
                    </div>
                </div>
            </section>

            <section class="wizard-step d-none">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Homestay</label>
                        <select class="form-select" name="homestay_id" required>
                            <option value="">Pilih homestay</option>

                            @foreach($homes as $h)
                                <option value="{{ $h->id }}" data-capacity="{{ $h->max_guests }}">
                                    {{ $h->name }} — {{ $h->district }} (maks. {{ $h->max_guests }} tamu)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Check-in</label>
                        <input class="form-control" type="date" name="check_in" min="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tanggal Check-out</label>
                        <input class="form-control" type="date" name="check_out" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Jumlah Tamu</label>
                        <input class="form-control" type="number" name="guests" min="1" max="500" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Estimasi Pengunjung</label>
                        <input class="form-control" type="number" name="estimated_visitors" min="0" max="5000" placeholder="Opsional">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Nomor Kamar</label>
                        <input class="form-control" type="number" name="room_no" min="1" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tarif Resmi</label>
                        <select class="form-select" name="tariff_id" id="tariffSelect" required>
                            <option value="">Pilih tarif</option>

                            @foreach($tariffs as $t)
                                <option value="{{ $t->id }}" data-amount="{{ $t->amount }}">
                                    {{ $t->name }} — Rp {{ number_format($t->amount,0,',','.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <textarea class="form-control" name="notes" rows="2"></textarea>
                    </div>

                    <div class="col-12">
                        <div class="alert alert-info mb-0" id="capacityInfo">
                            Pilih homestay untuk melihat kapasitas maksimal.
                        </div>
                    </div>
                </div>
            </section>

            <section class="wizard-step d-none">
                <h5 class="mb-3">Periksa kembali data reservasi</h5>

                <div class="alert alert-info">
                    Pastikan nama tamu, periode menginap, kamar, jumlah tamu, dan tarif sudah benar. Data akan disimpan setelah tombol konfirmasi ditekan.
                </div>

                <p class="small text-secondary">
                    Nomor reservasi akan dibuat otomatis oleh sistem.
                </p>
            </section>

            <div class="form-actions">
                <a href="{{ route('reservations.index') }}" class="btn btn-light">
                    Batal
                </a>

                <button type="button" id="prevStep" class="btn btn-light d-none">
                    Kembali
                </button>

                <button type="button" id="nextStep" class="btn btn-primary">
                    Lanjutkan
                </button>

                <button type="submit" id="submitStep" class="btn btn-primary d-none">
                    Konfirmasi Reservasi
                </button>
            </div>
        </form>
    </div>

    <script>
        (() => {
            const form = document.getElementById('reservationWizard'),
                steps = [...document.querySelectorAll('.wizard-step')],
                labels = [...document.querySelectorAll('#stepIndicator span')];

            let current = 0;

            const prev = document.getElementById('prevStep'),
                next = document.getElementById('nextStep'),
                submit = document.getElementById('submitStep');

            function show() {
                steps.forEach((s, i) => s.classList.toggle('d-none', i !== current));
                labels.forEach((s, i) => s.classList.toggle('current', i === current));

                prev.classList.toggle('d-none', current === 0);
                next.classList.toggle('d-none', current === 2);
                submit.classList.toggle('d-none', current !== 2);
            }

            function valid() {
                for (const el of steps[current].querySelectorAll('input,select,textarea')) {
                    if (!el.checkValidity()) {
                        el.reportValidity();
                        return false;
                    }
                }

                return true;
            }

            next.addEventListener('click', () => {
                if (valid()) {
                    current = Math.min(2, current + 1);
                    show();
                }
            });

            prev.addEventListener('click', () => {
                current = Math.max(0, current - 1);
                show();
            });

            const home = form.elements.homestay_id,
                guest = form.elements.guests,
                info = document.getElementById('capacityInfo');

            function capacity() {
                const opt = home.selectedOptions[0],
                    cap = opt?.dataset.capacity;

                if (cap) {
                    info.textContent = 'Kapasitas maksimal homestay ini ' + cap + ' tamu.';
                    guest.max = cap;

                    if (+guest.value > +cap) {
                        guest.setCustomValidity('Jumlah tamu melebihi kapasitas homestay.');
                    }
                } else {
                    info.textContent = 'Pilih homestay untuk melihat kapasitas maksimal.';
                    guest.removeAttribute('max');
                    guest.setCustomValidity('');
                }
            }

            home.addEventListener('change', capacity);
            guest.addEventListener('input', capacity);

            form.addEventListener('submit', e => {
                if (!valid()) e.preventDefault();
            });

            show();
        })();
    </script>

@endsection
