<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Daftar - Warnet Ocid</title>

    <link href="{{ asset('assetsAdmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
    <link href="{{ asset('assetsAdmin/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-7 col-md-9">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-1">Buat Akun Baru</h1>
                            <p class="text-muted mb-4">Akun baru otomatis terdaftar sebagai pengunjung (user).</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}" class="user">
                            @csrf

                            <div class="form-group">
                                <input type="text" name="name" value="{{ old('name') }}" required autofocus
                                    class="form-control form-control-user @error('name') is-invalid @enderror"
                                    placeholder="Nama lengkap">
                                @error('name')
                                    <div class="invalid-feedback pl-3">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <input type="email" name="email" value="{{ old('email') }}" required
                                    class="form-control form-control-user @error('email') is-invalid @enderror"
                                    placeholder="Alamat email">
                                @error('email')
                                    <div class="invalid-feedback pl-3">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                                    class="form-control form-control-user @error('no_hp') is-invalid @enderror"
                                    placeholder="Nomor HP (opsional)">
                                @error('no_hp')
                                    <div class="invalid-feedback pl-3">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-6 mb-3 mb-sm-0">
                                    <input type="password" name="password" required
                                        class="form-control form-control-user @error('password') is-invalid @enderror"
                                        placeholder="Password">
                                </div>
                                <div class="col-sm-6">
                                    <input type="password" name="password_confirmation" required
                                        class="form-control form-control-user" placeholder="Ulangi password">
                                </div>
                                @error('password')
                                    <div class="text-danger small pl-4 pt-1 w-100">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary btn-user btn-block">Daftar</button>
                        </form>

                        <hr>
                        <div class="text-center">
                            <a class="small" href="{{ route('login') }}">Sudah punya akun? Masuk!</a>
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
