<ul class="navbar-nav bg-dark sidebar sidebar-dark accordion shadow" id="accordionSidebar"
    style="border-right: 1px solid rgba(255,255,255,0.1);">

    <!-- Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center py-4"
        href="{{ route('admin.dashboard') }}">
        <div class="sidebar-brand-icon">
            <i class="fas fa-envelope-open-text fa-lg text-white"></i>
        </div>
        <div class="sidebar-brand-text mx-3 fw-bold">E-Surat</div>
    </a>

    <!-- Divider -->
    <div class="text-secondary text-uppercase small px-3 mt-2 mb-1">Main Menu</div>

    <!-- Dashboard -->
    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt me-2 text-info"></i> Dashboard
        </a>
    </li>

    @role('staff-Tu|kades')
    <!-- Manajemen Pengguna -->
    <div class="text-secondary text-uppercase small px-3 mt-3 mb-1">Manajemen Pengguna</div>

    <li class="nav-item {{ request()->routeIs('data.user') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('data.user') }}">
            <i class="fas fa-users text-success me-2"></i> Data Pengguna
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('kantor-desa.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('kantor-desa.index') }}">
            <i class="fas fa-users-cog me-2 text-light"></i> Pengguna Kantor Desa
        </a>
    </li>
    @endrole

    @role('staff-Tu|kades')
    <!-- Data Surat Masuk -->
    <div class="text-secondary text-uppercase small px-3 mt-3 mb-1">Data Surat Masuk</div>

    <li class="nav-item {{ request()->routeIs('admin.admin-datasurat.keterangan_tidak_mampu') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.admin-datasurat.keterangan_tidak_mampu') }}">
            <i class="bi bi-file-earmark-text text-warning me-2"></i> Surat Tidak Mampu
            @if($pendingTidakMampu > 0)
                <span class="badge bg-danger rounded-pill float-end">{{ $pendingTidakMampu }}</span>
            @endif
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.admin-datasurat.keterangan_kematian') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.admin-datasurat.keterangan_kematian') }}">
            <i class="bi bi-file-earmark-text text-danger me-2"></i> Surat Kematian
            @if($pendingKematian > 0)
                <span class="badge bg-danger rounded-pill float-end">{{ $pendingKematian }}</span>
            @endif
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.admin-datasurat.keterangan_berdomisilidiri') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.admin-datasurat.keterangan_berdomisilidiri') }}">
            <i class="bi bi-file-earmark-text text-primary me-2"></i> Surat Domisili
            @if($pendingDomisili > 0)
                <span class="badge bg-danger rounded-pill float-end">{{ $pendingDomisili }}</span>
            @endif
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.admin-datasurat.keterangan_belummenikah') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.admin-datasurat.keterangan_belummenikah') }}">
            <i class="bi bi-file-earmark-text me-2 text-light"></i> Surat Belum Menikah
            @if($pendingBelumMenikah > 0)
                <span class="badge bg-danger rounded-pill float-end">{{ $pendingBelumMenikah }}</span>
            @endif
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('admin.admin-datasurat.keterangan_sudahmenikah') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.admin-datasurat.keterangan_sudahmenikah') }}">
            <i class="bi bi-file-earmark-text me-2 text-light"></i> Surat Sudah Menikah
            @if($pendingSudahMenikah > 0)
                <span class="badge bg-danger rounded-pill float-end">{{ $pendingSudahMenikah }}</span>
            @endif
        </a>
    </li>
    @endrole

    @role('sekretaris|kades')
    <!-- Surat Keluar -->
    <div class="text-secondary text-uppercase small px-3 mt-3 mb-1">Surat Keluar</div>
    <li class="nav-item {{ request()->routeIs('admin.suratkeluar.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.suratkeluar.index') }}">
            <i class="fas fa-paper-plane text-light me-2"></i> Surat Keluar
        </a>
    </li>
    @endrole

    @role(['staff-Tu|sekretaris|kades'])
    <!-- Riwayat -->
    <div class="text-secondary text-uppercase small px-3 mt-3 mb-1">Riwayat</div>
    <li class="nav-item {{ request()->routeIs('admin.riwayat-surat.index') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin.riwayat-surat.index') }}">
            <i class="bi bi-archive text-warning me-2"></i> Riwayat Surat
        </a>
    </li>
    @endrole
</ul>
