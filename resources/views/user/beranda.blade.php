@extends('layout.user')

@section('title', 'Beranda')

@section('content')
    <section class="hero text-center">
        <div class="container">
            <h1 class="display-4">Warnet Ocid</h1>
            <p class="lead mb-4">PC Reguler, VIP, hingga Gaming Pro. Beli paket billing dari rumah, tinggal main.</p>
            <a href="{{ route('paket.katalog') }}" class="btn btn-light btn-lg font-weight-bold">Lihat Paket Billing</a>
        </div>
    </section>

    <section class="container mt-5">
        <h3 class="font-weight-bold text-gray-800 mb-4">Paket Pilihan</h3>
        <div class="row">
            @forelse ($paketPilihan as $item)
                @include('user._kartu-paket')
            @empty
                <div class="col-12 text-center text-muted">Belum ada paket yang tersedia.</div>
            @endforelse
        </div>
        <div class="text-center">
            <a href="{{ route('paket.katalog') }}" class="btn btn-outline-primary">Lihat semua paket</a>
        </div>
    </section>

    <section class="container mt-5">
        <h3 class="font-weight-bold text-gray-800 mb-4">Tipe PC Kami</h3>
        <div class="row">
            @foreach ($tipePc as $t)
                <div class="col-md-4 mb-3">
                    <div class="card border-left-primary shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="font-weight-bold text-primary">{{ $t->nama_tipe_pc }}</h5>
                            <p class="mb-0 text-muted">{{ $t->komputer_count }} unit komputer</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
