
@extends('admin.layouts.app')

@section('title', 'Data Pegawai')

@section('content')
@php
    $pegawai = [
        [
            'id' => 1,
            'nama' => 'Andi Saputra',
            'nip' => '199001012015011001',
            'jenis' => 'PNS',
            'jabatan' => 'Perawat',
            'status' => 'Menunggu Verifikasi'
        ],
        [
            'id' => 2,
            'nama' => 'Siti Rahmawati',
            'nip' => '199205102016012002',
            'jenis' => 'PNS',
            'jabatan' => 'Bidan',
            'status' => 'Terverifikasi'
        ],
        [
            'id' => 3,
            'nama' => 'Rina Marlina',
            'nip' => '199403152018012003',
            'jenis' => 'PPPK',
            'jabatan' => 'Administrasi',
            'status' => 'Perlu Perbaikan'
        ],
    ];

    $total = count($pegawai);
    $menunggu = collect($pegawai)->where('status', 'Menunggu Verifikasi')->count();
    $terverifikasi = collect($pegawai)->where('status', 'Terverifikasi')->count();
    $perbaikan = collect($pegawai)->where('status', 'Perlu Perbaikan')->count();
@endphp

<main class="dashboard-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        {{-- HEADER HALAMAN --}}
        <div class="page-heading">
            <div class="page-heading-copy">
                <span class="page-icon">
                    <i class="bi bi-people" aria-hidden="true"></i>
                </span>

                <div>
                    <p class="eyebrow mb-1">ADMIN WORKSPACE</p>
                    <h1 class="h3 mb-1">Data Pegawai</h1>
                    <p class="text-muted mb-0">
                        Kelola dan verifikasi data pribadi serta kepegawaian seluruh pegawai RSUD.
                    </p>
                </div>
            </div>
        </div>

        {{-- INFORMASI --}}
        <div class="alert alert-info d-flex align-items-center mt-3 mb-3">
            <i class="bi bi-info-circle fs-4 me-3"></i>
            <div>
                <strong>Informasi Pengelolaan Data Pegawai</strong>
                <div class="small">
                    Periksa kesesuaian identitas dan data kepegawaian pegawai.
                    Data yang belum sesuai dapat dikembalikan untuk diperbaiki.
                </div>
            </div>
        </div>

        {{-- RINGKASAN DATA --}}
        <section class="row g-3 mb-3">

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="metric-card metric-primary">
                    <div class="metric-top">
                        <span class="metric-label">Total Pegawai</span>
                        <span class="metric-icon">
                            <i class="bi bi-people"></i>
                        </span>
                    </div>
                    <div class="metric-value">{{ $total }}</div>
                    <div class="metric-meta">
                        <span>Seluruh data pegawai</span>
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
                        <span>Data perlu diperiksa</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="metric-card metric-success">
                    <div class="metric-top">
                        <span class="metric-label">Terverifikasi</span>
                        <span class="metric-icon">
                            <i class="bi bi-person-check"></i>
                        </span>
                    </div>
                    <div class="metric-value">{{ $terverifikasi }}</div>
                    <div class="metric-meta">
                        <span>Data telah sesuai</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-3">
                <article class="metric-card metric-danger">
                    <div class="metric-top">
                        <span class="metric-label">Perlu Perbaikan</span>
                        <span class="metric-icon">
                            <i class="bi bi-exclamation-circle"></i>
                        </span>
                    </div>
                    <div class="metric-value">{{ $perbaikan }}</div>
                    <div class="metric-meta">
                        <span>Data perlu diperbaiki</span>
                    </div>
                </article>
            </div>

        </section>

        {{-- DAFTAR PEGAWAI --}}
        <section class="panel">

            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-person-lines-fill"></i>
                        <span>Daftar Data Pegawai</span>
                    </h2>
                    <p class="text-muted mb-0">
                        Daftar pegawai dan status pemeriksaan data.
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
                                placeholder="Cari nama atau NIP pegawai..."
                            >
                        </div>
                    </div>

                    <div class="col-md-3">
                        <select class="form-select">
                            <option value="">Semua Jenis Pegawai</option>
                            <option>PNS</option>
                            <option>PPPK</option>
                            <option>Non-ASN</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select class="form-select">
                            <option value="">Semua Status</option>
                            <option>Menunggu Verifikasi</option>
                            <option>Terverifikasi</option>
                            <option>Perlu Perbaikan</option>
                        </select>
                    </div>

                    <div class="col-md-1">
                        <button type="button" class="btn btn-light w-100" title="Filter">
                            <i class="bi bi-funnel"></i>
                        </button>
                    </div>

                </div>
            </div>

            {{-- TABEL PEGAWAI --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pegawai</th>
                            <th>NIP</th>
                            <th>Jenis Pegawai</th>
                            <th>Jabatan</th>
                            <th>Status Verifikasi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($pegawai as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item['nama'] }}
                                    </div>
                                </td>

                                <td>{{ $item['nip'] }}</td>

                                <td>{{ $item['jenis'] }}</td>

                                <td>{{ $item['jabatan'] }}</td>

                                <td>
                                    @if ($item['status'] === 'Terverifikasi')
                                        <span class="badge bg-success">
                                            Terverifikasi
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
                                        href="{{ url('/admin/pegawai/edit/' . $item['id']) }}"
                                        class="btn btn-sm btn-outline-primary">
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
                    * Data yang ditampilkan masih berupa contoh.
                </small>
            </div>

        </section>

    </div>
</main>
@endsection
