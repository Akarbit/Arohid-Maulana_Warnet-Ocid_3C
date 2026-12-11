<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Masuk - Warnet Ocid</title>

    <link href="{{ asset('assetsAdmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('assetsAdmin/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-lg-6 col-md-8">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-1">Selamat Datang di Warnet Ocid</h1>
                            <p class="text-muted mb-4">Masuk untuk membeli paket atau mengelola warnet.</p>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" class="user">
                            @csrf

                            <div class="form-group">
                                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                    class="form-control form-control-user @error('email') is-invalid @enderror"
                                    placeholder="Alamat email">
                                @error('email')
                                    <div class="invalid-feedback pl-3">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <input type="password" name="password" required
                                    class="form-control form-control-user @error('password') is-invalid @enderror"
                                    placeholder="Password">
                                @error('password')
                                    <div class="invalid-feedback pl-3">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-checkbox small">
                                    <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                                    <label class="custom-control-label" for="remember">Ingat saya</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-user btn-block">Masuk</button>
                        </form>

                        <hr>
                        <div class="text-center">
                            <a class="small" href="{{ route('password.request') }}">Lupa password?</a>
                        </div>
                        <div class="text-center">
                            <a class="small" href="{{ route('register') }}">Belum punya akun? Daftar!</a>
                        </div>
                        <div class="text-center mt-2">
                            <a class="small" href="{{ route('beranda') }}">&larr; Kembali ke beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
