<?php $__env->startSection('title', 'Pemeriksaan Mutu'); ?>

<?php $__env->startSection('crumb', 'Pemeriksaan Mutu'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-heading">
    <div>
        <span class="eyebrow">PENGENDALIAN KUALITAS</span>
        <h1>Pemeriksaan Mutu</h1>
        <p>Catat dan pantau hasil pemeriksaan homestay.</p>
    </div>
</div>

<?php if(in_array(auth()->user()->role, ['admin', 'quality'])): ?>

    <div class="panel-card form-panel mb-3">
        <h5>Catat Pemeriksaan</h5>

        <form method="POST" action="<?php echo e(route('quality.store')); ?>">
            <?php echo csrf_field(); ?>

            <div class="row g-2">
                <div class="col-md-3">
                    <select class="form-select" name="homestay_id" required>
                        <option value="">Pilih homestay</option>

                        <?php $__currentLoopData = $homes; ?>
                        <?php $__env->addLoop($__currentLoopData); ?>

                        <?php foreach($__currentLoopData as $h): ?>
                            <?php
                            $__env->incrementLoopIndices();
                            $loop = $__env->getLastLoop();
                            ?>

                            <option value="<?php echo e($h->id); ?>">
                                <?php echo e($h->name); ?>
                            </option>

                        <?php endforeach; ?>

                        <?php $__env->popLoop(); ?>
                        <?php $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <input class="form-control" type="date" name="inspection_date" required>
                </div>

                <div class="col-md-2">
                    <input class="form-control" type="number" name="score" min="0" max="100" placeholder="Skor 0-100" required>
                </div>

                <div class="col-md-2">
                    <select class="form-select" name="status">
                        <option value="passed">Lulus</option>
                        <option value="needs_improvement">Perlu Perbaikan</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <input class="form-control" name="notes" placeholder="Catatan">
                </div>
            </div>

            <button class="btn btn-primary mt-3">
                Simpan Pemeriksaan
            </button>
        </form>
    </div>

<?php endif; ?>

<div class="panel-card table-panel">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Homestay</th>
                    <th>Tanggal</th>
                    <th>Skor</th>
                    <th>Hasil</th>
                    <th>Catatan</th>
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
                        <td><?php echo e($x->homestay?->name); ?></td>
                        <td><?php echo e($x->inspection_date->format('d/m/Y')); ?></td>
                        <td><?php echo e($x->score); ?>/100</td>
                        <td><?php echo e($x->status === 'passed' ? 'Lulus' : 'Perlu Perbaikan'); ?></td>
                        <td><?php echo e($x->notes); ?></td>
                    </tr>

                <?php endforeach; ?>

                <?php $__env->popLoop(); ?>
                <?php $loop = $__env->getLastLoop(); ?>

                <?php if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-secondary">
                            Belum ada pemeriksaan.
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
