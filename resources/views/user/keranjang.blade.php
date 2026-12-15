@extends('layout.user')

@section('title', 'Keranjang')

@section('content')
    <section class="container mt-4">
        <h3 class="font-weight-bold text-gray-800 mb-3">Keranjang Booking</h3>

        @if ($items->isEmpty())
            <div class="card shadow-sm">
                <div class="card-body text-center py-5">
                    <p class="text-muted mb-3">Keranjang kamu masih kosong.</p>
                    <a href="{{ route('paket.katalog') }}" class="btn btn-primary">Pilih Paket di Katalog</a>
                </div>
            </div>
        @else
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead>
                                <tr>
                                    <th>Komputer</th>
                                    <th>Paket</th>
                                    <th>Jam Datang</th>
                                    <th>Rencana Selesai</th>
                                    <th>Harga</th>
                                    <th style="width: 90px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $row)
                                    <tr>
                                        <td>
                                            <strong>{{ $row['komputer']->nama_pc }}</strong><br>
                                            <small class="text-muted">{{ $row['komputer']->tipePc->nama_tipe_pc ?? '-' }}</small>
                                        </td>
                                        <td>{{ $row['paket']->nama_paket }}<br>
                                            <small class="text-muted">{{ $row['paket']->durasi_jam }} jam</small></td>
                                        <td>{{ $row['waktu_datang']->format('d/m/Y H:i') }}</td>
                                        <td>{{ $row['waktu_selesai']->format('d/m/Y H:i') }}</td>
                                        <td>Rp {{ number_format($row['harga'], 0, ',', '.') }}</td>
                                        <td>
                                            <form action="{{ route('keranjang.hapus', $row['kunci']) }}" method="POST"
                                                onsubmit="return confirm('Hapus booking ini dari keranjang?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-right">Total</th>
                                    <th colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('paket.katalog') }}" class="btn btn-secondary">Tambah Booking Lain</a>

                <form action="{{ route('checkout.store') }}" method="POST"
                    onsubmit="return confirm('Lanjutkan checkout? Stok paket akan berkurang.')">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-check-circle"></i> Checkout
                    </button>
                </form>
            </div>
        @endif

        <h3 class="font-weight-bold text-gray-800 mt-5 mb-3">Booking Saya</h3>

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
