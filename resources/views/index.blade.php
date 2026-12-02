
@extends('layouts.app')

@section('title', 'Dashboard Pegawai')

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
                    <p class="eyebrow mb-1">PERSONAL WORKSPACE</p>
                    <h1 class="h3 mb-1">Dashboard Pegawai</h1>
                    <p class="text-muted mb-0">
                        Selamat datang, {{ auth()->user()->name ?? 'Pegawai' }}.
                        Kelola informasi dan dokumen kepegawaian Anda.
                    </p>
                </div>
            </div>
        </div>

        {{-- MENU UTAMA --}}
        <section class="row g-3 mt-1">

            <div class="col-12 col-sm-6 col-xl-4">
                <a href="/pegawai" class="text-decoration-none">
                    <article class="metric-card metric-primary">
                        <div class="metric-top">
                            <span class="metric-label">Data Pegawai</span>
                            <span class="metric-icon">
                                <i class="bi bi-person-vcard"></i>
                            </span>
                        </div>
                        <div class="metric-value" style="font-size:21px;">
                            Profil Saya
                        </div>
                        <div class="metric-meta">
                            <span>Lihat dan perbarui data pegawai</span>
                        </div>
                    </article>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-xl-4">
                <a href="/dokumen" class="text-decoration-none">
                    <article class="metric-card metric-success">
                        <div class="metric-top">
                            <span class="metric-label">Dokumen Kepegawaian</span>
                            <span class="metric-icon">
                                <i class="bi bi-folder2-open"></i>
                            </span>
                        </div>
                        <div class="metric-value" style="font-size:21px;">
                            Arsip Saya
                        </div>
                        <div class="metric-meta">
                            <span>Unggah dan lihat dokumen pribadi</span>
                        </div>
                    </article>
                </a>
            </div>

            <div class="col-12 col-sm-6 col-xl-4">
                <a href="/cuti" class="text-decoration-none">
                    <article class="metric-card metric-warning">
                        <div class="metric-top">
                            <span class="metric-label">Layanan Kepegawaian</span>
                            <span class="metric-icon">
                                <i class="bi bi-calendar-check"></i>
                            </span>
                        </div>
                        <div class="metric-value" style="font-size:21px;">
                            Pengajuan Cuti
                        </div>
                        <div class="metric-meta">
                            <span>Ajukan dan pantau permohonan cuti</span>
                        </div>
                    </article>
                </a>
            </div>

        </section>

        {{-- INFORMASI PROFIL --}}
        <section class="row g-3 mt-1">
            <div class="col-12">
                <div class="panel h-100">
                    <div class="d-flex align-items-center gap-3 p-3 p-lg-4">

                        <div class="metric-icon"
                             style="width:65px;height:65px;font-size:27px;">
                            <i class="bi bi-person-circle"></i>
                        </div>

                        <div class="flex-grow-1">
                            <p class="eyebrow mb-1">PROFIL PEGAWAI</p>
                            <h2 class="h5 mb-1">
                                {{ auth()->user()->name ?? 'Nama Pegawai' }}
                            </h2>
                            <p class="text-muted small mb-0">
                                Lengkapi informasi pribadi dan data kepegawaian Anda.
                            </p>
                        </div>

                        <a href="{{ url('/pegawai/edit/1') }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil-square"></i>
                            Edit Profil
                        </a>

                    </div>
                </div>
            </div>
        </section>

        {{-- DOKUMEN KEPEGAWAIAN --}}
        <section class="panel mt-3">

            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-folder-check"></i>
                        <span>Dokumen Kepegawaian Saya</span>
                    </h2>
                    <p class="text-muted mb-0">
                        Kelola dan periksa kelengkapan dokumen kepegawaian.
                    </p>
                </div>

                <a href="{{ url('/dokumen/create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-cloud-arrow-up"></i>
                    Unggah Dokumen
                </a>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Nama Dokumen</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>
                                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                                Akta Kelahiran
                            </td>
                            <td>Dokumen Pribadi</td>
                            <td>
                                <span class="badge text-bg-secondary">
                                    Belum Diunggah
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="#" class="btn btn-light btn-sm">
                                    Unggah
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                                SK CPNS Terakhir
                            </td>
                            <td>Dokumen Kepegawaian</td>
                            <td>
                                <span class="badge text-bg-secondary">
                                    Belum Diunggah
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="#" class="btn btn-light btn-sm">
                                    Unggah
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                                SK Kenaikan Gaji Berkala
                            </td>
                            <td>Dokumen Kepegawaian</td>
                            <td>
                                <span class="badge text-bg-secondary">
                                    Belum Diunggah
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="#" class="btn btn-light btn-sm">
                                    Unggah
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                                Ijazah Terakhir
                            </td>
                            <td>Dokumen Pendidikan</td>
                            <td>
                                <span class="badge text-bg-secondary">
                                    Belum Diunggah
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="#" class="btn btn-light btn-sm">
                                    Unggah
                                </a>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                                Kartu Keluarga
                            </td>
                            <td>Dokumen Pribadi</td>
                            <td>
                                <span class="badge text-bg-secondary">
                                    Belum Diunggah
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="#" class="btn btn-light btn-sm">
                                    Unggah
                                </a>
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <div class="p-3 text-center">
                <a href="#" class="small fw-semibold text-decoration-none">
                    Lihat Semua Dokumen
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

        </section>

        {{-- INFORMASI DAN PEMBERITAHUAN --}}
        <section class="row g-3 mt-1">

            <div class="col-12 col-xl-6">
                <div class="panel h-100">

                    <div class="panel-header">
                        <div>
                            <h2 class="h5 mb-1 section-title">
                                <i class="bi bi-bell"></i>
                                <span>Pemberitahuan</span>
                            </h2>
                            <p class="text-muted mb-0">
                                Informasi terkait data kepegawaian Anda.
                            </p>
                        </div>
                    </div>

                    <div class="activity-list">

                        <div class="activity-item">
                            <span class="activity-dot bg-primary"></span>
                            <div>
                                <p class="mb-1 fw-semibold">
                                    Kelengkapan Dokumen
                                </p>
                                <p class="text-muted small mb-0">
                                    Pastikan seluruh dokumen kepegawaian
                                    telah diunggah.
                                </p>
                            </div>
                        </div>

                        <div class="activity-item">
                            <span class="activity-dot bg-warning"></span>
                            <div>
                                <p class="mb-1 fw-semibold">
                                    Verifikasi Data
                                </p>
                                <p class="text-muted small mb-0">
                                    Dokumen yang diunggah akan diperiksa
                                    oleh bagian kepegawaian.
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
                                <span>Informasi Layanan</span>
                            </h2>
                            <p class="text-muted mb-0">
                                Panduan penggunaan sistem.
                            </p>
                        </div>
                    </div>

                    <div class="p-3">
                        <p class="fw-semibold mb-2">
                            Selamat menggunakan SIMPEG RSUD.
                        </p>

                        <p class="text-muted small mb-3">
                            Silakan lengkapi data pribadi dan unggah
                            dokumen kepegawaian sesuai dengan jenis
                            dokumen yang diminta.
                        </p>

                        <p class="text-muted small mb-0">
                            Jika terdapat kesalahan data atau kendala
                            dalam pengunggahan dokumen, silakan
                            menghubungi bagian kepegawaian.
                        </p>
                    </div>

                </div>
            </div>

        </section>

    </div>
</main>
@endsection
