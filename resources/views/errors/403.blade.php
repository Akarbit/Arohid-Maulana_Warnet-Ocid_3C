<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak</title>
    <link href="{{ asset('assetsAdmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assetsAdmin/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body class="bg-gradient-primary">
    <div class="container text-center" style="padding-top: 12vh;">
        <div class="card shadow-lg border-0 mx-auto" style="max-width: 520px;">
            <div class="card-body p-5">
                <div class="display-1 text-danger font-weight-bold">403</div>
                <h4 class="text-gray-900 mb-2">Akses Ditolak</h4>
                <p class="text-muted">{{ $exception->getMessage() ?: 'Kamu tidak punya izin untuk membuka halaman ini.' }}</p>
                <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>

</html>
