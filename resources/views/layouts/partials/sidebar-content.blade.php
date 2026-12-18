<a href="{{ route('dashboard') }}" class="brand-box d-flex align-items-center text-white text-decoration-none mb-3">
    <div class="brand-icon me-2">
        <i class="bi bi-box-seam"></i>
    </div>
    <div>
        <div class="fw-bold lh-sm" style="font-size: 0.96rem;">Inventaris Gudang</div>
        <small class="text-secondary" style="font-size: 0.72rem;">Permintaan Barang Unit</small>
    </div>
</a>

<ul class="nav flex-column mb-auto">
    <li class="nav-item">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
    </li>

    @if(auth()->user()->isAdminGudang())
        <div class="nav-section">Master Data</div>
        <li class="nav-item">
            <a href="{{ route('units.index') }}" class="nav-link {{ request()->routeIs('units.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Data Unit
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('kategoris.index') }}" class="nav-link {{ request()->routeIs('kategoris.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Data Kategori
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('barangs.index') }}" class="nav-link {{ request()->routeIs('barangs.*') ? 'active' : '' }}">
                <i class="bi bi-boxes"></i> Data Barang
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Data Pengguna
            </a>
        </li>

        <div class="nav-section">Gudang & Laporan</div>
        <li class="nav-item">
            <a href="{{ route('stok-masuk.index') }}" class="nav-link {{ request()->routeIs('stok-masuk.*') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-in-down"></i> Barang Masuk
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('permintaans.index') }}" class="nav-link {{ request()->routeIs('permintaans.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i> Penyerahan Barang
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('laporan.mutasi') }}" class="nav-link {{ request()->routeIs('laporan.mutasi') ? 'active' : '' }}">
                <i class="bi bi-arrow-left-right"></i> Laporan Mutasi
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('laporan.stok') }}" class="nav-link {{ request()->routeIs('laporan.stok') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data"></i> Laporan Stok
            </a>
        </li>
    @endif

    @if(auth()->user()->isKepalaBagian())
        <div class="nav-section">Persetujuan & Laporan</div>
        <li class="nav-item">
            <a href="{{ route('permintaans.index') }}" class="nav-link {{ request()->routeIs('permintaans.*') ? 'active' : '' }}">
                <i class="bi bi-check2-square"></i> Daftar Permintaan
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('laporan.stok') }}" class="nav-link {{ request()->routeIs('laporan.stok') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data"></i> Laporan Stok
            </a>
        </li>
    @endif

    @if(auth()->user()->isStafUnit())
        <div class="nav-section">Permintaan Unit</div>
        <li class="nav-item">
            <a href="{{ route('permintaans.create') }}" class="nav-link {{ request()->routeIs('permintaans.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> Ajukan Permintaan
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('permintaans.index') }}" class="nav-link {{ request()->routeIs('permintaans.index', 'permintaans.show') ? 'active' : '' }}">
                <i class="bi bi-list-check"></i> Riwayat Permintaan
            </a>
        </li>
    @endif
</ul>

<div class="user-card mt-3">
    <div class="d-flex align-items-center gap-2 mb-2">
        <div class="avatar-circle">{{ $initials ?: 'U' }}</div>
        <div class="overflow-hidden">
            <div class="small text-white fw-semibold text-truncate">{{ auth()->user()->name }}</div>
            <div class="text-info" style="font-size: 0.72rem;">{{ auth()->user()->roleLabel() }}</div>
            @if(auth()->user()->unit)
                <div class="text-secondary text-truncate" style="font-size: 0.7rem;">{{ auth()->user()->unit->nama_unit }}</div>
            @endif
        </div>
    </div>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-light btn-sm w-100" style="font-size: 0.8rem;">
            <i class="bi bi-box-arrow-right me-1"></i> Keluar
        </button>
    </form>
</div>
