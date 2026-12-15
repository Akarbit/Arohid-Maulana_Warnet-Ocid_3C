<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Katalog Paket') - Warnet Ocid</title>

    <link href="{{ asset('assetsAdmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('assetsAdmin/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        #content .container { max-width: 100%; padding-left: 0; padding-right: 0; }
        .kartu-paket { transition: transform .15s, box-shadow .15s; }
        .kartu-paket:hover { transform: translateY(-4px); box-shadow: 0 .5rem 1.5rem rgba(58, 59, 69, .2) !important; }
        .kartu-paket img { height: 170px; object-fit: cover; }
    </style>
</head>

<body id="page-top">
    <div id="wrapper">
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('paket.katalog') }}">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-desktop"></i>
                </div>
                <div class="sidebar-brand-text mx-3">WARNET <sup>OCID</sup></div>
            </a>

            <hr class="sidebar-divider my-0">
            <div class="sidebar-heading mt-3">Menu Utama</div>

            <li class="nav-item {{ request()->routeIs('paket.katalog', 'booking.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('paket.katalog') }}">
                    <i class="fas fa-fw fa-th-large"></i>
                    <span>Katalog Paket</span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('keranjang.*', 'pesanan.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('keranjang.index') }}">
                    <i class="fas fa-fw fa-shopping-cart"></i>
                    <span>Keranjang</span>
                    @php($jumlahKeranjang = \App\Support\Keranjang::jumlah())
                    @if ($jumlahKeranjang > 0)
                        <span class="badge badge-warning">{{ $jumlahKeranjang }}</span>
                    @endif
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name }}</span>
                                <i class="fas fa-user-circle fa-lg text-gray-500"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profil
                                </a>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </nav>

                <div class="container-fluid">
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

                    @yield('content')
                </div>
            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Warnet Ocid 2026</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('assetsAdmin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assetsAdmin/js/sb-admin-2.min.js') }}"></script>
    <script>
        $(function () {
            setTimeout(function () { $('.auto-dismiss').alert('close'); }, 4000);
        });
    </script>
    @stack('scripts')
</body>

</html>
