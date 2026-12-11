@extends('layout.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Komputer</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalKomputer }} Unit</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">PC Tersedia</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pcTersedia }} Unit</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Penyewaan Berjalan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $penyewaanBerjalan }} Sesi</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Pelanggan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPelanggan }} Orang</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Paket Billing</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPaket }} Paket</div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Penjualan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalPenjualan }} Transaksi</div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pendapatan Bulan Ini</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</div>
                    <div class="small text-muted mt-1">Total keseluruhan: Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Booking Menunggu</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $bookingMenunggu }} Booking</div>
                    <a href="{{ route('admin.booking.index', ['status' => 'menunggu']) }}" class="small">Lihat &amp; aktifkan</a>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Booking Berjalan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $bookingBerjalan }} Sesi</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Penjualan Terbaru</h6>
                    <a href="{{ route('admin.penjualan.index') }}" class="btn btn-sm btn-primary">Lihat semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead>
                                <tr><th>Nota</th><th>Pembeli</th><th>Total</th><th>Waktu</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($penjualanTerbaru as $p)
                                    <tr>
                                        <td><a href="{{ route('admin.penjualan.show', $p) }}">#{{ $p->id }}</a></td>
                                        <td>{{ $p->user->name ?? '-' }}</td>
                                        <td>Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                                        <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center">Belum ada penjualan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">Stok Paket Menipis (&le; 5)</h6>
                </div>
                <div class="card-body">
                    @forelse ($stokMenipis as $p)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>{{ $p->nama_paket }}</span>
                            <span class="badge badge-{{ $p->stok == 0 ? 'danger' : 'warning' }} align-self-center">
                                {{ $p->stok == 0 ? 'Habis' : 'Sisa ' . $p->stok }}
                            </span>
                        </div>
                    @empty
                        <p class="mb-0 text-muted">Semua stok paket masih aman.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
