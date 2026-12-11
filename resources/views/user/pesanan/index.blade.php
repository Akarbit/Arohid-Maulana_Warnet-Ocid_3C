@extends('layout.user')

@section('title', 'Booking Saya')

@section('content')
    <section class="container mt-4">
        <h3 class="font-weight-bold text-gray-800 mb-3">Booking Saya</h3>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nota</th>
                                <th>Komputer</th>
                                <th>Paket</th>
                                <th>Jam Datang</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($booking as $b)
                                <tr>
                                    <td><a href="{{ route('pesanan.show', $b->penjualan_id) }}">#{{ $b->penjualan_id }}</a></td>
                                    <td>{{ $b->komputer->nama_pc }}<br>
                                        <small class="text-muted">{{ $b->komputer->tipePc->nama_tipe_pc ?? '-' }}</small></td>
                                    <td>{{ $b->paket->nama_paket }}</td>
                                    <td>{{ $b->waktu_datang->format('d/m/Y H:i') }}</td>
                                    <td>Rp {{ number_format($b->total_bayar, 0, ',', '.') }}</td>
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
                            @empty
                                <tr><td colspan="7" class="text-center text-muted">Belum ada booking.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $booking->links() }}</div>
            </div>
        </div>
    </section>
@endsection
