<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>Verifikasi Reservasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <main class="container py-5" style="max-width:680px">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">

                <span class="badge text-bg-success mb-3">
                    Reservasi terdaftar
                </span>

                <h1 class="h3">
                    <?php echo e($reservation->code); ?>
                </h1>

                <p class="text-secondary">
                    Kode reservasi terverifikasi pada sistem DesaWisata Digital.
                </p>

                <hr>

                <dl class="row">
                    <dt class="col-sm-4">Homestay</dt>
                    <dd class="col-sm-8">
                        <?php echo e($reservation->homestay->name); ?>
                    </dd>

                    <dt class="col-sm-4">Periode</dt>
                    <dd class="col-sm-8">
                        <?php echo e($reservation->check_in->format('d/m/Y')); ?>
                        –
                        <?php echo e($reservation->check_out->format('d/m/Y')); ?>
                    </dd>

                    <dt class="col-sm-4">Jumlah tamu</dt>
                    <dd class="col-sm-8">
                        <?php echo e($reservation->guests); ?>
                    </dd>

                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">
                        <?php echo e([
                            'active' => 'Aktif',
                            'cancelled' => 'Dibatalkan',
                            'completed' => 'Selesai'
                        ][$reservation->status] ?? $reservation->status); ?>
                    </dd>
                </dl>

                <p class="small text-secondary mb-0">
                    Demi privasi, nama dan nomor telepon tamu tidak ditampilkan pada halaman publik.
                </p>

            </div>
        </div>
    </main>

</body>
</html>

<?php /**PATH C:\xampp\htdocs\desawisata-digital\resources\views/public/verify-reservation.blade.php ENDPATH**/ ?>
