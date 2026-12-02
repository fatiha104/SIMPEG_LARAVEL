
@extends('admin.layouts.app')

@section('title', 'Periksa Pengajuan Cuti')

@section('content')
@php
    // Data demo, belum terhubung ke database
    $dataCuti = [
        1 => [
            'nama' => 'Ahmad Fauzi',
            'nip' => '198501012010011001',
            'jabatan' => 'Perawat',
            'masa_kerja' => '10 Tahun',
            'unit_kerja' => 'Instalasi Rawat Inap',
            'jenis' => 'Cuti Tahunan',
            'alasan' => 'Keperluan keluarga.',
            'mulai' => '10 Desember 2026',
            'selesai' => '12 Desember 2026',
            'lama' => '3 Hari',
            'alamat' => 'Jl. Sudirman, Payakumbuh',
            'telepon' => '081234567890',
            'status' => 'Menunggu Persetujuan',
        ],
        2 => [
            'nama' => 'Siti Rahma',
            'nip' => '199002152015032002',
            'jabatan' => 'Bidan',
            'masa_kerja' => '8 Tahun',
            'unit_kerja' => 'Poliklinik',
            'jenis' => 'Cuti Tahunan',
            'alasan' => 'Keperluan pribadi.',
            'mulai' => '3 November 2026',
            'selesai' => '4 November 2026',
            'lama' => '2 Hari',
            'alamat' => 'Jl. Veteran, Payakumbuh',
            'telepon' => '081234567891',
            'status' => 'Disetujui',
        ],
        3 => [
            'nama' => 'Budi Santoso',
            'nip' => '198703102012011003',
            'jabatan' => 'Tenaga Administrasi',
            'masa_kerja' => '7 Tahun',
            'unit_kerja' => 'Bagian Umum',
            'jenis' => 'Cuti Tahunan',
            'alasan' => 'Keperluan keluarga.',
            'mulai' => '20 Oktober 2026',
            'selesai' => '22 Oktober 2026',
            'lama' => '3 Hari',
            'alamat' => 'Jl. Ahmad Yani, Payakumbuh',
            'telepon' => '081234567892',
            'status' => 'Ditolak',
        ],
    ];

    $id = request()->route('id');
    $cuti = $dataCuti[$id] ?? $dataCuti[1];
@endphp

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="mb-1">Periksa Pengajuan Cuti</h4>
        <p class="text-muted mb-0">
            Periksa informasi pengajuan sebelum memberikan keputusan.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            {{-- Data Pegawai --}}
            <h6 class="fw-bold mb-3">I. Data Pegawai</h6>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="text-muted small">Nama Pegawai</label>
                    <div class="fw-semibold">{{ $cuti['nama'] }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">NIP</label>
                    <div class="fw-semibold">{{ $cuti['nip'] }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Jabatan</label>
                    <div>{{ $cuti['jabatan'] }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Masa Kerja</label>
                    <div>{{ $cuti['masa_kerja'] }}</div>
                </div>

                <div class="col-md-12">
                    <label class="text-muted small">Unit Kerja</label>
                    <div>{{ $cuti['unit_kerja'] }}</div>
                </div>
            </div>

            <hr>

            {{-- Informasi Cuti --}}
            <h6 class="fw-bold mb-3">II. Informasi Pengajuan Cuti</h6>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="text-muted small">Jenis Cuti</label>
                    <div>{{ $cuti['jenis'] }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Lamanya Cuti</label>
                    <div>{{ $cuti['lama'] }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Tanggal Mulai</label>
                    <div>{{ $cuti['mulai'] }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Tanggal Selesai</label>
                    <div>{{ $cuti['selesai'] }}</div>
                </div>

                <div class="col-md-12">
                    <label class="text-muted small">Alasan Cuti</label>
                    <div>{{ $cuti['alasan'] }}</div>
                </div>
            </div>

            <hr>

            {{-- Alamat --}}
            <h6 class="fw-bold mb-3">III. Alamat Selama Cuti</h6>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="text-muted small">Alamat</label>
                    <div>{{ $cuti['alamat'] }}</div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted small">Nomor Telepon</label>
                    <div>{{ $cuti['telepon'] }}</div>
                </div>
            </div>

            <hr>

            {{-- Keputusan Admin --}}
            <h6 class="fw-bold mb-3">IV. Keputusan Kepala Kepegawaian</h6>

            <div class="mb-3">
                <label class="form-label">Status Pengajuan</label>
                <div>
                    @if ($cuti['status'] == 'Menunggu Persetujuan')
                        <span class="badge bg-warning text-dark">
                            Menunggu Persetujuan
                        </span>
                    @elseif ($cuti['status'] == 'Disetujui')
                        <span class="badge bg-success">Disetujui</span>
                    @else
                        <span class="badge bg-danger">Ditolak</span>
                    @endif
                </div>
            </div>

            <div class="mb-4">
                <label for="catatan" class="form-label">
                    Catatan / Keterangan
                </label>
                <textarea id="catatan" class="form-control" rows="3"
                    placeholder="Masukkan catatan jika diperlukan..."></textarea>
            </div>

            <div class="d-flex justify-content-between flex-wrap gap-2">
                <a href="{{ url('/admin/cuti') }}" class="btn btn-light border">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>

                @if ($cuti['status'] == 'Menunggu Persetujuan')
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-danger"
                            onclick="tolakCuti()">
                            <i class="bi bi-x-circle me-1"></i>
                            Tolak Pengajuan
                        </button>

                        <button type="button" class="btn btn-success"
                            onclick="setujuiCuti()">
                            <i class="bi bi-check-circle me-1"></i>
                            Setujui Pengajuan
                        </button>
                    </div>
                @endif
            </div>

        </div>
    </div>

</div>

<script>
    function setujuiCuti() {
        if (confirm('Apakah Anda yakin ingin menyetujui pengajuan cuti ini?')) {
            alert('Pengajuan cuti berhasil disetujui (simulasi).');
        }
    }

    function tolakCuti() {
        const catatan = document.getElementById('catatan').value.trim();

        if (!catatan) {
            alert('Silakan isi catatan atau alasan penolakan terlebih dahulu.');
            return;
        }

        if (confirm('Apakah Anda yakin ingin menolak pengajuan cuti ini?')) {
            alert('Pengajuan cuti berhasil ditolak (simulasi).');
        }
    }
</script>
@endsection
