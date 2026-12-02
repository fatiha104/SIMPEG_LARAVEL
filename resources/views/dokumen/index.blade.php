
@extends('layouts.app')

@section('title', 'Dokumen Saya')

@section('content')
@php
    $dokumen = [
        ['id' => 1, 'nama' => 'Akta Kelahiran', 'jenis' => 'Wajib', 'status' => 'Belum Diunggah'],
        ['id' => 2, 'nama' => 'SK CPNS Terakhir', 'jenis' => 'Wajib', 'status' => 'Belum Diunggah'],
        ['id' => 3, 'nama' => 'SK KGB', 'jenis' => 'Wajib', 'status' => 'Belum Diunggah'],
        ['id' => 4, 'nama' => 'Nota Dinas/SK Penempatan', 'jenis' => 'Wajib', 'status' => 'Belum Diunggah'],
        ['id' => 5, 'nama' => 'Ijazah', 'jenis' => 'Wajib', 'status' => 'Belum Diunggah'],
        ['id' => 6, 'nama' => 'Transkrip Nilai', 'jenis' => 'Wajib', 'status' => 'Belum Diunggah'],
        ['id' => 7, 'nama' => 'STR', 'jenis' => 'Opsional', 'status' => 'Belum Diunggah'],
        ['id' => 8, 'nama' => 'SIP', 'jenis' => 'Opsional', 'status' => 'Belum Diunggah'],
        ['id' => 9, 'nama' => 'SK Tugas Belajar/Izin Belajar', 'jenis' => 'Opsional', 'status' => 'Belum Diunggah'],
        ['id' => 10, 'nama' => 'Akta Nikah/Cerai', 'jenis' => 'Opsional', 'status' => 'Belum Diunggah'],
        ['id' => 11, 'nama' => 'KTP', 'jenis' => 'Wajib', 'status' => 'Belum Diunggah'],
        ['id' => 12, 'nama' => 'BPJS', 'jenis' => 'Wajib', 'status' => 'Belum Diunggah'],
        ['id' => 13, 'nama' => 'Kartu Istri/Kartu Suami', 'jenis' => 'Opsional', 'status' => 'Belum Diunggah'],
        ['id' => 14, 'nama' => 'Kartu Pegawai', 'jenis' => 'Opsional', 'status' => 'Belum Diunggah'],
        ['id' => 15, 'nama' => 'Pas Foto', 'jenis' => 'Wajib', 'status' => 'Belum Diunggah'],
        ['id' => 16, 'nama' => 'Kartu Keluarga (KK)', 'jenis' => 'Wajib', 'status' => 'Belum Diunggah'],
    ];

    $total = count($dokumen);
    $terunggah = collect($dokumen)->whereIn('status', ['Menunggu Verifikasi', 'Disetujui'])->count();
    $persentase = $total > 0 ? round(($terunggah / $total) * 100) : 0;
@endphp

<main class="dashboard-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        {{-- HEADER HALAMAN --}}
        <div class="page-heading mb-4">
            <div class="page-heading-copy">
                <div class="page-icon">
                    <i class="bi bi-folder2-open"></i>
                </div>

                <div>
                    <div class="eyebrow">DATA KEPEGAWAIAN</div>
                    <h4 class="mb-1">Dokumen Saya</h4>
                    <p class="text-muted mb-0">
                        Kelola dan lengkapi dokumen kepegawaian Anda.
                    </p>
                </div>
            </div>

            <div class="heading-actions">
                <a href="{{ url('/dokumen/create') }}" class="btn btn-primary">
                    <i class="bi bi-upload me-1"></i>
                    Unggah Dokumen
                </a>
            </div>
        </div>

        {{-- KELENGKAPAN DOKUMEN --}}
        <div class="panel mb-4">
            <div class="p-4">

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <div class="section-title mb-1">
                            Kelengkapan Dokumen
                        </div>

                        <small class="text-muted">
                            {{ $terunggah }} dari {{ $total }} dokumen telah diunggah
                        </small>
                    </div>

                    <h5 class="mb-0" style="font-weight: 700;">
                        {{ $persentase }}%
                    </h5>
                </div>

                <div class="progress" style="height: 9px;">
                    <div
                        class="progress-bar"
                        role="progressbar"
                        style="width: {{ $persentase }}%"
                        aria-valuenow="{{ $persentase }}"
                        aria-valuemin="0"
                        aria-valuemax="100">
                    </div>
                </div>

            </div>
        </div>

        {{-- DAFTAR DOKUMEN --}}
        <div class="panel">

            <div class="panel-header">
                <div class="section-title">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Daftar Dokumen Kepegawaian
                </div>
            </div>

            <div class="p-3">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th style="width: 55px;">No.</th>
                                <th>Nama Dokumen</th>
                                <th>Ketentuan</th>
                                <th>Status</th>
                                <th style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($dokumen as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <div class="fw-semibold">
                                            {{ $item['nama'] }}
                                        </div>

                                        <small class="text-muted">
                                            File digital dokumen kepegawaian
                                        </small>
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

                                    <td>
                                        @if ($item['status'] === 'Disetujui')
                                            <span class="badge bg-success">
                                                Disetujui
                                            </span>
                                        @elseif ($item['status'] === 'Menunggu Verifikasi')
                                            <span class="badge bg-warning text-dark">
                                                Menunggu Verifikasi
                                            </span>
                                        @elseif ($item['status'] === 'Ditolak')
                                            <span class="badge bg-danger">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Belum Diunggah
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <a
                                            href="{{ url('/dokumen/create?jenis=' . urlencode($item['nama'])) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Unggah dokumen">
                                            <i class="bi bi-upload"></i>
                                        </a>

                                        <a
                                            href="{{ url('/dokumen/edit/' . $item['id']) }}"
                                            class="btn btn-sm btn-outline-secondary"
                                            title="Ubah dokumen">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                <small class="text-muted">
                    * Dokumen opsional hanya perlu diunggah apabila sesuai dengan kondisi pegawai.
                </small>

            </div>
        </div>

    </div>
</main>
@endsection
