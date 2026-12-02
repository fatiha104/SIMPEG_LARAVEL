
@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<main class="dashboard-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        {{-- HEADER --}}
        <div class="page-heading">
            <div class="page-heading-copy">
                <span class="page-icon">
                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                </span>
                <div>
                    <p class="eyebrow mb-1">ADMIN WORKSPACE</p>
                    <h1 class="h3 mb-1">Dashboard Kepala Kepegawaian</h1>
                    <p class="text-muted mb-0">
                        Selamat datang, {{ auth()->user()->name ?? 'Kepala Kepegawaian' }}.
                        Kelola dan verifikasi administrasi kepegawaian RSUD.
                    </p>
                </div>
            </div>
        </div>

        {{-- RINGKASAN DATA --}}
        <section class="row g-3 mt-1">

            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ url('/admin/pegawai') }}" class="text-decoration-none">
                    <article class="metric-card metric-primary">
                        <div class="metric-top">
                            <span class="metric-label">Total Pegawai</span>
                            <span class="metric-icon">
                                <i class="bi bi-people"></i>
                            </span>
                        </div>
                        <div class="metric-value">1.284</div>
                        <div class="metric-meta">
                            <span>Data seluruh pegawai RSUD</span>
                        </div>
                    </article>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ url('/admin/pegawai') }}" class="text-decoration-none">
                    <article class="metric-card metric-warning">
                        <div class="metric-top">
                            <span class="metric-label">Verifikasi Data</span>
                            <span class="metric-icon">
                                <i class="bi bi-person-check"></i>
                            </span>
                        </div>
                        <div class="metric-value">12</div>
                        <div class="metric-meta">
                            <span>Data menunggu pemeriksaan</span>
                        </div>
                    </article>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ url('/admin/dokumen') }}" class="text-decoration-none">
                    <article class="metric-card metric-success">
                        <div class="metric-top">
                            <span class="metric-label">Verifikasi Dokumen</span>
                            <span class="metric-icon">
                                <i class="bi bi-folder-check"></i>
                            </span>
                        </div>
                        <div class="metric-value">24</div>
                        <div class="metric-meta">
                            <span>Dokumen menunggu pemeriksaan</span>
                        </div>
                    </article>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ url('/admin/cuti') }}" class="text-decoration-none">
                    <article class="metric-card metric-danger">
                        <div class="metric-top">
                            <span class="metric-label">Persetujuan Cuti</span>
                            <span class="metric-icon">
                                <i class="bi bi-calendar-check"></i>
                            </span>
                        </div>
                        <div class="metric-value">8</div>
                        <div class="metric-meta">
                            <span>Pengajuan menunggu persetujuan</span>
                        </div>
                    </article>
                </a>
            </div>

        </section>

        {{-- MENU PENGELOLAAN --}}
        <section class="row g-3 mt-1">

            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ url('/admin/pegawai') }}" class="text-decoration-none">
                    <article class="metric-card">
                        <div class="metric-top">
                            <span class="metric-label">Pengelolaan Pegawai</span>
                            <span class="metric-icon">
                                <i class="bi bi-person-vcard"></i>
                            </span>
                        </div>
                        <div class="metric-value" style="font-size:21px;">
                            Data Pegawai
                        </div>
                        <div class="metric-meta">
                            <span>Periksa dan verifikasi data pegawai</span>
                        </div>
                    </article>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ url('/admin/dokumen') }}" class="text-decoration-none">
                    <article class="metric-card">
                        <div class="metric-top">
                            <span class="metric-label">Arsip Kepegawaian</span>
                            <span class="metric-icon">
                                <i class="bi bi-folder2-open"></i>
                            </span>
                        </div>
                        <div class="metric-value" style="font-size:21px;">
                            Dokumen
                        </div>
                        <div class="metric-meta">
                            <span>Periksa dan verifikasi dokumen</span>
                        </div>
                    </article>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ url('/admin/cuti') }}" class="text-decoration-none">
                    <article class="metric-card">
                        <div class="metric-top">
                            <span class="metric-label">Layanan Kepegawaian</span>
                            <span class="metric-icon">
                                <i class="bi bi-calendar2-check"></i>
                            </span>
                        </div>
                        <div class="metric-value" style="font-size:21px;">
                            Pengajuan Cuti
                        </div>
                        <div class="metric-meta">
                            <span>Periksa dan setujui pengajuan cuti</span>
                        </div>
                    </article>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <a href="{{ url('/admin/riwayat') }}" class="text-decoration-none">
                    <article class="metric-card">
                        <div class="metric-top">
                            <span class="metric-label">Riwayat Kepegawaian</span>
                            <span class="metric-icon">
                                <i class="bi bi-clock-history"></i>
                            </span>
                        </div>
                        <div class="metric-value" style="font-size:21px;">
                            Penempatan
                        </div>
                        <div class="metric-meta">
                            <span>Lihat dan kelola riwayat penempatan</span>
                        </div>
                    </article>
                </a>
            </div>

        </section>

        {{-- TABEL PENGAJUAN TERBARU --}}
        <section class="panel mt-3">

            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-clipboard-check"></i>
                        <span>Pengajuan Menunggu Pemeriksaan</span>
                    </h2>
                    <p class="text-muted mb-0">
                        Daftar pekerjaan yang perlu ditindaklanjuti.
                    </p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Nama Pegawai</th>
                            <th>Jenis Pengajuan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>
                                <i class="bi bi-person-circle text-primary me-2"></i>
                                Andi Saputra
                            </td>
                            <td>Perubahan Data Pegawai</td>
                            <td>25 November 2026</td>
                            <td>
                                <span class="badge text-bg-warning">
                                    Menunggu Verifikasi
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ url('/admin/pegawai') }}"
                                   class="btn btn-light btn-sm">
                                    Periksa
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <i class="bi bi-person-circle text-primary me-2"></i>
                                Siti Rahmawati
                            </td>
                            <td>Unggah Dokumen</td>
                            <td>25 November 2026</td>
                            <td>
                                <span class="badge text-bg-warning">
                                    Menunggu Verifikasi
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ url('/admin/dokumen') }}"
                                   class="btn btn-light btn-sm">
                                    Periksa
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <i class="bi bi-person-circle text-primary me-2"></i>
                                Rina Marlina
                            </td>
                            <td>Pengajuan Cuti</td>
                            <td>24 November 2026</td>
                            <td>
                                <span class="badge text-bg-warning">
                                    Menunggu Persetujuan
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ url('/admin/cuti') }}"
                                   class="btn btn-light btn-sm">
                                    Periksa
                                </a>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <div class="p-3 text-center">
                <a href="{{ url('/admin/pegawai') }}"
                   class="small fw-semibold text-decoration-none">
                    Lihat Pengelolaan Pegawai
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

        </section>

        {{-- INFORMASI DAN AKTIVITAS --}}
        <section class="row g-3 mt-1">

            <div class="col-12 col-xl-6">
                <div class="panel h-100">

                    <div class="panel-header">
                        <div>
                            <h2 class="h5 mb-1 section-title">
                                <i class="bi bi-activity"></i>
                                <span>Aktivitas Verifikasi</span>
                            </h2>
                            <p class="text-muted mb-0">
                                Informasi aktivitas administrasi kepegawaian.
                            </p>
                        </div>
                    </div>

                    <div class="activity-list">

                        <div class="activity-item">
                            <span class="activity-dot bg-success"></span>
                            <div>
                                <p class="mb-1 fw-semibold">
                                    Verifikasi Data Pegawai
                                </p>
                                <p class="text-muted small mb-0">
                                    Data pegawai yang diajukan perlu diperiksa
                                    sebelum dinyatakan valid.
                                </p>
                            </div>
                        </div>

                        <div class="activity-item">
                            <span class="activity-dot bg-primary"></span>
                            <div>
                                <p class="mb-1 fw-semibold">
                                    Pemeriksaan Dokumen
                                </p>
                                <p class="text-muted small mb-0">
                                    Pastikan dokumen yang diunggah sesuai
                                    dengan persyaratan kepegawaian.
                                </p>
                            </div>
                        </div>

                        <div class="activity-item">
                            <span class="activity-dot bg-warning"></span>
                            <div>
                                <p class="mb-1 fw-semibold">
                                    Persetujuan Cuti
                                </p>
                                <p class="text-muted small mb-0">
                                    Periksa permohonan cuti sebelum
                                    memberikan keputusan.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <div class="col-12 col-xl-6">
                <div class="panel h-100">

                    <div class="panel-header">
                        <div>
                            <h2 class="h5 mb-1 section-title">
                                <i class="bi bi-info-circle"></i>
                                <span>Informasi Pengelolaan</span>
                            </h2>
                            <p class="text-muted mb-0">
                                Tugas Kepala Kepegawaian.
                            </p>
                        </div>
                    </div>

                    <div class="p-3">

                        <p class="fw-semibold mb-2">
                            Selamat menggunakan SIMPEG RSUD.
                        </p>

                        <p class="text-muted small mb-3">
                            Dashboard ini digunakan untuk mengelola
                            administrasi kepegawaian, memeriksa perubahan
                            data pegawai, dan memverifikasi dokumen.
                        </p>

                        <p class="text-muted small mb-0">
                            Selain itu, Kepala Kepegawaian dapat memeriksa
                            pengajuan cuti serta melihat dan mengelola
                            riwayat penempatan pegawai.
                        </p>

                    </div>

                </div>
            </div>

        </section>

    </div>
</main>
@endsection
