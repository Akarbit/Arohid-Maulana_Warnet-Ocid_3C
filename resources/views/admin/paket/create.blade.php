@extends('layout.admin')

@section('title', 'Tambah Paket')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.paket.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('admin.paket._form')

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.paket.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
