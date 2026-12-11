@extends('layout.admin')

@section('title', 'Detail Penjualan #' . $penjualan->id)

@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="mb-1"><strong>Pembeli:</strong> {{ $penjualan->user->name ?? '-' }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $penjualan->user->email ?? '-' }}</p>
                    <p class="mb-1"><strong>No. HP:</strong> {{ $penjualan->user->no_hp ?? '-' }}</p>
                </div>
                <div class="col-md-6">
                    <p class="mb-1"><strong>Waktu:</strong> {{ $penjualan->created_at->format('d/m/Y H:i') }}</p>
                    <p class="mb-1"><strong>Status:</strong> <span class="badge badge-{{ $penjualan->status === 'Dibatalkan' ? 'danger' : 'success' }}">{{ $penjualan->status }}</span></p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Paket</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($penjualan->details as $d)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $d->paket->nama_paket ?? '-' }}</td>
                                <td>Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                                <td>{{ $d->qty }}</td>
                                <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-right">Total Bayar</th>
                            <th>Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <a href="{{ route('admin.penjualan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection
