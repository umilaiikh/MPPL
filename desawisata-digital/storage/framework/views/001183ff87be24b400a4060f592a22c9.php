<?php $__env->startSection('title', 'Pembayaran'); ?>
<?php $__env->startSection('crumb', 'Pembayaran'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-heading">
    <div>
        <span class="eyebrow">KEUANGAN</span>
        <h1>Pemantauan Pembayaran</h1>
        <p>Pantau pencatatan, umur tagihan, dan status pembayaran reservasi.</p>
    </div>
</div>

<div class="alert alert-warning">
    <?php echo e($overdueCount); ?> tagihan belum dibayar telah melewati tanggal jatuh tempo.
</div>

<?php if(in_array(auth()->user()->role, ['admin', 'finance'], true)): ?>
    <div class="panel-card form-panel mb-3">
        <h5>Catat Pembayaran</h5>

        <form method="POST" action="<?php echo e(route('payments.store')); ?>">
            <?php echo csrf_field(); ?>

            <div class="row g-2">
                <div class="col-md-4">
                    <label class="form-label">Reservasi</label>
                    <select class="form-select" name="reservation_id" required>
                        <option value="">Pilih reservasi</option>
                        <?php $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($r->id); ?>">
                                <?php echo e($r->code); ?> — <?php echo e($r->guest_name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Jumlah (Rp)</label>
                    <input class="form-control" name="amount" type="number" min="1" required>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Metode</label>
                    <select class="form-select" name="method" required>
                        <option value="transfer">Transfer</option>
                        <option value="cash">Tunai</option>
                        <option value="other">Lainnya</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Jatuh Tempo</label>
                    <input class="form-control" name="due_date" type="date">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Referensi</label>
                    <input class="form-control" name="reference">
                </div>
            </div>

            <button class="btn btn-primary mt-3" type="submit">
                Catat Pembayaran
            </button>
        </form>
    </div>
<?php endif; ?>

<div class="panel-card table-panel">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Reservasi</th>
                    <th>Tamu</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Jatuh Tempo</th>
                    <th>Umur Tagihan</th>
                    <th>Status</th>
                    <th>Pengingat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($x->reservation?->code); ?></td>
                        <td><?php echo e($x->reservation?->guest_name); ?></td>
                        <td>Rp <?php echo e(number_format($x->amount, 0, ',', '.')); ?></td>
                        <td>
                            <?php echo e(['transfer' => 'Transfer', 'cash' => 'Tunai', 'other' => 'Lainnya'][$x->method] ?? $x->method); ?>

                        </td>
                        <td><?php echo e($x->due_date?->format('d/m/Y') ?? '—'); ?></td>
                        <td><?php echo e($x->aging_label); ?></td>
                        <td>
                            <?php echo e(['pending' => 'Menunggu', 'paid' => 'Lunas', 'rejected' => 'Ditolak'][$x->status] ?? $x->status); ?>

                        </td>
                        <td><?php echo e($x->reminders_count); ?> kali</td>
                        <td>
                            <?php if(in_array(auth()->user()->role, ['admin', 'finance'], true) && $x->status === 'pending'): ?>
                                <form method="POST" action="<?php echo e(route('payments.verify', $x)); ?>" class="d-flex gap-1">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>

                                    <button name="status" value="paid" class="btn btn-sm btn-success" type="submit">
                                        Verifikasi
                                    </button>
                                    <button name="status" value="rejected" class="btn btn-sm btn-outline-danger" type="submit">
                                        Tolak
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-secondary">
                            Belum ada transaksi.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        <?php echo e($items->links('pagination::bootstrap-5')); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\desawisata-digital\resources\views/payments/index.blade.php ENDPATH**/ ?>