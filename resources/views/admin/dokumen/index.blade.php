
@extends('admin.layouts.app')

@section('title', 'Dokumen Kepegawaian')

@section('content')
@php
    $jenisDokumen = [
        ['nama' => 'Akta Kelahiran', 'jenis' => 'Wajib'],
        ['nama' => 'SK CPNS Terakhir', 'jenis' => 'Wajib'],
        ['nama' => 'SK KGB', 'jenis' => 'Wajib'],
        ['nama' => 'Nota Dinas/SK Penempatan', 'jenis' => 'Wajib'],
        ['nama' => 'Ijazah', 'jenis' => 'Wajib'],
        ['nama' => 'Transkrip Nilai', 'jenis' => 'Wajib'],
        ['nama' => 'STR', 'jenis' => 'Opsional'],
        ['nama' => 'SIP', 'jenis' => 'Opsional'],
        ['nama' => 'SK Tugas Belajar/Izin Belajar', 'jenis' => 'Opsional'],
        ['nama' => 'Akta Nikah/Cerai', 'jenis' => 'Opsional'],
        ['nama' => 'KTP', 'jenis' => 'Wajib'],
        ['nama' => 'BPJS', 'jenis' => 'Wajib'],
        ['nama' => 'Kartu Istri/Kartu Suami', 'jenis' => 'Opsional'],
        ['nama' => 'Kartu Pegawai', 'jenis' => 'Opsional'],
        ['nama' => 'Pas Foto', 'jenis' => 'Wajib'],
        ['nama' => 'Kartu Keluarga (KK)', 'jenis' => 'Wajib'],
    ];

    // Contoh data dokumen pegawai
    $dokumen = [
        [
            'id' => 1,
            'nama_pegawai' => 'Andi Saputra',
            'nip' => '199001012015011001',
            'nama_dokumen' => 'SK CPNS Terakhir',
            'jenis' => 'Wajib',
            'tanggal' => '25 November 2026',
            'status' => 'Menunggu Verifikasi'
        ],
        [
            'id' => 2,
            'nama_pegawai' => 'Siti Rahmawati',
            'nip' => '199205102016012002',
            'nama_dokumen' => 'Ijazah',
            'jenis' => 'Wajib',
            'tanggal' => '24 November 2026',
            'status' => 'Disetujui'
        ],
        [
            'id' => 3,
            'nama_pegawai' => 'Rina Marlina',
            'nip' => '199403152018012003',
            'nama_dokumen' => 'STR',
            'jenis' => 'Opsional',
            'tanggal' => '23 November 2026',
            'status' => 'Ditolak'
        ],
        [
            'id' => 4,
            'nama_pegawai' => 'Andi Saputra',
            'nip' => '199001012015011001',
            'nama_dokumen' => 'Kartu Keluarga (KK)',
            'jenis' => 'Wajib',
            'tanggal' => '22 November 2026',
            'status' => 'Menunggu Verifikasi'
        ],
    ];

    $totalDokumen = count($dokumen);
    $menunggu = collect($dokumen)->where('status', 'Menunggu Verifikasi')->count();
    $disetujui = collect($dokumen)->where('status', 'Disetujui')->count();
    $ditolak = collect($dokumen)->where('status', 'Ditolak')->count();
@endphp

