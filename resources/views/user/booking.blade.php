@extends('layout.user')

@section('title', 'Booking PC')

@section('content')
    <style>
        .pilih-kartu { cursor: pointer; border: 2px solid transparent; }
        .pilih-kartu input:checked ~ .card-body { background: #e4ebff; }
        .pilih-kartu:hover { border-color: #b7c7f7; }
    </style>

    <section class="container mt-4">
        <h3 class="font-weight-bold text-gray-800 mb-1">Booking PC</h3>
        <p class="text-muted mb-4">Pilih tipe PC, komputer, paket, lalu jam kedatanganmu. Sesi dimulai saat kamu datang dan lapor ke admin.</p>

        {{-- Langkah 1: tipe PC (GET, tanpa JavaScript) --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header font-weight-bold">1. Pilih Tipe PC</div>
            <div class="card-body">
                @foreach ($tipePc as $t)
                    <a href="{{ route('booking.create', ['tipe' => $t->id]) }}"
                        class="btn mr-2 mb-1 {{ $tipeId == $t->id ? 'btn-primary' : 'btn-outline-primary' }}">
                        {{ $t->nama_tipe_pc }}
                    </a>
                @endforeach
            </div>
        </div>

        @if ($tipeId)
            <form action="{{ route('keranjang.tambah') }}" method="POST">
                @csrf

                {{-- Langkah 2: komputer --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header font-weight-bold">2. Pilih Komputer</div>
                    <div class="card-body">
                        <div class="row">
                            @forelse ($komputer as $k)
                                <div class="col-lg-4 col-sm-6 mb-3">
                                    <label class="card pilih-kartu h-100 mb-0 shadow-sm">
                                        <input type="radio" name="komputer_id" value="{{ $k->id }}" class="d-none"
                                            @checked(old('komputer_id') == $k->id)>
                                        <img src="{{ $k->gambar_url }}" alt="{{ $k->nama_pc }}" class="card-img-top"
                                            style="height: 110px; object-fit: cover;">
                                        <div class="card-body p-3">
                                            <div class="d-flex justify-content-between">
                                                <strong>{{ $k->nama_pc }}</strong>
                                                @if ($k->status === 'tersedia')
                                                    <span class="badge badge-success align-self-start">Kosong</span>
                                                @else
                                                    <span class="badge badge-warning align-self-start">Sedang dipakai</span>
                                                @endif
                                            </div>
                                            <small class="text-muted d-block mt-1">{{ $k->spesifikasi }}</small>
                                        </div>
                                    </label>
                                </div>
                            @empty
                                <div class="col-12 text-muted">Belum ada komputer untuk tipe ini.</div>
                            @endforelse
                        </div>
                        <small class="text-muted">PC "Sedang dipakai" tetap bisa dibooking untuk jam yang berbeda.</small>
                        @error('komputer_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Langkah 3: paket --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header font-weight-bold">3. Pilih Paket Durasi</div>
                    <div class="card-body">
                        <div class="row">
                            @forelse ($paket as $p)
                                <div class="col-lg-4 col-sm-6 mb-3">
                                    <label class="card pilih-kartu h-100 mb-0 shadow-sm">
                                        <input type="radio" name="paket_id" value="{{ $p->id }}" class="d-none"
                                            @checked(old('paket_id', $paketDipilih?->id) == $p->id)>
                                        <div class="card-body p-3">
                                            <strong>{{ $p->nama_paket }}</strong>
                                            <div class="text-muted small"><i class="far fa-clock"></i> {{ $p->durasi_jam }} jam</div>
                                            <div class="h5 text-primary mb-0">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                                            <small class="text-success">Stok: {{ $p->stok }}</small>
                                        </div>
                                    </label>
                                </div>
                            @empty
                                <div class="col-12 text-muted">Belum ada paket dengan stok untuk tipe ini.</div>
                            @endforelse
                        </div>
                        @error('paket_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Langkah 4: jam datang --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header font-weight-bold">4. Jam Kedatangan</div>
                    <div class="card-body">
                        <input type="datetime-local" name="waktu_datang" style="max-width: 280px;"
                            value="{{ old('waktu_datang', now()->addHour()->format('Y-m-d\TH:i')) }}"
                            min="{{ now()->format('Y-m-d\TH:i') }}"
                            max="{{ now()->addDays(7)->format('Y-m-d\TH:i') }}"
                            class="form-control @error('waktu_datang') is-invalid @enderror">
                        <small class="text-muted">Booking maksimal 7 hari ke depan.</small>
                        @error('waktu_datang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                </button>
                <a href="{{ route('keranjang.index') }}" class="btn btn-outline-secondary btn-lg">Lihat Keranjang</a>
            </form>
        @else
            <div class="alert alert-info">Pilih tipe PC di atas untuk melanjutkan.</div>
        @endif
    </section>
@endsection
