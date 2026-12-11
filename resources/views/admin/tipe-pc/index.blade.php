@extends('layout.admin')

@section('title', 'Tipe PC')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Tipe PC</h6>
            <a href="{{ route('admin.tipe-pc.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Tipe PC
            </a>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.tipe-pc.index') }}" class="form-inline mb-3">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control mr-2"
                    placeholder="Cari nama tipe">
                <button type="submit" class="btn btn-primary mr-2"><i class="fas fa-search"></i></button>
                <a href="{{ route('admin.tipe-pc.index') }}" class="btn btn-secondary">Reset</a>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Tipe</th>
                            <th>Jumlah PC</th>
                            <th>Jumlah Paket</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tipePc as $item)
                            <tr>
                                <td>{{ $tipePc->firstItem() + $loop->index }}</td>
                                <td>{{ $item->nama_tipe_pc }}</td>
                                <td>{{ $item->komputer_count }}</td>
                                <td>{{ $item->paket_count }}</td>
                                <td>
                                    <a href="{{ route('admin.tipe-pc.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('admin.tipe-pc.destroy', $item) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Hapus tipe PC ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">Data tipe PC tidak ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $tipePc->links() }}
        </div>
    </div>
@endsection
