<?php $__env->startSection('title', 'Reservasi'); ?>

<?php $__env->startSection('crumb', 'Reservasi'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-heading">
    <div>
        <span class="eyebrow">TRANSAKSI</span>
        <h1>Data Reservasi</h1>
        <p>Pantau pemesanan, periode menginap, kunjungan, dan status reservasi.</p>
    </div>

    <?php if(in_array(auth()->user()->role, ['admin', 'owner', 'assistant', 'agent'])): ?>
        <a class="btn btn-primary" href="<?php echo e(route('reservations.create')); ?>">
            Buat Reservasi
        </a>
    <?php endif; ?>
</div>

<div class="panel-card table-panel">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Kode / QR</th>
                    <th>Tamu</th>
                    <th>Homestay</th>
                    <th>Periode</th>
                    <th>Tamu</th>
                    <th>Estimasi</th>
                    <th>Aktual</th>
                    <th>Tarif/Malam</th>
                    <th>Status</th>

                    <?php if(in_array(auth()->user()->role, ['admin', 'owner'])): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; ?>
                <?php $__currentLoopData = $items; ?>
                <?php $__env->addLoop($__currentLoopData); ?>

                <?php foreach($__currentLoopData as $x): ?>
                    <?php
                    $__env->incrementLoopIndices();
                    $loop = $__env->getLastLoop();
                    $__empty_1 = false;
                    ?>

                    <tr>
                        <td>
                            <b><?php echo e($x->code); ?></b>

                            <div class="reservation-qr my-1" data-url="<?php echo e(route('reservations.verify', $x->qr_token)); ?>"></div>

                            <a
                                class="d-block small"
                                href="<?php echo e(route('reservations.verify', $x->qr_token)); ?>"
                                target="_blank"
                                rel="noopener"
                            >
                                Buka verifikasi
                            </a>
                        </td>

                        <td>
                            <?php echo e($x->guest_name); ?>
                            <small class="d-block text-secondary">
                                <?php echo e($x->guest_phone); ?>
                            </small>
                        </td>

                        <td><?php echo e($x->homestay?->name); ?></td>

                        <td>
                            <?php echo e($x->check_in->format('d/m/Y')); ?>
                            –
                            <?php echo e($x->check_out->format('d/m/Y')); ?>
                        </td>

                        <td><?php echo e($x->guests); ?></td>
                        <td><?php echo e($x->estimated_visitors ?? '—'); ?></td>
                        <td><?php echo e($x->actual_visitors ?? 'Belum dicatat'); ?></td>

                        <td>
                            Rp <?php echo e(number_format($x->rate, 0, ',', '.')); ?>
                        </td>

                        <td>
                            <span class="status <?php echo e($x->status === 'active' ? 'ok' : 'muted'); ?>">
                                <?php echo e([
                                    'active' => 'Aktif',
                                    'cancelled' => 'Dibatalkan',
                                    'completed' => 'Selesai'
                                ][$x->status] ?? $x->status); ?>
                            </span>
                        </td>

                        <?php if(in_array(auth()->user()->role, ['admin', 'owner'])): ?>
                            <td class="d-flex flex-column gap-2">

                                <form method="POST" action="<?php echo e(route('reservations.status', $x)); ?>" class="d-flex gap-1">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>

                                    <select name="status" class="form-select form-select-sm">
                                        <option value="active" <?php if($x->status === 'active'): echo 'selected'; endif; ?>>
                                            Aktif
                                        </option>

                                        <option value="completed" <?php if($x->status === 'completed'): echo 'selected'; endif; ?>>
                                            Selesai
                                        </option>

                                        <option value="cancelled" <?php if($x->status === 'cancelled'): echo 'selected'; endif; ?>>
                                            Dibatalkan
                                        </option>
                                    </select>

                                    <button class="btn btn-sm btn-light">
                                        Simpan
                                    </button>
                                </form>

                                <form method="POST" action="<?php echo e(route('reservations.visitors', $x)); ?>" class="d-flex gap-1">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>

                                    <input
                                        type="number"
                                        min="0"
                                        max="5000"
                                        name="actual_visitors"
                                        value="<?php echo e($x->actual_visitors); ?>"
                                        class="form-control form-control-sm"
                                        placeholder="Aktual"
                                        required
                                    >

                                    <button class="btn btn-sm btn-outline-primary">
                                        Catat
                                    </button>
                                </form>

                            </td>
                        <?php endif; ?>
                    </tr>

                <?php endforeach; ?>

                <?php $__env->popLoop(); ?>
                <?php $loop = $__env->getLastLoop(); ?>

                <?php if ($__empty_1): ?>
                    <tr>
                        <td colspan="10" class="text-center text-secondary py-5">
                            Belum ada reservasi.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>
    </div>

    <?php echo e($items->links()); ?>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    document.querySelectorAll('.reservation-qr').forEach(function (el) {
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
    .reservation-qr {
        width: 76px;
        min-height: 76px;
    }

    .reservation-qr img {
        display: block;
    }
</style>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php /**PATH C:\xampp\htdocs\desawisata-digital\resources\views/reservations/index.blade.php ENDPATH**/ ?>
