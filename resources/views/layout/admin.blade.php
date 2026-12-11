<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title', 'Admin') - Warnet Ocid</title>

    <link href="{{ asset('assetsAdmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('assetsAdmin/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center"
                href="{{ route('admin.dashboard') }}">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-desktop"></i>
                </div>
                <div class="sidebar-brand-text mx-3">WARNET <sup>OCID</sup></div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Master Data</div>

            <li class="nav-item {{ request()->routeIs('admin.komputer.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.komputer.index') }}">
                    <i class="fas fa-fw fa-desktop"></i>
                    <span>Data Komputer</span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('admin.paket.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.paket.index') }}">
                    <i class="fas fa-fw fa-box-open"></i>
                    <span>Paket Billing</span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('admin.pelanggan.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.pelanggan.index') }}">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Data Pelanggan</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Transaksi</div>

            <li class="nav-item {{ request()->routeIs('admin.booking.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.booking.index') }}">
                    <i class="fas fa-fw fa-calendar-check"></i>
                    <span>Booking</span>
                </a>
            </li>

            <li class="nav-item {{ request()->routeIs('admin.penyewaan.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.penyewaan.index') }}">
                    <i class="fas fa-fw fa-play-circle"></i>
                    <span>Penyewaan</span>
                </a>
            </li>
            <li class="nav-item {{ request()->routeIs('admin.penjualan.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.penjualan.index') }}">
                    <i class="fas fa-fw fa-cash-register"></i>
                    <span>Penjualan</span>
                </a>
            </li>

            <hr class="sidebar-divider">
            <div class="sidebar-heading">Akun</div>

            <li class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('profile.edit') }}">
                    <i class="fas fa-fw fa-user-cog"></i>
                    <span>Profil Saya</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('beranda') }}" target="_blank">
                    <i class="fas fa-fw fa-external-link-alt"></i>
                    <span>Lihat Website</span>
                </a>
            </li>

            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link btn btn-link w-100 text-left border-0 bg-transparent">
                        <i class="fas fa-fw fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </li>

            <hr class="sidebar-divider d-none d-md-block">
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>
        </ul>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span
                                    class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name }}</span>
                                <i class="fas fa-user-circle fa-lg text-gray-500"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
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

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">@yield('title')</h1>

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

            <!-- Footer -->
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
        // JavaScript: pesan sukses hilang sendiri setelah 4 detik
        $(function () {
            setTimeout(function () { $('.auto-dismiss').alert('close'); }, 4000);
        });
    </script>
    @stack('scripts')
</body>

</html>