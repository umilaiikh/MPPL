<?php $__env->startSection('title', 'Riwayat Audit'); ?>

<?php $__env->startSection('crumb', 'Riwayat Audit'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-heading">
    <div>
        <span class="eyebrow">AKUNTABILITAS</span>
        <h1>Riwayat Audit</h1>
        <p>Riwayat aktivitas yang tercatat pada aplikasi.</p>
    </div>
</div>

<div class="panel-card table-panel">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Pengguna</th>
                    <th>Aktivitas</th>
                    <th>Modul</th>
                    <th>Deskripsi</th>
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
                        <td><?php echo e($x->created_at); ?></td>
                        <td><?php echo e($x->actor_name); ?></td>
                        <td><?php echo e($x->action); ?></td>
                        <td><?php echo e($x->entity); ?></td>
                        <td><?php echo e($x->description); ?></td>
                    </tr>

                <?php endforeach; ?>

                <?php $__env->popLoop(); ?>
                <?php $loop = $__env->getLastLoop(); ?>

                <?php if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-secondary">
                            Belum ada aktivitas.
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

<?php /**PATH C:\xampp\htdocs\desawisata-digital\resources\views/audit/index.blade.php ENDPATH**/ ?>
