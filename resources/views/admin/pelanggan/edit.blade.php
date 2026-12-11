@extends('layout.admin')

@section('title', 'Edit Pelanggan')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.pelanggan.update', $pelanggan) }}" method="POST">
                @csrf
                @method('PUT')

                @include('admin.pelanggan._form')

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.pelanggan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
