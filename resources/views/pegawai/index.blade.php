
@extends('layouts.app')

@section('title', 'Data Pegawai')

@section('content')
<main class="dashboard-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        {{-- HEADER HALAMAN --}}
        <div class="page-heading">
            <div class="page-heading-copy">
                <span class="page-icon">
                    <i class="bi bi-person-vcard" aria-hidden="true"></i>
                </span>

                <div>
                    <p class="eyebrow mb-1">PERSONAL WORKSPACE</p>
                    <h1 class="h3 mb-1">Data Pegawai</h1>
                    <p class="text-muted mb-0">
                        Informasi data pribadi dan kepegawaian Anda.
                    </p>
                </div>
            </div>

            <div class="heading-actions">
                <a href="{{ url('/pegawai/edit/1') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-pencil-square me-1"></i>
                    Edit Data
                </a>
            </div>
        </div>

        {{-- INFORMASI --}}
        <div class="alert alert-info d-flex align-items-center mt-3 mb-3">
            <i class="bi bi-info-circle fs-4 me-3"></i>
            <div>
                <strong>Informasi Data Pegawai</strong>
                <div class="small">
                    Pastikan data pribadi dan kepegawaian Anda sudah benar.
                    Perubahan data akan menunggu verifikasi bagian kepegawaian.
                </div>
            </div>
        </div>

        {{-- PROFIL PEGAWAI --}}
        <section class="panel mb-3">
            <div class="p-3 p-lg-4">
                <div class="row align-items-center">

                    <div class="col-md-auto text-center mb-3 mb-md-0">
                        <img
                            src="{{ asset('assets/images/avatar/avatar.jpg') }}"
                            alt="Foto Pegawai"
                            class="avatar-img"
                            style="width:120px;height:150px;object-fit:cover;border-radius:8px;"
                        >
                    </div>

                    <div class="col">
                        <p class="eyebrow mb-1">PROFIL PEGAWAI</p>
                        <h2 class="h4 mb-1">Nama Pegawai</h2>

                        <p class="text-muted mb-2">
                            NIP. 199XXXXXXXXXXXXX
                        </p>

                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge text-bg-primary">PNS</span>
                            <span class="badge text-bg-light">Golongan III.c</span>
                            <span class="badge text-bg-light">JFT</span>
                        </div>
                    </div>

                    <div class="col-md-auto mt-3 mt-md-0">
                        <span class="badge text-bg-warning">
                            <i class="bi bi-clock-history me-1"></i>
                            Menunggu Verifikasi
                        </span>
                    </div>

                </div>
            </div>
        </section>

        {{-- IDENTITAS PRIBADI --}}
        <section class="panel mb-3">

            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-person"></i>
                        <span>Identitas Pribadi</span>
                    </h2>

                    <p class="text-muted mb-0">
                        Informasi identitas diri pegawai.
                    </p>
                </div>
            </div>

            <div class="p-3 p-lg-4">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Nama Lengkap</small>
                        <div class="fw-semibold">Nama Pegawai</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Tempat Lahir</small>
                        <div class="fw-semibold">Padang</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Tanggal Lahir</small>
                        <div class="fw-semibold">01 Januari 2000</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Jenis Kelamin</small>
                        <div class="fw-semibold">Perempuan</div>
                    </div>

                </div>
            </div>
        </section>

        {{-- DATA KEPEGAWAIAN --}}
        <section class="panel mb-3">

            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-briefcase"></i>
                        <span>Data Kepegawaian</span>
                    </h2>

                    <p class="text-muted mb-0">
                        Informasi status dan riwayat kepegawaian.
                    </p>
                </div>
            </div>

            <div class="p-3 p-lg-4">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">NIP</small>
                        <div class="fw-semibold">199XXXXXXXXXXXXX</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Jenis Pegawai</small>
                        <div class="fw-semibold">PNS</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Pangkat</small>
                        <div class="fw-semibold">Penata</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Golongan</small>
                        <div class="fw-semibold">III.c</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Jenis Jabatan</small>
                        <div class="fw-semibold">JFT</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Jabatan</small>
                        <div class="fw-semibold">-</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">TMT CPNS</small>
                        <div class="fw-semibold">-</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Pendidikan Terakhir</small>
                        <div class="fw-semibold">S1</div>
                    </div>

                </div>
            </div>
        </section>

        {{-- NOMOR DOKUMEN --}}
        <section class="panel mb-3">

            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-card-text"></i>
                        <span>Nomor Dokumen Kepegawaian</span>
                    </h2>

                    <p class="text-muted mb-0">
                        Informasi nomor dokumen dan perizinan profesi.
                    </p>
                </div>
            </div>

            <div class="p-3 p-lg-4">
                <div class="row">

                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Nomor STR</small>
                        <div class="fw-semibold">-</div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Nomor SIP</small>
                        <div class="fw-semibold">-</div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Nomor KGB</small>
                        <div class="fw-semibold">-</div>
                    </div>

                </div>
            </div>
        </section>

    </div>
</main>
@endsection
