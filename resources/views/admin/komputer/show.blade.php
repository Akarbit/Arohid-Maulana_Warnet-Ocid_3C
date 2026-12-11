@extends('layout.admin')

@section('title', 'Detail Komputer')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3 text-center">
                    <img src="{{ $komputer->gambar_url }}" alt="Foto {{ $komputer->nama_pc }}"
                        class="img-fluid img-thumbnail">
                </div>
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Nama PC</label>
                        <input type="text" class="form-control" value="{{ $komputer->nama_pc }}" readonly>
                    </div>
                    <div class="form-group">
                        <label>Tipe PC</label>
                        <input type="text" class="form-control" value="{{ $komputer->tipePc->nama_tipe_pc }}" readonly>
                    </div>
                    <div class="form-group">
                        <label>Spesifikasi</label>
                        <textarea class="form-control" rows="3" readonly>{{ $komputer->spesifikasi }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Harga per Jam</label>
                        <input type="text" class="form-control" value="Rp {{ number_format($komputer->harga_per_jam, 0, ',', '.') }}" readonly>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <input type="text" class="form-control" value="{{ ucfirst($komputer->status) }}" readonly>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.komputer.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection
