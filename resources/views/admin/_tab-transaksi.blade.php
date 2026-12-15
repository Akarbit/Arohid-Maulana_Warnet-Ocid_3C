<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.penyewaan.*') ? 'active' : '' }}" href="{{ route('admin.penyewaan.index') }}">Penyewaan</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.penjualan.*') ? 'active' : '' }}" href="{{ route('admin.penjualan.index') }}">Penjualan</a>
    </li>
</ul>
