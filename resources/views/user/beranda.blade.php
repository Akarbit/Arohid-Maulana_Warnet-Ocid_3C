<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Warnet Ocid - Booking PC Online</title>

    <link href="{{ asset('assetsAdmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800" rel="stylesheet">
    <link href="{{ asset('assetsAdmin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body { background: #f8f9fc; }
        .logo-kotak { width: 44px; height: 44px; border-radius: 10px; background: #4e73df; color: #fff;
            display: inline-flex; align-items: center; justify-content: center; font-size: 1.3rem; }
        .hero-kartu { background: linear-gradient(135deg, #f1f4ff 0%, #ffffff 100%); border: 1px solid #e3e6f0; border-radius: 18px; }
        .langkah { border: 1px solid #e3e6f0; border-radius: 14px; background: #fff; height: 100%; }
        .langkah .ikon { width: 46px; height: 46px; border-radius: 12px; background: #eaefff; color: #4e73df;
            display: inline-flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .info-kartu { border: 1px solid #e3e6f0; border-left: 4px solid #4e73df; border-radius: 14px; background: #fff; }
    </style>
</head>

<body>
    <header class="bg-white border-bottom">
        <div class="container py-3 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <span class="logo-kotak mr-3"><i class="fas fa-desktop"></i></span>
                <div>
                    <div class="font-weight-bold text-gray-900">Warnet Ocid</div>
                    <div class="small text-muted">Sewa PC dan paket billing online</div>
                </div>
            </div>
            <div>
                <a href="{{ route('login') }}" class="btn btn-outline-primary mr-2"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary"><i class="fas fa-user-plus"></i> Register</a>
            </div>
        </div>
    </header>

    <main class="container py-5">
        <section class="hero-kartu text-center px-4 py-5 mb-5">
            <span class="badge badge-pill badge-light border text-primary px-3 py-2 mb-3">
                <i class="fas fa-calendar-check"></i> Booking PC Online
            </span>
            <h1 class="font-weight-bold text-gray-900">Sistem Booking PC Warnet</h1>
            <p class="text-muted mx-auto mb-0" style="max-width: 640px;">
                Pilih tipe PC dan paket billing dari rumah, lalu datang sesuai jam yang kamu pilih.
                Admin warnet akan memulai sesi mainmu saat kamu tiba.
            </p>
        </section>

        <h4 class="text-center font-weight-bold text-gray-900 mb-1">Alur Pemesanan</h4>
        <p class="text-center text-muted mb-4">Tiga langkah mudah sebelum bermain</p>

        <div class="row mb-5">
            <div class="col-md-4 mb-3">
                <div class="langkah p-4">
                    <span class="ikon mb-3"><i class="fas fa-user-check"></i></span>
                    <h6 class="font-weight-bold">1. Register &amp; Login</h6>
                    <p class="small text-muted mb-0">Buat akun terlebih dahulu, lalu login untuk melihat katalog paket.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="langkah p-4">
                    <span class="ikon mb-3"><i class="fas fa-shopping-cart"></i></span>
                    <h6 class="font-weight-bold">2. Pilih &amp; Checkout</h6>
                    <p class="small text-muted mb-0">Pilih PC, paket, dan jam datang, masukkan ke keranjang, lalu checkout.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="langkah p-4">
                    <span class="ikon mb-3"><i class="fas fa-gamepad"></i></span>
                    <h6 class="font-weight-bold">3. Datang &amp; Main</h6>
                    <p class="small text-muted mb-0">Datang ke warnet dan lapor ke admin. Admin memulai sesi dan PC siap dipakai.</p>
                </div>
            </div>
        </div>

        <section class="info-kartu p-4">
            <h6 class="font-weight-bold text-gray-900 mb-3">Tipe PC yang Tersedia</h6>
            @forelse ($tipePc as $t)
                <span class="badge badge-primary px-3 py-2 mr-2">{{ $t->nama_tipe_pc }}</span>
            @empty
                <span class="text-muted">Belum ada tipe PC.</span>
            @endforelse
        </section>
    </main>

    <footer class="text-center text-muted small pb-4">&copy; Warnet Ocid 2026</footer>
</body>

</html>
