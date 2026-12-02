
@extends('layouts.app')

@section('title', 'Pengajuan Cuti Tahunan')

@section('content')
@php
    // Data simulasi. Nantinya diambil dari database.
    $saldoCuti = [
        ['periode' => 'N-2', 'hak' => 12, 'terpakai' => 5, 'sisa' => 7],
        ['periode' => 'N-1', 'hak' => 12, 'terpakai' => 4, 'sisa' => 8],
        ['periode' => 'N', 'hak' => 12, 'terpakai' => 2, 'sisa' => 10],
    ];

    $riwayat = [
        [
            'tanggal' => '10 Desember 2026 - 12 Desember 2026',
            'jumlah' => 3,
            'status' => 'Menunggu Persetujuan Karu',
        ],
        [
            'tanggal' => '3 November 2026 - 4 November 2026',
            'jumlah' => 2,
            'status' => 'Disetujui',
        ],
    ];

    $totalSisa = collect($saldoCuti)->sum('sisa');
    $pengajuanDiproses = collect($riwayat)->where('status', '!=', 'Disetujui')->count();
@endphp

<main class="dashboard-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        {{-- HEADER --}}
        <div class="page-heading">
            <div class="page-heading-copy">
                <span class="page-icon">
                    <i class="bi bi-calendar-check" aria-hidden="true"></i>
                </span>
                <div>
                    <p class="eyebrow mb-1">LAYANAN KEPEGAWAIAN</p>
                    <h1 class="h3 mb-1">Pengajuan Cuti Tahunan</h1>
                    <p class="text-muted mb-0">
                        Ajukan cuti tahunan dan pantau proses persetujuannya.
                    </p>
                </div>
            </div>

            <a href="{{ url('/cuti/create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i>
                Ajukan Cuti
            </a>
        </div>

        {{-- RINGKASAN --}}
        <section class="row g-3 mt-1">

            <div class="col-12 col-md-6">
                <article class="metric-card metric-primary h-100">
                    <div class="metric-top">
                        <span class="metric-label">Total Sisa Cuti</span>
                        <span class="metric-icon">
                            <i class="bi bi-calendar-check"></i>
                        </span>
                    </div>

                    <div class="metric-value">
                        {{ $totalSisa }} Hari
                    </div>

                    <div class="metric-meta">
                        <span>Berdasarkan saldo cuti</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-md-6">
                <article class="metric-card metric-warning h-100">
                    <div class="metric-top">
                        <span class="metric-label">Pengajuan Diproses</span>
                        <span class="metric-icon">
                            <i class="bi bi-hourglass-split"></i>
                        </span>
                    </div>

                    <div class="metric-value">
                        {{ $pengajuanDiproses }}
                    </div>

                    <div class="metric-meta">
                        <span>Menunggu keputusan atasan</span>
                    </div>
                </article>
            </div>

        </section>

        {{-- RINCIAN SALDO CUTI --}}
        <section class="panel mt-3">

            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-calendar2-week"></i>
                        <span>Rincian Saldo Cuti Tahunan</span>
                    </h2>
                    <p class="text-muted mb-0">
                        Informasi hak cuti, cuti terpakai, dan sisa cuti.
                    </p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Periode</th>
                            <th class="text-center">Hak Cuti</th>
                            <th class="text-center">Cuti Terpakai</th>
                            <th class="text-center">Sisa Cuti</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($saldoCuti as $saldo)
                            <tr>
                                <td>{{ $saldo['periode'] }}</td>
                                <td class="text-center">{{ $saldo['hak'] }} hari</td>
                                <td class="text-center">{{ $saldo['terpakai'] }} hari</td>
                                <td class="text-center fw-semibold">
                                    {{ $saldo['sisa'] }} hari
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total Sisa Cuti</th>
                            <th class="text-center">{{ $totalSisa }} hari</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="p-3">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Saldo cuti akan dihitung otomatis sesuai ketentuan yang berlaku.
                </small>
            </div>

        </section>

        {{-- RIWAYAT PENGAJUAN --}}
        <section class="panel mt-3">

            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-clock-history"></i>
                        <span>Riwayat Pengajuan Cuti</span>
                    </h2>
                    <p class="text-muted mb-0">
                        Daftar pengajuan dan status persetujuan cuti tahunan Anda.
                    </p>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal Cuti</th>
                            <th>Jumlah Hari</th>
                            <th>Status Pengajuan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($riwayat as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item['tanggal'] }}</td>
                                <td>{{ $item['jumlah'] }} hari</td>
                                <td>
                                    @if ($item['status'] === 'Disetujui')
                                        <span class="badge text-bg-success">
                                            Disetujui
                                        </span>
                                    @else
                                        <span class="badge text-bg-warning">
                                            {{ $item['status'] }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <button type="button"
                                            class="btn btn-light btn-sm"
                                            onclick="alert('Detail pengajuan akan tersedia setelah database terhubung.')">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada pengajuan cuti.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </section>

    </div>
</main>
@endsection
