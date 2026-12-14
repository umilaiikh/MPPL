<?php $__env->startSection('title', 'Data Homestay'); ?>

<?php $__env->startSection('crumb', 'Data Homestay'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-heading">
    <div>
        <span class="eyebrow">DATA UTAMA</span>
        <h1>Data Homestay</h1>
        <p>Kelola informasi pengelola, lokasi, kamar, dan kapasitas tamu.</p>
    </div>

    <?php if(in_array(auth()->user()->role, ['admin', 'owner', 'assistant'])): ?>
        <a class="btn btn-primary" href="<?php echo e(route('homestays.create')); ?>">
            <i class="bi bi-plus-lg me-1"></i>Tambah Homestay
        </a>
    <?php endif; ?>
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
                            <b><?php echo e($x->name); ?></b>
                            <small class="d-block text-secondary">
                                <?php echo e($x->address); ?>
                            </small>
                        </td>

                        <td>
                            <div
                                class="homestay-qr"
                                data-url="<?php echo e(route('homestays.verify', $x->qr_token)); ?>"
                            ></div>

                            <a
                                class="small"
                                target="_blank"
                                rel="noopener"
                                href="<?php echo e(route('homestays.verify', $x->qr_token)); ?>"
                            >
                                Buka verifikasi
                            </a>
                        </td>

                        <td><?php echo e($x->owner?->name); ?></td>
                        <td><?php echo e($x->district); ?></td>
                        <td><?php echo e($x->type); ?></td>
                        <td><?php echo e($x->rooms); ?></td>
                        <td><?php echo e($x->max_guests); ?> tamu</td>

                        <td>
                            <span class="status <?php echo e($x->status === 'active' ? 'ok' : 'muted'); ?>">
                                <?php echo e($x->status === 'active' ? 'Aktif' : 'Nonaktif'); ?>
                            </span>
                        </td>

                        <td>
                            <?php if(auth()->user()->role === 'admin' || (auth()->user()->role === 'owner' && $x->owner_id === auth()->id()) || (auth()->user()->role === 'assistant' && $x->district === auth()->user()->district)): ?>
                                <a href="<?php echo e(route('homestays.edit', $x)); ?>" class="btn btn-sm btn-light">
                                    Edit
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php $__env->popLoop(); ?>
                <?php $loop = $__env->getLastLoop(); ?>

                <?php if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center text-secondary py-5">
                            Belum ada data homestay.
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

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php /**PATH C:\xampp\htdocs\desawisata-digital\resources\views/homestays/index.blade.php ENDPATH**/ ?>
