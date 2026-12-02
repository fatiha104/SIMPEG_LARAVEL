
@extends('admin.layouts.app')

@section('title', 'Pemeriksaan Data Pegawai')

@section('content')
@php
    $dataPegawai = [
        1 => [
            'nama' => 'Andi Saputra',
            'nip' => '199001012015011001',
            'tempat_lahir' => 'Padang',
            'tanggal_lahir' => '01 Januari 1990',
            'jenis_kelamin' => 'Laki-laki',
            'jenis' => 'PNS',
            'pangkat' => 'Penata',
            'golongan' => 'III.c',
            'jenis_jabatan' => 'JFT',
            'jabatan' => 'Perawat',
            'tmt_cpns' => '01 Januari 2015',
            'pendidikan' => 'S1',
            'str' => '-',
            'sip' => '-',
            'kgb' => '-',
            'status' => 'Menunggu Verifikasi',
        ],

        2 => [
            'nama' => 'Siti Rahmawati',
            'nip' => '199205102016012002',
            'tempat_lahir' => 'Bukittinggi',
            'tanggal_lahir' => '10 Mei 1992',
            'jenis_kelamin' => 'Perempuan',
            'jenis' => 'PNS',
            'pangkat' => 'Penata',
            'golongan' => 'III.c',
            'jenis_jabatan' => 'JFT',
            'jabatan' => 'Bidan',
            'tmt_cpns' => '01 Januari 2016',
            'pendidikan' => 'S1',
            'str' => '-',
            'sip' => '-',
            'kgb' => '-',
            'status' => 'Terverifikasi',
        ],

        3 => [
            'nama' => 'Rina Marlina',
            'nip' => '199403152018012003',
            'tempat_lahir' => 'Payakumbuh',
            'tanggal_lahir' => '15 Maret 1994',
            'jenis_kelamin' => 'Perempuan',
            'jenis' => 'PPPK',
            'pangkat' => '-',
            'golongan' => '-',
            'jenis_jabatan' => 'Administrasi',
            'jabatan' => 'Administrasi',
            'tmt_cpns' => '-',
            'pendidikan' => 'S1',
            'str' => '-',
            'sip' => '-',
            'kgb' => '-',
            'status' => 'Perlu Perbaikan',
        ],
    ];

    $pegawai = $dataPegawai[$id ?? 1] ?? $dataPegawai[1];
@endphp

