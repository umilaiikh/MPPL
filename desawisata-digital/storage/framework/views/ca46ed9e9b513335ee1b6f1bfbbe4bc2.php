<?php $__env->startSection('title', 'MOV Pilot'); ?>

<?php $__env->startSection('crumb', 'MOV Pilot'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-heading">
    <div>
        <span class="eyebrow">PENGUKURAN HASIL</span>
        <h1>Monitoring MOV Pilot</h1>
        <p>Masukkan hasil pengukuran aktual. Jangan mengisi angka perkiraan sebagai hasil pilot.</p>
    </div>
</div>

<div class="panel-card form-panel mb-3">
    <h5>Catat hasil pengukuran</h5>

    <form method="POST" action="<?php echo e(route('metrics.store')); ?>">
        <?php echo csrf_field(); ?>

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tanggal akhir periode</label>
                <input type="date" name="period_end" class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">M1 · Selisih catatan (%)</label>
                <input type="number" step="0.01" min="0" max="100" name="record_discrepancy_percent" class="form-control" placeholder="Target ≤ 5">
            </div>

            <div class="col-md-4">
                <label class="form-label">M2 · Median pembayaran (hari)</label>
                <input type="number" step="0.01" min="0" name="median_payment_days" class="form-control" placeholder="Target ≤ 5">
            </div>

            <div class="col-md-4">
                <label class="form-label">M3 · Ketidakpatuhan (%)</label>
                <input type="number" step="0.01" min="0" max="100" name="non_compliance_percent" class="form-control" placeholder="Target ≤ 10">
            </div>

            <div class="col-md-4">
                <label class="form-label">M4 · Penggunaan mandiri (%)</label>
                <input type="number" step="0.01" min="0" max="100" name="independent_usage_percent" class="form-control" placeholder="Target ≥ 80">
            </div>

            <div class="col-md-4">
                <label class="form-label">M5 · Biaya per transaksi (% baseline)</label>
                <input type="number" step="0.01" min="0" max="1000" name="cost_per_transaction_percent" class="form-control" placeholder="Target ≤ 95">
            </div>

            <div class="col-12">
                <label class="form-label">Catatan / sumber pengukuran</label>
                <textarea name="notes" class="form-control" rows="2"></textarea>
            </div>
        </div>

        <button class="btn btn-primary mt-3">
            Simpan Pengukuran
        </button>
    </form>
</div>

<div class="panel-card table-panel">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>M1 Selisih</th>
                    <th>M2 Pembayaran</th>
                    <th>M3 Tidak patuh</th>
                    <th>M4 Mandiri</th>
                    <th>M5 Biaya</th>
                    <th>Catatan</th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; ?>
                <?php $__currentLoopData = $items; ?>
                <?php $__env->addLoop($__currentLoopData); ?>

                <?php foreach($__currentLoopData as $m): ?>
                    <?php
                    $__env->incrementLoopIndices();
                    $loop = $__env->getLastLoop();
                    $__empty_1 = false;
                    ?>

                    <tr>
                        <td>
                            <?php echo e($m->period_end->format('d/m/Y')); ?>
                        </td>

                        <td>
                            <?php echo e($m->record_discrepancy_percent ?? '—'); ?>%
                        </td>

                        <td>
                            <?php echo e($m->median_payment_days ?? '—'); ?> hari
                        </td>

                        <td>
                            <?php echo e($m->non_compliance_percent ?? '—'); ?>%
                        </td>

                        <td>
                            <?php echo e($m->independent_usage_percent ?? '—'); ?>%
                        </td>

                        <td>
                            <?php echo e($m->cost_per_transaction_percent ?? '—'); ?>%
                        </td>

                        <td>
                            <?php echo e($m->notes ?: '—'); ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php $__env->popLoop(); ?>
                <?php $loop = $__env->getLastLoop(); ?>

                <?php if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">
                            Belum ada pengukuran aktual.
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

<?php /**PATH C:\xampp\htdocs\desawisata-digital\resources\views/metrics/index.blade.php ENDPATH**/ ?>
