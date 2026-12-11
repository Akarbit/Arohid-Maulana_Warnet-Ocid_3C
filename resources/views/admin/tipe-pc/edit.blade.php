@extends('layout.admin')

@section('title', 'Edit Tipe PC')

@section('content')
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin.tipe-pc.update', $tipePc) }}" method="POST">
                @csrf
                @method('PUT')

                @include('admin.tipe-pc._form')

                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('admin.tipe-pc.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
