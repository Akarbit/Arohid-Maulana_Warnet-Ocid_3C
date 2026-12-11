@extends('layout.user')

@section('title', 'Keranjang')

@section('content')
    <section class="container mt-4">
        <h3 class="font-weight-bold text-gray-800 mb-3">Keranjang Booking</h3>

        @if ($items->isEmpty())
            <div class="card shadow-sm">
                <div class="card-body text-center py-5">
                    <p class="text-muted mb-3">Keranjang kamu masih kosong.</p>
                    <a href="{{ route('booking.create') }}" class="btn btn-primary">Mulai Booking PC</a>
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
                <a href="{{ route('booking.create') }}" class="btn btn-secondary">Tambah Booking Lain</a>

                <form action="{{ route('checkout.store') }}" method="POST"
                    onsubmit="return confirm('Lanjutkan checkout? Stok paket akan berkurang.')">
                    @csrf
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-check-circle"></i> Checkout
                    </button>
                </form>
            </div>
        @endif
    </section>
@endsection
