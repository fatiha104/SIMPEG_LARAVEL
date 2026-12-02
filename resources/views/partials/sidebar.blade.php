
<aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">

    {{-- Logo Aplikasi --}}
    <div class="sidebar-header">
        <a class="brand-mark" href="{{ url('/') }}" aria-label="Dashboard">
            <span class="brand-icon">
                <img src="{{ asset('assets/images/logopyk.png') }}?v=1" alt="Logo SIMPEG" class="img-fluid">
            </span>

            <span class="brand-copy">
                <span class="brand-title">SIMPEG</span>
                <span class="brand-subtitle">Sistem Informasi Kepegawaian</span>
                <span class="brand-subtitle">RSUD dr Adnaan WD Payakumbuh</span>
            </span>
        </a>
    </div>

    {{-- Menu Navigasi --}}
    <nav class="sidebar-nav">

        <div class="px-3 pt-3 pb-2 text-uppercase small text-muted fw-semibold">
            Menu Utama
        </div>

        {{-- Dashboard --}}
        <a class="nav-link {{ request()->path() == '/' ? 'active' : '' }}"
           href="{{ url('/') }}">
            <span class="nav-icon">
                <i class="bi bi-speedometer2"></i>
            </span>
            <span class="nav-text">Dashboard</span>
        </a>

        {{-- Data Pegawai --}}
        <a class="nav-link {{ request()->is('pegawai') ? 'active' : '' }}"
           href="{{ url('/pegawai') }}">
            <span class="nav-icon">
                <i class="bi bi-person-vcard"></i>
            </span>
            <span class="nav-text">Data Pegawai</span>
        </a>

        {{-- Dokumen Saya --}}
        <a class="nav-link {{ request()->is('dokumen') ? 'active' : '' }}"
           href="{{ url('/dokumen') }}">
            <span class="nav-icon">
                <i class="bi bi-folder2-open"></i>
            </span>
            <span class="nav-text">Dokumen Saya</span>
        </a>


        {{-- Layanan Cuti --}}
        <div class="px-3 pt-4 pb-2 text-uppercase small text-muted fw-semibold">
            Layanan Cuti
        </div>

        {{-- Pengajuan Cuti --}}
        <a class="nav-link {{ request()->is('cuti') ? 'active' : '' }}"
           href="{{ url('/cuti') }}">
            <span class="nav-icon">
                <i class="bi bi-calendar-plus"></i>
            </span>
            <span class="nav-text">Pengajuan Cuti</span>
        </a>


    </nav>

</aside>
