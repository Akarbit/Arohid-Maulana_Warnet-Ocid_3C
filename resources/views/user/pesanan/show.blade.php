@extends('layout.user')

@section('title', 'Nota Booking')

@section('content')
    <section class="container mt-4">
        <h3 class="font-weight-bold text-gray-800 mb-3">Nota #{{ $penjualan->id }}</h3>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <p class="mb-1"><strong>Tanggal:</strong> {{ $penjualan->created_at->format('d/m/Y H:i') }}</p>
                <p class="mb-3"><strong>Status:</strong>
                    <span class="badge badge-{{ $penjualan->status === 'Dibatalkan' ? 'danger' : 'success' }}">{{ $penjualan->status }}</span>
                </p>

                <h6 class="font-weight-bold">Rincian Paket</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr><th>No</th><th>Paket</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($penjualan->details as $d)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $d->paket->nama_paket ?? '-' }}</td>
                                    <td>Rp {{ number_format($d->harga, 0, ',', '.') }}</td>
                                    <td>{{ $d->qty }}</td>
                                    <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">Semua item pada nota ini dibatalkan.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-right">Total Bayar</th>
                                <th>Rp {{ number_format($penjualan->total_bayar, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        @if ($penjualan->bookings->isNotEmpty())
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="font-weight-bold">Jadwal Booking</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr><th>Komputer</th><th>Paket</th><th>Jam Datang</th><th>Rencana Selesai</th><th>Status</th><th>Aksi</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($penjualan->bookings as $b)
                                    <tr>
                                        <td>{{ $b->komputer->nama_pc }}</td>
                                        <td>{{ $b->paket->nama_paket }}</td>
                                        <td>{{ $b->waktu_datang->format('d/m/Y H:i') }}</td>
                                        <td>{{ $b->waktu_selesai->format('d/m/Y H:i') }}</td>
                                        <td><span class="badge badge-{{ $b->status_badge }}">{{ ucfirst($b->status) }}</span></td>
                                        <td>
                                            @if ($b->status === 'menunggu')
                                                <form action="{{ route('pesanan.batal', $b) }}" method="POST"
                                                    onsubmit="return confirm('Batalkan booking ini?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">Batalkan</button>
                                                </form>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        <a href="{{ route('keranjang.index') }}" class="btn btn-secondary">Kembali ke Keranjang</a>
    </section>
@endsection
