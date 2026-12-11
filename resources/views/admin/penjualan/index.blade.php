@extends('layout.admin')

@section('title', 'Penjualan')

@section('content')
    <div class="row mb-4">
        <div class="col-md-6 col-xl-4">
            <div class="card border-left-success shadow py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Pendapatan (sesuai filter)</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Transaksi Penjualan</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.penjualan.index') }}" class="form-inline mb-3">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control mr-2 mb-2"
                    placeholder="No. nota / nama / email pembeli">

                <label class="mr-2 mb-2 small text-muted">Dari</label>
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-control mr-2 mb-2">

                <label class="mr-2 mb-2 small text-muted">Sampai</label>
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control mr-2 mb-2">

                <button type="submit" class="btn btn-primary mr-2 mb-2"><i class="fas fa-search"></i></button>
                <a href="{{ route('admin.penjualan.index') }}" class="btn btn-secondary mb-2">Reset</a>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nota</th>
                            <th>Pembeli</th>
                            <th>Email</th>
                            <th>Jumlah Item</th>
                            <th>Total Bayar</th>
                            <th>Status</th>
                            <th>Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penjualan as $item)
                            <tr>
                                <td>#{{ $item->id }}</td>
                                <td>{{ $item->user->name ?? '-' }}</td>
                                <td>{{ $item->user->email ?? '-' }}</td>
                                <td>{{ $item->details_count }}</td>
                                <td>Rp {{ number_format($item->total_bayar, 0, ',', '.') }}</td>
                                <td><span class="badge badge-{{ $item->status === 'Dibatalkan' ? 'danger' : 'success' }}">{{ $item->status }}</span></td>
                                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.penjualan.show', $item) }}" class="btn btn-info btn-sm">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center">Belum ada data penjualan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $penjualan->links() }}
        </div>
    </div>
@endsection
