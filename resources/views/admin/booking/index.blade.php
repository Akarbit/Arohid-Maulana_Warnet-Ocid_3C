@extends('layout.admin')

@section('title', 'Booking')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Booking Pengunjung</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.booking.index') }}" class="form-inline mb-3">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control mr-2 mb-2"
                    placeholder="No. booking / nama / email / nama PC">

                <select name="status" class="form-control mr-2 mb-2">
                    <option value="">Semua status</option>
                    @foreach (['menunggu' => 'Menunggu', 'berjalan' => 'Berjalan', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $val => $label)
                        <option value="{{ $val }}" @selected(request('status') == $val)>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary mr-2 mb-2"><i class="fas fa-search"></i></button>
                <a href="{{ route('admin.booking.index') }}" class="btn btn-secondary mb-2">Reset</a>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pemesan</th>
                            <th>Komputer</th>
                            <th>Paket</th>
                            <th>Jam Datang</th>
                            <th>Rencana Selesai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($booking as $item)
                            <tr>
                                <td>#{{ $item->id }}</td>
                                <td>{{ $item->user->name ?? '-' }}<br>
                                    <small class="text-muted">{{ $item->user->no_hp ?? '' }}</small></td>
                                <td>{{ $item->komputer->nama_pc }}<br>
                                    <small class="text-muted">{{ $item->komputer->tipePc->nama_tipe_pc ?? '-' }}</small></td>
                                <td>{{ $item->paket->nama_paket }}</td>
                                <td>{{ $item->waktu_datang->format('d/m/Y H:i') }}</td>
                                <td>{{ $item->waktu_selesai->format('d/m/Y H:i') }}</td>
                                <td><span class="badge badge-{{ $item->status_badge }}">{{ ucfirst($item->status) }}</span></td>
                                <td>
                                    @if ($item->status === 'menunggu')
                                        <form action="{{ route('admin.booking.aktifkan', $item) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Aktifkan sesi sekarang? PC akan berstatus dipakai.')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">Aktifkan</button>
                                        </form>
                                        <form action="{{ route('admin.booking.batal', $item) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Batalkan booking ini? Stok paket dikembalikan.')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
                                        </form>
                                    @elseif ($item->status === 'berjalan')
                                        <form action="{{ route('admin.booking.selesai', $item) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Akhiri sesi sekarang?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-primary btn-sm">Selesai</button>
                                        </form>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center">Belum ada booking.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $booking->links() }}
        </div>
    </div>
@endsection
