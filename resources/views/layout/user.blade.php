<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Beranda') - Warnet Ocid</title>

    <link href="{{ asset('assetsAdmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800" rel="stylesheet">
    {{-- sb-admin-2.min.css sudah memuat seluruh Bootstrap 4 --}}
    <link href="{{ asset('assetsAdmin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body { background: #f8f9fc; }
        .hero {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: #fff; padding: 80px 0;
        }
        .hero h1 { font-weight: 800; }
        .kartu-paket { transition: transform .15s, box-shadow .15s; }
        .kartu-paket:hover { transform: translateY(-4px); box-shadow: 0 .5rem 1.5rem rgba(58, 59, 69, .2) !important; }
        .kartu-paket img { height: 170px; object-fit: cover; }
        footer.site-footer { background: #fff; border-top: 1px solid #e3e6f0; }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient-primary shadow">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="{{ route('beranda') }}">
                <i class="fas fa-desktop mr-1"></i> WARNET OCID
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#menuUtama"
                aria-controls="menuUtama" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuUtama">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item {{ request()->routeIs('beranda') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('beranda') }}">Beranda</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('paket.katalog') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('paket.katalog') }}">Paket Billing</a>
                    </li>
                    @if (! Auth::check() || ! Auth::user()->isAdmin())
                        <li class="nav-item {{ request()->routeIs('booking.create') ? 'active' : '' }}">
                            <a class="nav-link" href="{{ Auth::check() ? route('booking.create') : route('login') }}">Booking PC</a>
                        </li>
                    @endif
                    @auth
                        @if (! Auth::user()->isAdmin())
                            <li class="nav-item {{ request()->routeIs('pesanan.*') ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('pesanan.index') }}">Booking Saya</a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav ml-auto align-items-lg-center">
                    {{-- Tamu: Masuk / Daftar --}}
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                        <li class="nav-item ml-lg-2">
                            <a class="btn btn-light btn-sm" href="{{ route('register') }}">Daftar</a>
                        </li>
                    @endguest

                    @auth
                        {{-- User biasa: keranjang --}}
                        @if (! Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('keranjang.index') }}">
                                    <i class="fas fa-shopping-cart"></i> Keranjang
                                    @php($jumlahKeranjang = \App\Support\Keranjang::jumlah())
                                    @if ($jumlahKeranjang > 0)
                                        <span class="badge badge-warning">{{ $jumlahKeranjang }}</span>
                                    @endif
                                </a>
                            </li>
                        @endif

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="menuAkun" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="menuAkun">
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">Profil Saya</a>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </div>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show auto-dismiss" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif
    </div>

    @yield('content')

    <footer class="site-footer mt-5 py-4 text-center text-muted small">
        &copy; Warnet Ocid 2026. Sewa PC dan beli paket billing dengan mudah.
    </footer>

    <script src="{{ asset('assetsAdmin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // JavaScript: pesan sukses hilang sendiri setelah 4 detik
        $(function () {
            setTimeout(function () { $('.auto-dismiss').alert('close'); }, 4000);
        });
    </script>
    @stack('scripts')
</body>

</html>
