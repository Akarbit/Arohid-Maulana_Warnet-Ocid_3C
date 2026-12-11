{{-- Kartu satu paket. Dipakai di beranda dan katalog. Variabel: $item (Paket) --}}
<div class="col-lg-4 col-md-6 mb-4">
    <div class="card shadow-sm h-100 kartu-paket">
        <img src="{{ $item->gambar_url }}" class="card-img-top" alt="{{ $item->nama_paket }}">
        <div class="card-body d-flex flex-column">
            <span class="badge badge-primary align-self-start mb-2">{{ $item->tipePc->nama_tipe_pc ?? '-' }}</span>
            <h5 class="card-title font-weight-bold">{{ $item->nama_paket }}</h5>
            <p class="text-muted mb-1"><i class="far fa-clock"></i> {{ $item->durasi_jam }} jam</p>
            <p class="h5 text-primary mb-1">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>

            @if ($item->stok > 0)
                <p class="small text-success mb-3">Stok tersedia: {{ $item->stok }}</p>
            @else
                <p class="small text-danger mb-3">Stok habis</p>
            @endif

            <div class="mt-auto">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-block">
                        Masuk untuk booking
                    </a>
                @endguest

                @auth
                    @if (Auth::user()->isAdmin())
                        <button class="btn btn-secondary btn-block" disabled>Akun admin tidak dapat membeli</button>
                    @elseif ($item->stok > 0)
                        <a href="{{ route('booking.create', ['paket' => $item->id]) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-calendar-check"></i> Booking Paket Ini
                        </a>
                    @else
                        <button class="btn btn-secondary btn-block" disabled>Stok habis</button>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</div>
