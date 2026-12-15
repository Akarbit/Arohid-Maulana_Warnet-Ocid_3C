<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.paket.*') ? 'active' : '' }}" href="{{ route('admin.paket.index') }}">Paket Billing</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('admin.komputer.*') ? 'active' : '' }}" href="{{ route('admin.komputer.index') }}">Data Komputer</a>
    </li>
</ul>
