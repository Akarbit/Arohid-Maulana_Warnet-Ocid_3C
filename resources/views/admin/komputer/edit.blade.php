@extends('layout.admin')

@section('title', 'Edit Komputer')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.komputer.update', $komputer) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.komputer._form')

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.komputer.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