<main class="dashboard-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        {{-- HEADER HALAMAN --}}
        <div class="page-heading mb-4">
            <div class="page-heading-copy">
                <div class="page-icon">
                    <i class="bi bi-folder-check"></i>
                </div>

                <div>
                    <div class="eyebrow">ADMIN WORKSPACE</div>
                    <h1 class="h4 mb-1">Dokumen Kepegawaian</h1>
                    <p class="text-muted mb-0">
                        Periksa dan verifikasi dokumen kepegawaian seluruh pegawai RSUD.
                    </p>
                </div>
            </div>
        </div>

        {{-- INFORMASI --}}
        <div class="alert alert-info d-flex align-items-center mb-3">
            <i class="bi bi-info-circle fs-4 me-3"></i>
            <div>
                <strong>Informasi Verifikasi Dokumen</strong>
                <div class="small">
                    Periksa kesesuaian dokumen yang diunggah pegawai.
                    Dokumen yang belum sesuai dapat dikembalikan untuk diperbaiki.
                </div>
            </div>
        </div>

        {{-- RINGKASAN DOKUMEN --}}
        <section class="row g-3 mb-3">

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="metric-card metric-primary">
                    <div class="metric-top">
                        <span class="metric-label">Total Dokumen Masuk</span>
                        <span class="metric-icon">
                            <i class="bi bi-folder2-open"></i>
                        </span>
                    </div>
                    <div class="metric-value">{{ $totalDokumen }}</div>
                    <div class="metric-meta">
                        <span>Dokumen yang telah diunggah</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="metric-card metric-warning">
                    <div class="metric-top">
                        <span class="metric-label">Menunggu Verifikasi</span>
                        <span class="metric-icon">
                            <i class="bi bi-clock-history"></i>
                        </span>
                    </div>
                    <div class="metric-value">{{ $menunggu }}</div>
                    <div class="metric-meta">
                        <span>Perlu diperiksa</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="metric-card metric-success">
                    <div class="metric-top">
                        <span class="metric-label">Disetujui</span>
                        <span class="metric-icon">
                            <i class="bi bi-check-circle"></i>
                        </span>
                    </div>
                    <div class="metric-value">{{ $disetujui }}</div>
                    <div class="metric-meta">
                        <span>Dokumen telah sesuai</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="metric-card metric-danger">
                    <div class="metric-top">
                        <span class="metric-label">Perlu Perbaikan</span>
                        <span class="metric-icon">
                            <i class="bi bi-x-circle"></i>
                        </span>
                    </div>
                    <div class="metric-value">{{ $ditolak }}</div>
                    <div class="metric-meta">
                        <span>Dokumen perlu diperbaiki</span>
                    </div>
                </article>
            </div>

        </section>

        {{-- DAFTAR DOKUMEN --}}
        <section class="panel">

            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Daftar Dokumen Pegawai</span>
                    </h2>

                    <p class="text-muted mb-0">
                        Daftar dokumen yang telah diunggah oleh pegawai.
                    </p>
                </div>
            </div>

            {{-- PENCARIAN DAN FILTER --}}
            <div class="p-3 border-bottom">
                <div class="row g-2">

                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-search"></i>
                            </span>
                            <input
                                type="text"
                                class="form-control"
                                placeholder="Cari nama pegawai atau NIP..."
                            >
                        </div>
                    </div>

                    <div class="col-md-3">
                        <select class="form-select">
                            <option value="">Semua Jenis Dokumen</option>
                            @foreach ($jenisDokumen as $item)
                                <option value="{{ $item['nama'] }}">
                                    {{ $item['nama'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select class="form-select">
                            <option value="">Semua Status</option>
                            <option>Menunggu Verifikasi</option>
                            <option>Disetujui</option>
                            <option>Ditolak</option>
                        </select>
                    </div>

                    <div class="col-md-1">
                        <button type="button" class="btn btn-light w-100" title="Filter">
                            <i class="bi bi-funnel"></i>
                        </button>
                    </div>

                </div>
            </div>

            {{-- TABEL DOKUMEN --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th style="width: 55px;">No.</th>
                            <th>Nama Pegawai</th>
                            <th>Nama Dokumen</th>
                            <th>Ketentuan</th>
                            <th>Tanggal Unggah</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($dokumen as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item['nama_pegawai'] }}
                                    </div>
                                    <small class="text-muted">
                                        {{ $item['nip'] }}
                                    </small>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item['nama_dokumen'] }}
                                    </div>
                                </td>

                                <td>
                                    @if ($item['jenis'] === 'Wajib')
                                        <span class="badge bg-primary-subtle text-primary">
                                            Wajib
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            Opsional
                                        </span>
                                    @endif
                                </td>

                                <td>{{ $item['tanggal'] }}</td>

                                <td>
                                    @if ($item['status'] === 'Disetujui')
                                        <span class="badge bg-success">
                                            Disetujui
                                        </span>
                                    @elseif ($item['status'] === 'Menunggu Verifikasi')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu Verifikasi
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Perlu Perbaikan
                                        </span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <a
                                        href="{{ url('/admin/dokumen/edit/' . $item['id']) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Periksa dokumen">
                                        <i class="bi bi-eye me-1"></i>
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="p-3">
                <small class="text-muted">
                    * Daftar ini menampilkan contoh dokumen pegawai. Dokumen wajib dan opsional mengikuti ketentuan kepegawaian.
                </small>
            </div>

        </section>

    </div>
</main>
@endsection