<main class="dashboard-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        {{-- HEADER HALAMAN --}}
        <div class="page-heading">
            <div class="page-heading-copy">
                <span class="page-icon">
                    <i class="bi bi-person-check" aria-hidden="true"></i>
                </span>

                <div>
                    <p class="eyebrow mb-1">ADMIN WORKSPACE</p>
                    <h1 class="h3 mb-1">Pemeriksaan Data Pegawai</h1>
                    <p class="text-muted mb-0">
                        Periksa identitas pribadi dan data kepegawaian pegawai.
                    </p>
                </div>
            </div>

            <div class="heading-actions">
                <a href="{{ url('/admin/pegawai') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>
        </div>

        {{-- INFORMASI --}}
        <div class="alert alert-info d-flex align-items-center mt-3 mb-3">
            <i class="bi bi-info-circle fs-4 me-3"></i>
            <div>
                <strong>Informasi Pemeriksaan</strong>
                <div class="small">
                    Periksa kesesuaian data pegawai dengan dokumen pendukung.
                    Jika terdapat ketidaksesuaian, berikan catatan perbaikan.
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
                        <h2 class="h4 mb-1">{{ $pegawai['nama'] }}</h2>

                        <p class="text-muted mb-2">
                            NIP. {{ $pegawai['nip'] }}
                        </p>

                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge text-bg-primary">
                                {{ $pegawai['jenis'] }}
                            </span>
                            <span class="badge text-bg-light">
                                Golongan {{ $pegawai['golongan'] }}
                            </span>
                            <span class="badge text-bg-light">
                                {{ $pegawai['jenis_jabatan'] }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-auto mt-3 mt-md-0">
                        @if ($pegawai['status'] === 'Terverifikasi')
                            <span class="badge text-bg-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Terverifikasi
                            </span>
                        @elseif ($pegawai['status'] === 'Menunggu Verifikasi')
                            <span class="badge text-bg-warning">
                                <i class="bi bi-clock-history me-1"></i>
                                Menunggu Verifikasi
                            </span>
                        @else
                            <span class="badge text-bg-danger">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                Perlu Perbaikan
                            </span>
                        @endif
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
                        <div class="fw-semibold">{{ $pegawai['nama'] }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">NIP</small>
                        <div class="fw-semibold">{{ $pegawai['nip'] }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Tempat Lahir</small>
                        <div class="fw-semibold">{{ $pegawai['tempat_lahir'] }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Tanggal Lahir</small>
                        <div class="fw-semibold">{{ $pegawai['tanggal_lahir'] }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Jenis Kelamin</small>
                        <div class="fw-semibold">{{ $pegawai['jenis_kelamin'] }}</div>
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
                        Informasi status dan jabatan pegawai.
                    </p>
                </div>
            </div>

            <div class="p-3 p-lg-4">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Jenis Pegawai</small>
                        <div class="fw-semibold">{{ $pegawai['jenis'] }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Pangkat</small>
                        <div class="fw-semibold">{{ $pegawai['pangkat'] }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Golongan</small>
                        <div class="fw-semibold">{{ $pegawai['golongan'] }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Jenis Jabatan</small>
                        <div class="fw-semibold">{{ $pegawai['jenis_jabatan'] }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Jabatan</small>
                        <div class="fw-semibold">{{ $pegawai['jabatan'] }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">TMT CPNS</small>
                        <div class="fw-semibold">{{ $pegawai['tmt_cpns'] }}</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Pendidikan Terakhir</small>
                        <div class="fw-semibold">{{ $pegawai['pendidikan'] }}</div>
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
                        <div class="fw-semibold">{{ $pegawai['str'] }}</div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Nomor SIP</small>
                        <div class="fw-semibold">{{ $pegawai['sip'] }}</div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Nomor KGB</small>
                        <div class="fw-semibold">{{ $pegawai['kgb'] }}</div>
                    </div>

                </div>
            </div>
        </section>

        {{-- CATATAN PEMERIKSAAN --}}
        <section class="panel mb-3">

            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-chat-left-text"></i>
                        <span>Catatan Pemeriksaan</span>
                    </h2>
                    <p class="text-muted mb-0">
                        Isi catatan apabila data pegawai perlu diperbaiki.
                    </p>
                </div>
            </div>

            <div class="p-3 p-lg-4">
                <label for="catatan_admin" class="form-label">
                    Catatan Admin
                </label>

                <textarea
                    id="catatan_admin"
                    class="form-control"
                    rows="3"
                    placeholder="Tuliskan bagian data yang perlu diperbaiki..."
                ></textarea>
            </div>
        </section>

        {{-- TOMBOL TINDAKAN --}}
        <div class="d-flex justify-content-end flex-wrap gap-2">

            <a href="{{ url('/admin/pegawai') }}" class="btn btn-light">
                Kembali
            </a>

            <button type="button" class="btn btn-danger" id="btnPerbaikan">
                <i class="bi bi-x-circle me-1"></i>
                Perlu Perbaikan
            </button>

            <button type="button" class="btn btn-success" id="btnVerifikasi">
                <i class="bi bi-check-circle me-1"></i>
                Verifikasi Data
            </button>

        </div>

    </div>
</main>

<script>
document.getElementById('btnVerifikasi').addEventListener('click', function () {
    alert('Fitur verifikasi masih dalam tahap pengembangan. Status belum disimpan.');
});

document.getElementById('btnPerbaikan').addEventListener('click', function () {
    const catatan = document.getElementById('catatan_admin').value.trim();

    if (!catatan) {
        alert('Silakan isi catatan pemeriksaan terlebih dahulu.');
        document.getElementById('catatan_admin').focus();
        return;
    }

    alert('Fitur pengembalian data untuk perbaikan masih dalam tahap pengembangan.');
});
</script>

@endsection
