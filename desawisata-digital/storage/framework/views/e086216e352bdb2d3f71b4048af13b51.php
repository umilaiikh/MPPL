<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Masuk · DesaWisata Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
</head>

<body class="login-page">

    <div class="login-card">

        <div class="brand justify-content-center mb-4">
            <span class="brand-mark">DW</span>
            <span>
                <b>DesaWisata</b>
                <small>SISTEM MANAJEMEN</small>
            </span>
        </div>

        <div class="text-center mb-4">
            <h1>Selamat datang</h1>
            <p>Masuk untuk mengakses sistem pengelolaan homestay dan reservasi.</p>
        </div>

        <form method="POST" action="<?php echo e(route('login.post')); ?>">
            <?php echo csrf_field(); ?>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input
                    class="form-control form-control-lg"
                    name="username"
                    value="<?php echo e(old('username')); ?>"
                    required
                    autofocus
                    placeholder="Masukkan username"
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    class="form-control form-control-lg"
                    type="password"
                    name="password"
                    required
                    placeholder="Masukkan password"
                >
            </div>

            <?php if($errors->any()): ?>
                <div class="text-danger small mb-3">
                    <?php echo e($errors->first()); ?>
                </div>
            <?php endif; ?>

            <button class="btn btn-primary btn-lg w-100">
                Masuk ke Sistem
            </button>
        </form>

        <div class="login-foot">
            DesaWisata Digital · Sistem Manajemen Pariwisata Desa
        </div>

    </div>

</body>
</html>

<?php /**PATH C:\xampp\htdocs\desawisata-digital\resources\views/auth/login.blade.php ENDPATH**/ ?>
