
@extends('admin.layouts.app')

@section('title', 'Verifikasi Pengajuan Cuti')

@section('content')
@php
    // Data demo, belum terhubung ke database
    $pengajuan = [
        [
            'id' => 1,
            'nama' => 'Ahmad Fauzi',
            'nip' => '198501012010011001',
            'jenis' => 'Cuti Tahunan',
            'mulai' => '10 Desember 2026',
            'selesai' => '12 Desember 2026',
            'lama' => 3,
            'status' => 'Menunggu Persetujuan',
        ],
        [
            'id' => 2,
            'nama' => 'Siti Rahma',
            'nip' => '199002152015032002',
            'jenis' => 'Cuti Tahunan',
            'mulai' => '3 November 2026',
            'selesai' => '4 November 2026',
            'lama' => 2,
            'status' => 'Disetujui',
        ],
        [
            'id' => 3,
            'nama' => 'Budi Santoso',
            'nip' => '198703102012011003',
            'jenis' => 'Cuti Tahunan',
            'mulai' => '20 Oktober 2026',
            'selesai' => '22 Oktober 2026',
            'lama' => 3,
            'status' => 'Ditolak',
        ],
    ];

    $menunggu = collect($pengajuan)
        ->where('status', 'Menunggu Persetujuan')->count();

    $disetujui = collect($pengajuan)
        ->where('status', 'Disetujui')->count();

    $ditolak = collect($pengajuan)
        ->where('status', 'Ditolak')->count();
@endphp

