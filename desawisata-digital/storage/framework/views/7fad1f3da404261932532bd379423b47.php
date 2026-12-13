<?php $__env->startSection('title', 'Pengguna'); ?>
<?php $__env->startSection('crumb', 'Pengguna'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-heading">
    <div>
        <span class="eyebrow">ADMINISTRASI</span>
        <h1>Manajemen Pengguna</h1>
        <p>Kelola akun dan hak akses aplikasi.</p>
    </div>
</div>

<div class="panel-card form-panel mb-3">
    <h5>Tambah Pengguna</h5>

    <form method="POST" action="<?php echo e(route('users.store')); ?>">
        <?php echo csrf_field(); ?>

        <div class="row g-2">
            <div class="col-md-3">
                <input class="form-control" name="name"
                    placeholder="Nama lengkap" required>
            </div>

            <div class="col-md-2">
                <input class="form-control" name="username"
                    placeholder="Username" required>
            </div>

            <div class="col-md-2">
                <input class="form-control" type="email" name="email"
                    placeholder="Email">
            </div>

            <div class="col-md-2">
                <input class="form-control" type="password" name="password"
                    placeholder="Password min. 8" required>
            </div>

            <div class="col-md-2">
                <select class="form-select" name="role">
                    <option value="owner">Pengelola</option>
                    <option value="assistant">Pendamping</option>
                    <option value="agent">Agen</option>
                    <option value="quality">Petugas Mutu</option>
                    <option value="finance">Keuangan</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <div class="col-md-1">
                <input class="form-control" name="district"
                    placeholder="Kecamatan (wajib untuk pengelola/agen/pendamping/mutu)">
            </div>
        </div>

        <button class="btn btn-primary mt-3" type="submit">
            Buat Akun
        </button>
    </form>
</div>

<div class="panel-card table-panel">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Kecamatan</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($x->name); ?></td>
                        <td><?php echo e($x->username); ?></td>
                        <td><?php echo e($x->role_label); ?></td>
                        <td><?php echo e($x->district); ?></td>
                        <td>
                            <?php echo e($x->is_active ? 'Aktif' : 'Nonaktif'); ?>

                        </td>
                        <td>
                            <?php if($x->id !== auth()->id()): ?>
                                <form method="POST"
                                    action="<?php echo e(route('users.toggle', $x)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>

                                    <button class="btn btn-sm btn-light" type="submit">
                                        <?php echo e($x->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?>

                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data pengguna.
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\desawisata-digital\resources\views/users/index.blade.php ENDPATH**/ ?>