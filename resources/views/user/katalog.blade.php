@extends('layout.user')

@section('title', 'Paket Billing')

@section('content')
    <section class="container mt-4">
        <h3 class="font-weight-bold text-gray-800 mb-3">Paket Billing</h3>

        {{-- Pencarian + filter tipe: kata kunci ikut di URL (?q=&tipe=) --}}
        <form method="GET" action="{{ route('paket.katalog') }}" class="form-inline mb-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control mr-2 mb-2"
                placeholder="Cari nama paket">

            <select name="tipe" class="form-control mr-2 mb-2">
                <option value="">Semua tipe PC</option>
                @foreach ($tipePc as $t)
                    <option value="{{ $t->id }}" @selected(request('tipe') == $t->id)>{{ $t->nama_tipe_pc }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary mr-2 mb-2"><i class="fas fa-search"></i> Cari</button>
            <a href="{{ route('paket.katalog') }}" class="btn btn-secondary mb-2">Reset</a>
        </form>

        <div class="row">
            @forelse ($paket as $item)
                @include('user._kartu-paket')
            @empty
                <div class="col-12 text-center text-muted py-5">Paket tidak ditemukan.</div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center">
            {{ $paket->links() }}
        </div>
    </section>
@endsection