<main class="dashboard-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        {{-- HEADER HALAMAN --}}
        <div class="page-heading mb-4">
            <div class="page-heading-copy">
                <div class="page-icon">
                    <i class="bi bi-calendar2-check"></i>
                </div>

                <div>
                    <div class="eyebrow">ADMIN WORKSPACE</div>
                    <h1 class="h4 mb-1">Verifikasi Pengajuan Cuti</h1>
                    <p class="text-muted mb-0">
                        Periksa pengajuan cuti pegawai dan berikan persetujuan
                        sesuai ketentuan yang berlaku.
                    </p>
                </div>
            </div>
        </div>

        {{-- RINGKASAN PENGAJUAN --}}
        <section class="row g-3 mb-3">

            <div class="col-12 col-sm-6 col-xl-4">
                <article class="metric-card metric-warning">
                    <div class="metric-top">
                        <span class="metric-label">Menunggu Persetujuan</span>
                        <span class="metric-icon">
                            <i class="bi bi-clock-history"></i>
                        </span>
                    </div>

                    <div class="metric-value">{{ $menunggu }}</div>

                    <div class="metric-meta">
                        <span>Pengajuan perlu diperiksa</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-4">
                <article class="metric-card metric-success">
                    <div class="metric-top">
                        <span class="metric-label">Disetujui</span>
                        <span class="metric-icon">
                            <i class="bi bi-check-circle"></i>
                        </span>
                    </div>

                    <div class="metric-value">{{ $disetujui }}</div>

                    <div class="metric-meta">
                        <span>Pengajuan telah disetujui</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-4">
                <article class="metric-card metric-danger">
                    <div class="metric-top">
                        <span class="metric-label">Ditolak</span>
                        <span class="metric-icon">
                            <i class="bi bi-x-circle"></i>
                        </span>
                    </div>

                    <div class="metric-value">{{ $ditolak }}</div>

                    <div class="metric-meta">
                        <span>Pengajuan tidak disetujui</span>
                    </div>
                </article>
            </div>

        </section>

        {{-- DAFTAR PENGAJUAN CUTI --}}
        <section class="panel">

            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-clipboard-check"></i>
                        <span>Daftar Pengajuan Cuti Pegawai</span>
                    </h2>

                    <p class="text-muted mb-0">
                        Daftar pengajuan cuti pegawai yang masuk untuk diperiksa
                        dan diberikan keputusan.
                    </p>
                </div>
            </div>

            {{-- PENCARIAN DAN FILTER --}}
            <div class="p-3 border-bottom">
                <div class="row g-2">

                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-search"></i>
                            </span>

                            <input
                                type="text"
                                id="cariPengajuan"
                                class="form-control"
                                placeholder="Cari nama pegawai atau NIP..."
                            >
                        </div>
                    </div>

                    <div class="col-md-4">
                        <select id="filterStatus" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="Menunggu Persetujuan">
                                Menunggu Persetujuan
                            </option>
                            <option value="Disetujui">Disetujui</option>
                            <option value="Ditolak">Ditolak</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="button"
                            class="btn btn-light w-100"
                            onclick="resetFilter()">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </button>
                    </div>

                </div>
            </div>

            {{-- TABEL PENGAJUAN --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0"
                    id="tabelPengajuan">

                    <thead>
                        <tr>
                            <th style="width: 55px;">No.</th>
                            <th>Nama Pegawai</th>
                            <th>NIP</th>
                            <th>Jenis Cuti</th>
                            <th>Tanggal Cuti</th>
                            <th>Lamanya</th>
                            <th>Status</th>
                            <th style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($pengajuan as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $item['nama'] }}
                                    </div>
                                </td>

                                <td>{{ $item['nip'] }}</td>

                                <td>{{ $item['jenis'] }}</td>

                                <td>
                                    <div>{{ $item['mulai'] }}</div>
                                    <small class="text-muted">
                                        s.d. {{ $item['selesai'] }}
                                    </small>
                                </td>

                                <td>{{ $item['lama'] }} hari</td>

                                <td>
                                    @if ($item['status'] == 'Menunggu Persetujuan')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu Persetujuan
                                        </span>
                                    @elseif ($item['status'] == 'Disetujui')
                                        <span class="badge bg-success">
                                            Disetujui
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ url('/admin/cuti/edit/' . $item['id']) }}"
                                        class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye me-1"></i>
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

                {{-- JIKA DATA TIDAK DITEMUKAN --}}
                <div id="dataKosong"
                    class="text-center text-muted py-4 d-none">
                    <i class="bi bi-search fs-3 d-block mb-2"></i>
                    Pengajuan cuti tidak ditemukan.
                </div>
            </div>

            <div class="p-3">
                <small class="text-muted">
                    * Admin bertugas memeriksa pengajuan dan memberikan
                    keputusan persetujuan atau penolakan cuti pegawai.
                </small>
            </div>

        </section>

    </div>
</main>

{{-- FILTER TABEL --}}
<script>
    const cariPengajuan = document.getElementById('cariPengajuan');
    const filterStatus = document.getElementById('filterStatus');
    const tabel = document.getElementById('tabelPengajuan');
    const jumlahBaris = tabel.querySelectorAll('tbody tr');
    const dataKosong = document.getElementById('dataKosong');

    function filterData() {
        const kataKunci = cariPengajuan.value.toLowerCase().trim();
        const statusDipilih = filterStatus.value.toLowerCase();

        let jumlah = 0;

        jumlahBaris.forEach((row) => {
            const teks = row.innerText.toLowerCase();
            const status = row.cells[6].innerText.toLowerCase().trim();

            const cocokCari = teks.includes(kataKunci);
            const cocokStatus =
                !statusDipilih || status.includes(statusDipilih);

            if (cocokCari && cocokStatus) {
                row.style.display = '';
                row.cells[0].innerText = ++jumlah;
            } else {
                row.style.display = 'none';
            }
        });

        tabel.classList.toggle('d-none', jumlah === 0);
        dataKosong.classList.toggle('d-none', jumlah !== 0);
    }

    function resetFilter() {
        cariPengajuan.value = '';
        filterStatus.value = '';
        filterData();
    }

    cariPengajuan.addEventListener('input', filterData);
    filterStatus.addEventListener('change', filterData);
</script>

@endsection
