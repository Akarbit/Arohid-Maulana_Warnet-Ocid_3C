@extends('layout.admin')

@section('title', 'Edit Paket')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.paket.update', $paket) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.paket._form')

                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('admin.paket.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
