<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>Verifikasi Homestay</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <main class="container py-5" style="max-width:680px">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">

                <span class="badge text-bg-success mb-3">
                    Data terverifikasi
                </span>

                <h1 class="h3">{{ $home->name }}</h1>

                <p class="text-secondary">
                    Informasi homestay terdaftar pada sistem DesaWisata Digital.
                </p>

                <hr>

                <dl class="row">
                    <dt class="col-sm-4">Kecamatan</dt>
                    <dd class="col-sm-8">{{ $home->district }}</dd>

                    <dt class="col-sm-4">Alamat</dt>
                    <dd class="col-sm-8">{{ $home->address }}</dd>

                    <dt class="col-sm-4">Tipe</dt>
                    <dd class="col-sm-8">{{ $home->type }}</dd>

                    <dt class="col-sm-4">Status</dt>
                    <dd class="col-sm-8">Aktif</dd>
                </dl>

                <small class="text-secondary">
                    Halaman ini hanya menampilkan informasi publik dan tidak memuat data pribadi tamu.
                </small>

            </div>
        </div>
    </main>

</body>
</html>
