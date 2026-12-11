@extends('layout.admin')

@section('title', 'Data Komputer')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Unit Komputer</h6>
            <a href="{{ route('admin.komputer.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Komputer
            </a>
        </div>
        <div class="card-body">
            {{-- Cari berdasarkan tipe PC + filter status: ikut di URL (?q=&status=) --}}
            <form method="GET" action="{{ route('admin.komputer.index') }}" class="form-inline mb-3">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control mr-2 mb-2"
                    placeholder="Cari tipe PC (Reguler / VIP / Gaming Pro)" style="min-width: 280px;">

                <select name="status" class="form-control mr-2 mb-2">
                    <option value="">Semua status</option>
                    @foreach (['tersedia' => 'Tersedia', 'dipakai' => 'Dipakai', 'rusak' => 'Rusak'] as $val => $label)
                        <option value="{{ $val }}" @selected(request('status') == $val)>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary mr-2 mb-2"><i class="fas fa-search"></i></button>
                <a href="{{ route('admin.komputer.index') }}" class="btn btn-secondary mb-2">Reset</a>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama PC</th>
                            <th>Tipe PC</th>
                            <th>Spesifikasi</th>
                            <th>Harga/Jam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($komputer as $item)
                            <tr>
                                <td>{{ $komputer->firstItem() + $loop->index }}</td>
                                <td><img src="{{ $item->gambar_url }}" alt="{{ $item->nama_pc }}" class="img-thumbnail" style="width: 70px; height: 50px; object-fit: cover;"></td>
                                <td>{{ $item->nama_pc }}</td>
                                <td>{{ $item->tipePc->nama_tipe_pc }}</td>
                                <td>{{ $item->spesifikasi }}</td>
                                <td>Rp {{ number_format($item->harga_per_jam, 0, ',', '.') }}</td>
                                <td>
                                    @if ($item->status == 'tersedia')
                                        <span class="badge badge-success">Tersedia</span>
                                    @elseif ($item->status == 'dipakai')
                                        <span class="badge badge-warning">Dipakai</span>
                                    @else
                                        <span class="badge badge-danger">Rusak</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.komputer.show', $item) }}" class="btn btn-info btn-sm">Detail</a>
                                    <a href="{{ route('admin.komputer.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('admin.komputer.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus komputer ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Data komputer tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $komputer->links() }}
        </div>
    </div>
@endsection
