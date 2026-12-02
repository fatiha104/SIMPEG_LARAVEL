
@extends('admin.layouts.app')

@section('title', 'Riwayat Penempatan')

@section('content')
<main class="dashboard-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        {{-- HEADER HALAMAN --}}
        <div class="page-heading mb-4">
            <div class="page-heading-copy">
                <div class="page-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <div class="eyebrow">DATA KEPEGAWAIAN</div>
                    <h4 class="mb-1">Riwayat Penempatan</h4>
                    <p class="text-muted mb-0">
                        Daftar riwayat penempatan ruangan dan unit kerja pegawai.
                    </p>
                </div>
            </div>

            <div class="heading-actions">
                <a href="{{ url('/admin/riwayat/create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Penempatan
                </a>
            </div>
        </div>

        {{-- INFORMASI --}}
        <div class="alert alert-info d-flex align-items-center mb-4">
            <i class="bi bi-info-circle fs-4 me-3"></i>
            <div>
                <strong>Informasi Riwayat Penempatan</strong>
                <div class="small">
                    Halaman ini menampilkan riwayat ruangan, seksi/kasubag,
                    bidang/bagian, serta periode penempatan pegawai.
                </div>
            </div>
        </div>

        {{-- IDENTITAS PEGAWAI --}}
        <div class="panel mb-4">
            <div class="p-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-person-circle fs-2 text-primary me-3"></i>
                    <div>
                        <h6 class="mb-1">Nama Pegawai</h6>
                        <small class="text-muted">NIP. 199XXXXXXXXXXXXX</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL RIWAYAT --}}
        <div class="panel">

            <div class="panel-header">
                <div class="section-title">
                    <i class="bi bi-clock-history me-2"></i>
                    Daftar Riwayat Penempatan
                </div>
            </div>

            <div class="p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th width="50" class="text-center">No</th>
                                <th>Ruangan</th>
                                <th>Seksi/Kasubag</th>
                                <th>Bidang/Bagian</th>
                                <th>Terhitung Mulai</th>
                                <th>Berakhir</th>
                                <th width="110" class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php
                                $riwayat = [
                                    [
                                        'id' => 1,
                                        'ruangan' => 'Ruang Rawat Inap',
                                        'seksi' => 'Kasubag Kepegawaian',
                                        'bidang' => 'Bagian Umum',
                                        'mulai' => '2022-01-01',
                                        'berakhir' => '2023-12-31'
                                    ],
                                    [
                                        'id' => 2,
                                        'ruangan' => 'Ruang Administrasi',
                                        'seksi' => 'Seksi Pelayanan',
                                        'bidang' => 'Bidang Pelayanan',
                                        'mulai' => '2024-01-01',
                                        'berakhir' => null
                                    ]
                                ];
                            @endphp

                            @forelse ($riwayat as $index => $item)
                                <tr>
                                    <td class="text-center">
                                        {{ $index + 1 }}
                                    </td>

                                    <td>{{ $item['ruangan'] }}</td>

                                    <td>{{ $item['seksi'] }}</td>

                                    <td>{{ $item['bidang'] }}</td>

                                    <td>
                                        {{ \Carbon\Carbon::parse($item['mulai'])->translatedFormat('d F Y') }}
                                    </td>

                                    <td>
                                        @if ($item['berakhir'])
                                            {{ \Carbon\Carbon::parse($item['berakhir'])->translatedFormat('d F Y') }}
                                        @else
                                            <span class="badge bg-success">Masih Aktif</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <a href="{{ url('/admin/riwayat/edit/' . $item['id']) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger"
                                            onclick="hapusRiwayat()"
                                            title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Belum ada riwayat penempatan.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</main>

<script>
function hapusRiwayat() {
    alert('Fitur hapus belum terhubung dengan database.');
}
</script>

@endsection
