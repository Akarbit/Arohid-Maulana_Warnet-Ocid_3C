@extends('layout.admin')

@section('title', 'Paket Billing')

@section('content')
    @include('admin._tab-master')

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Paket (produk yang dibeli pengunjung)</h6>
            <a href="{{ route('admin.paket.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Paket
            </a>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.paket.index') }}" class="form-inline mb-3">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control mr-2 mb-2"
                    placeholder="Cari nama paket">

                <select name="tipe" class="form-control mr-2 mb-2">
                    <option value="">Semua tipe</option>
                    @foreach ($tipePc as $t)
                        <option value="{{ $t->id }}" @selected(request('tipe') == $t->id)>{{ $t->nama_tipe_pc }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary mr-2 mb-2"><i class="fas fa-search"></i></button>
                <a href="{{ route('admin.paket.index') }}" class="btn btn-secondary mb-2">Reset</a>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama Paket</th>
                            <th>Tipe PC</th>
                            <th>Durasi</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($paket as $item)
                            <tr>
                                <td>{{ $paket->firstItem() + $loop->index }}</td>
                                <td><img src="{{ $item->gambar_url }}" alt="{{ $item->nama_paket }}" class="img-thumbnail"
                                        style="width: 70px; height: 50px; object-fit: cover;"></td>
                                <td>{{ $item->nama_paket }}</td>
                                <td>{{ $item->tipePc->nama_tipe_pc ?? '-' }}</td>
                                <td>{{ $item->durasi_jam }} jam</td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>
                                    @if ($item->stok == 0)
                                        <span class="badge badge-danger">Habis</span>
                                    @elseif ($item->stok <= 5)
                                        <span class="badge badge-warning">{{ $item->stok }}</span>
                                    @else
                                        <span class="badge badge-success">{{ $item->stok }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.paket.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('admin.paket.destroy', $item) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Hapus paket ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center">Data paket tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $paket->links() }}
        </div>
    </div>
@endsection
