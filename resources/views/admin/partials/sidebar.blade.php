
<aside class="admin-sidebar" id="adminSidebar" aria-label="Main navigation">

    {{-- Logo Aplikasi --}}
    <div class="sidebar-header">
        <a class="brand-mark" href="{{ url('/admin') }}" aria-label="Dashboard">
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

    <nav class="sidebar-nav">

        {{-- Dashboard --}}
        <a class="nav-link active" href="{{ url('/admin') }}" aria-current="page">
            <span class="nav-icon">
                <i class="bi bi-speedometer2" aria-hidden="true"></i>
            </span>
            <span class="nav-text">Dashboard</span>
        </a>

        <div class="px-3 pt-3 pb-2 text-uppercase small text-muted fw-semibold">
            Menu Utama
        </div>

        {{-- Data Pegawai --}}
        <a class="nav-link" href="{{ url('/admin/pegawai') }}">
            <span class="nav-icon">
                <i class="bi bi-people" aria-hidden="true"></i>
            </span>
            <span class="nav-text">Data Pegawai</span>
        </a>

        {{-- Verifikasi Dokumen --}}
        <a class="nav-link" href="{{ url('/admin/dokumen') }}">
            <span class="nav-icon">
                <i class="bi bi-folder-check" aria-hidden="true"></i>
            </span>
            <span class="nav-text">Dokumen Kepegawaian</span>
        </a>

        {{-- Riwayat Penempatan --}}
        <a class="nav-link" href="{{ url('/admin/riwayat') }}">
    <span class="nav-icon">
        <i class="bi bi-clock-history" aria-hidden="true"></i>
    </span>
    <span class="nav-text">Riwayat Penempatan</span>
</a>

{{-- Laporan Data Pegawai --}}
        <a class="nav-link" href="{{ url('/admin/laporan/pegawai') }}">
            <span class="nav-icon">
                <i class="bi bi-file-earmark-bar-graph" aria-hidden="true"></i>
            </span>
            <span class="nav-text">Laporan Data Pegawai</span>
        </a>

        <div class="px-3 pt-3 pb-2 text-uppercase small text-muted fw-semibold">
            Layanan cuti
        </div>

        {{-- Pengajuan Cuti --}}
        <a class="nav-link" href="{{ url('/admin/cuti') }}">
            <span class="nav-icon">
                <i class="bi bi-calendar-check" aria-hidden="true"></i>
            </span>
            <span class="nav-text">Pengajuan Cuti</span>
        </a>

    </nav>

    
</aside>
