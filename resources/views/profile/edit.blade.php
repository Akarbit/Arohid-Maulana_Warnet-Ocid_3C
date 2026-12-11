{{-- Satu halaman profil untuk admin DAN user: layout dipilih berdasarkan role --}}
@extends(Auth::user()->isAdmin() ? 'layout.admin' : 'layout.user')

@section('title', 'Profil Saya')

@section('content')
    <div class="{{ Auth::user()->isAdmin() ? '' : 'container mt-4' }}">
        @unless (Auth::user()->isAdmin())
            <h3 class="font-weight-bold text-gray-800 mb-3">Profil Saya</h3>
        @endunless

        @if (session('status') === 'profile-updated')
            <div class="alert alert-success auto-dismiss">Data profil berhasil diperbarui.</div>
        @endif
        @if (session('status') === 'password-updated')
            <div class="alert alert-success auto-dismiss">Password berhasil diganti.</div>
        @endif

        <div class="row">
            {{-- Data profil --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Data Profil</h6>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PATCH')

                            <div class="form-group">
                                <label for="name">Nama</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                    class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                    class="form-control @error('email') is-invalid @enderror" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="no_hp">Nomor HP</label>
                                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                                    class="form-control @error('no_hp') is-invalid @enderror">
                                @error('no_hp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            @if (Auth::user()->isAdmin())
                                <div class="form-group">
                                    <label>Role</label>
                                    <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" readonly>
                                </div>
                            @endif

                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Ganti password --}}
            <div class="col-lg-6 mb-4">
                <div class="card shadow h-100">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Ganti Password</h6>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="current_password">Password saat ini</label>
                                <input type="password" id="current_password" name="current_password"
                                    class="form-control {{ $errors->updatePassword->has('current_password') ? 'is-invalid' : '' }}">
                                @if ($errors->updatePassword->has('current_password'))
                                    <div class="invalid-feedback">{{ $errors->updatePassword->first('current_password') }}</div>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="password">Password baru</label>
                                <input type="password" id="password" name="password"
                                    class="form-control {{ $errors->updatePassword->has('password') ? 'is-invalid' : '' }}">
                                @if ($errors->updatePassword->has('password'))
                                    <div class="invalid-feedback">{{ $errors->updatePassword->first('password') }}</div>
                                @endif
                            </div>

                            <div class="form-group">
                                <label for="password_confirmation">Ulangi password baru</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="form-control">
                            </div>

                            <button type="submit" class="btn btn-primary">Ganti Password</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Hapus akun --}}
            <div class="col-12 mb-4">
                <div class="card shadow border-danger">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-danger">Hapus Akun</h6>
                    </div>
                    <div class="card-body">
                        <p>Setelah dihapus, kamu tidak bisa login lagi dengan akun ini.</p>

                        <form method="POST" action="{{ route('profile.destroy') }}"
                            onsubmit="return confirm('Yakin ingin menghapus akun?')">
                            @csrf
                            @method('DELETE')

                            <div class="form-group">
                                <label for="delete_password">Masukkan password untuk konfirmasi</label>
                                <input type="password" id="delete_password" name="password" required
                                    class="form-control {{ $errors->userDeletion->has('password') ? 'is-invalid' : '' }}">
                                @if ($errors->userDeletion->has('password'))
                                    <div class="invalid-feedback">{{ $errors->userDeletion->first('password') }}</div>
                                @endif
                            </div>

                            <button type="submit" class="btn btn-danger">Hapus Akun Saya</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection