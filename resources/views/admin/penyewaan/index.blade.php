@extends('layout.admin')

@section('title', 'Manajemen Penyewaan')

@section('content')
    @include('admin._tab-transaksi')

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Mulai Penyewaan (pelanggan datang langsung)</h6>
        </div>
        <div class="card-body">
            @if ($komputer->isEmpty())
                <div class="alert alert-warning">
                    Belum ada komputer berstatus Tersedia untuk disewakan.
                </div>
            @endif

            <form action="{{ route('admin.penyewaan.store') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="nama_pelanggan">Nama Pelanggan</label>
                        <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}"
                            class="form-control @error('nama_pelanggan') is-invalid @enderror" placeholder="Nama pelanggan">
                        @error('nama_pelanggan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="no_hp">Nomor HP (opsional)</label>
                        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                            class="form-control @error('no_hp') is-invalid @enderror" placeholder="08xxxxxxxxxx">
                        @error('no_hp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="komputer_id">Komputer</label>
                    <select id="komputer_id" name="komputer_id"
                        class="form-control @error('komputer_id') is-invalid @enderror">
                        <option value="">-- Pilih komputer --</option>
                        @foreach ($komputer as $k)
                            <option value="{{ $k->id }}" @selected(old('komputer_id') == $k->id)>
                                {{ $k->nama_pc }}, Rp {{ number_format($k->harga_per_jam, 0, ',', '.') }}/jam
                            </option>
                        @endforeach
                    </select>
                    @error('komputer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="durasi">Durasi</label>
                    <select id="durasi" name="durasi" class="form-control @error('durasi') is-invalid @enderror">
                        <option value="">-- Pilih durasi --</option>
                        @for ($i = 1; $i <= 24; $i++)
                            <option value="{{ $i }}" @selected(old('durasi') == $i)>{{ $i }} jam</option>
                        @endfor
                    </select>
                    @error('durasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Mulai Penyewaan</button>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Penyewaan</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Komputer</th>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>Durasi</th>
                            <th>Biaya</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($baris as $item)
                            <tr>
                                <td>{{ $baris->firstItem() + $loop->index }}</td>
                                <td>
                                    {{ $item->pelanggan }}
                                    @if ($item->jenis === 'booking')
                                        <br><small class="text-muted">pemesan online</small>
                                    @endif
                                </td>
                                <td>{{ $item->pc }}</td>
                                <td>{{ $item->mulai->format('d/m/Y H:i') }}</td>
                                <td>{{ $item->selesai->format('d/m/Y H:i') }}</td>
                                <td>{{ $item->durasi }} jam</td>
                                <td>Rp {{ number_format($item->biaya, 0, ',', '.') }}</td>
                                <td>
                                    @if ($item->status === 'booking')
                                        <span class="badge badge-warning">Booking</span>
                                    @elseif ($item->status === 'berjalan')
                                        <span class="badge badge-primary">Berjalan</span>
                                    @else
                                        <span class="badge badge-secondary">Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->jenis === 'booking' && $item->status === 'booking')
                                        <form action="{{ route('admin.booking.aktifkan', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-primary btn-sm">Mulai</button>
                                        </form>
                                        <form action="{{ route('admin.booking.batal', $item->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Batalkan booking ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
                                        </form>
                                    @elseif ($item->status === 'berjalan')
                                        <form action="{{ $item->jenis === 'booking' ? route('admin.booking.selesai', $item->id) : route('admin.penyewaan.selesai', $item->id) }}"
                                            method="POST" class="d-inline" onsubmit="return confirm('Akhiri penyewaan sekarang?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">Selesai</button>
                                        </form>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">Belum ada data penyewaan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $baris->links() }}
        </div>
    </div>
@endsection
