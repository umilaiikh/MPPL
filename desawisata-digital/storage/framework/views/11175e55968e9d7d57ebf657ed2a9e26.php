<?php $__env->startSection('title', 'Manajemen Tarif'); ?>

<?php $__env->startSection('crumb', 'Manajemen Tarif'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-heading">
    <div>
        <span class="eyebrow">DATA ACUAN</span>
        <h1>Manajemen Tarif</h1>
        <p>Tarif resmi, rentang penetapan, dasar kebijakan, dan histori perubahan.</p>
    </div>
</div>

<?php if(auth()->user()->role === 'admin'): ?>
    <div class="panel-card form-panel mb-3">
        <h5 class="mb-3">Tambah Tarif</h5>

        <form method="POST" action="<?php echo e(route('tariffs.store')); ?>">
            <?php echo csrf_field(); ?>

            <div class="row g-2">
                <div class="col-md-3">
                    <input class="form-control" name="name" placeholder="Nama tipe" required>
                </div>

                <div class="col-md-2">
                    <input class="form-control" type="number" min="1" name="amount" placeholder="Tarif acuan" required>
                </div>

                <div class="col-md-2">
                    <input class="form-control" type="number" min="0" name="min_amount" placeholder="Batas bawah" required>
                </div>

                <div class="col-md-2">
                    <input class="form-control" type="number" min="0" name="max_amount" placeholder="Batas atas" required>
                </div>

                <div class="col-md-3">
                    <input class="form-control" name="basis" placeholder="Dasar penetapan" required>
                </div>
            </div>

            <button class="btn btn-primary mt-3">
                Simpan Tarif
            </button>
        </form>
    </div>
<?php endif; ?>

<div class="panel-card table-panel">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Tipe</th>
                    <th>Tarif Acuan</th>
                    <th>Rentang</th>
                    <th>Dasar Penetapan</th>
                    <th>Riwayat Perubahan</th>

                    <?php if(auth()->user()->role === 'admin'): ?>
                        <th>Kelola</th>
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
                            <b><?php echo e($x->name); ?></b>
                        </td>

                        <td>
                            Rp <?php echo e(number_format($x->amount, 0, ',', '.')); ?>
                        </td>

                        <td>
                            Rp <?php echo e(number_format($x->min_amount, 0, ',', '.')); ?>
                            –
                            Rp <?php echo e(number_format($x->max_amount, 0, ',', '.')); ?>
                        </td>

                        <td>
                            <?php echo e($x->basis); ?>
                        </td>

                        <td>
                            <details>
                                <summary>
                                    <?php echo e($x->histories->count()); ?> catatan
                                </summary>

                                <div class="small mt-2">
                                    <?php $__currentLoopData = $x->histories; ?>
                                    <?php $__env->addLoop($__currentLoopData); ?>

                                    <?php foreach($__currentLoopData as $history): ?>

                                        <?php
                                        $__env->incrementLoopIndices();
                                        $loop = $__env->getLastLoop();
                                        ?>

                                        <div class="border-bottom py-2">
                                            <b>
                                                <?php echo e($history->created_at?->format('d/m/Y H:i')); ?>
                                            </b>
                                            <br>

                                            Rp <?php echo e(number_format($history->amount, 0, ',', '.')); ?>
                                            (<?php echo e($history->min_amount); ?>–<?php echo e($history->max_amount); ?>)
                                            <br>

                                            <?php echo e($history->basis); ?>
                                            <br>

                                            <span class="text-secondary">
                                                <?php echo e($history->change_note); ?>
                                            </span>
                                        </div>

                                    <?php endforeach; ?>

                                    <?php $__env->popLoop(); ?>
                                    <?php $loop = $__env->getLastLoop(); ?>
                                </div>
                            </details>
                        </td>

                        <?php if(auth()->user()->role === 'admin'): ?>
                            <td>
                                <details>
                                    <summary class="btn btn-sm btn-outline-primary">
                                        Ubah tarif
                                    </summary>

                                    <form
                                        class="mt-2"
                                        method="POST"
                                        action="<?php echo e(route('tariffs.update', $x)); ?>"
                                    >
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>

                                        <input
                                            class="form-control form-control-sm mb-1"
                                            name="name"
                                            value="<?php echo e($x->name); ?>"
                                            required
                                        >

                                        <input
                                            class="form-control form-control-sm mb-1"
                                            type="number"
                                            name="amount"
                                            value="<?php echo e($x->amount); ?>"
                                            min="1"
                                            required
                                        >

                                        <input
                                            class="form-control form-control-sm mb-1"
                                            type="number"
                                            name="min_amount"
                                            value="<?php echo e($x->min_amount); ?>"
                                            min="0"
                                            required
                                        >

                                        <input
                                            class="form-control form-control-sm mb-1"
                                            type="number"
                                            name="max_amount"
                                            value="<?php echo e($x->max_amount); ?>"
                                            min="0"
                                            required
                                        >

                                        <input
                                            class="form-control form-control-sm mb-1"
                                            name="basis"
                                            value="<?php echo e($x->basis); ?>"
                                            required
                                        >

                                        <textarea
                                            class="form-control form-control-sm mb-1"
                                            name="change_note"
                                            placeholder="Alasan perubahan"
                                            rows="2"
                                        ></textarea>

                                        <button class="btn btn-sm btn-primary">
                                            Simpan perubahan
                                        </button>
                                    </form>
                                </details>
                            </td>
                        <?php endif; ?>
                    </tr>

                <?php endforeach; ?>

                <?php $__env->popLoop(); ?>
                <?php $loop = $__env->getLastLoop(); ?>

                <?php if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-secondary">
                            Belum ada tarif.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>
    </div>

    <?php echo e($items->links()); ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<?php /**PATH C:\xampp\htdocs\desawisata-digital\resources\views/tariffs/index.blade.php ENDPATH**/ ?>
