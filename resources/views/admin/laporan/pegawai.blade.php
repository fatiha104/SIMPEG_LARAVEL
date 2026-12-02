
@extends('admin.layouts.app')

@section('title', 'Laporan Data Pegawai')

@section('content')
@php
    // Data contoh, belum terhubung ke database
    $pegawai = [
        [
            'nip' => '198501012010011001',
            'nama' => 'Ahmad Fauzi',
            'jk' => 'Laki-laki',
            'jabatan' => 'Perawat',
            'ruangan' => 'Instalasi Rawat Inap',
            'pendidikan' => 'S1 Keperawatan',
            'golongan' => 'III/c',
        ],
        [
            'nip' => '199002152015032002',
            'nama' => 'Siti Rahma',
            'jk' => 'Perempuan',
            'jabatan' => 'Bidan',
            'ruangan' => 'Poliklinik',
            'pendidikan' => 'D4 Kebidanan',
            'golongan' => 'III/b',
        ],
        [
            'nip' => '198703102012011003',
            'nama' => 'Budi Santoso',
            'jk' => 'Laki-laki',
            'jabatan' => 'Tenaga Administrasi',
            'ruangan' => 'Bagian Umum',
            'pendidikan' => 'S1 Administrasi',
            'golongan' => 'III/a',
        ],
        [
            'nip' => '199305102018012004',
            'nama' => 'Dewi Anggraini',
            'jk' => 'Perempuan',
            'jabatan' => 'Apoteker',
            'ruangan' => 'Instalasi Farmasi',
            'pendidikan' => 'S1 Farmasi',
            'golongan' => 'III/c',
        ],
    ];

    $totalPegawai = count($pegawai);
    $lakiLaki = collect($pegawai)->where('jk', 'Laki-laki')->count();
    $perempuan = collect($pegawai)->where('jk', 'Perempuan')->count();
@endphp

<main class="dashboard-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        {{-- HEADER HALAMAN --}}
        <div class="page-heading mb-4">
            <div class="page-heading-copy">
                <div class="page-icon">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                </div>

                <div>
                    <div class="eyebrow">ADMIN WORKSPACE</div>
                    <h1 class="h4 mb-1">Laporan Data Pegawai</h1>
                    <p class="text-muted mb-0">
                        Rekapitulasi data pegawai berdasarkan jabatan, ruangan,
                        pendidikan terakhir, dan golongan.
                    </p>
                </div>
            </div>

            <div class="heading-actions">
                <button type="button" class="btn btn-primary"
                    onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>
                    Cetak Laporan
                </button>
            </div>
        </div>

        {{-- RINGKASAN PEGAWAI --}}
        <section class="row g-3 mb-3">

            <div class="col-12 col-sm-6 col-xl-4">
                <article class="metric-card metric-primary">
                    <div class="metric-top">
                        <span class="metric-label">Total Pegawai</span>
                        <span class="metric-icon">
                            <i class="bi bi-people"></i>
                        </span>
                    </div>
                    <div class="metric-value">{{ $totalPegawai }}</div>
                    <div class="metric-meta">
                        <span>Seluruh data pegawai</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-4">
                <article class="metric-card metric-success">
                    <div class="metric-top">
                        <span class="metric-label">Pegawai Laki-laki</span>
                        <span class="metric-icon">
                            <i class="bi bi-person"></i>
                        </span>
                    </div>
                    <div class="metric-value">{{ $lakiLaki }}</div>
                    <div class="metric-meta">
                        <span>Jumlah pegawai laki-laki</span>
                    </div>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-xl-4">
                <article class="metric-card metric-warning">
                    <div class="metric-top">
                        <span class="metric-label">Pegawai Perempuan</span>
                        <span class="metric-icon">
                            <i class="bi bi-person"></i>
                        </span>
                    </div>
                    <div class="metric-value">{{ $perempuan }}</div>
                    <div class="metric-meta">
                        <span>Jumlah pegawai perempuan</span>
                    </div>
                </article>
            </div>

        </section>

        {{-- DAFTAR LAPORAN --}}
        <section class="panel">

            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-clipboard-data"></i>
                        <span>Rekapitulasi Data Pegawai</span>
                    </h2>

                    <p class="text-muted mb-0">
                        Daftar identitas dan informasi kepegawaian seluruh pegawai.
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
                                id="cariPegawai"
                                class="form-control"
                                placeholder="Cari nama pegawai atau NIP..."
                            >
                        </div>
                    </div>

                    <div class="col-md-4">
                        <select id="filterRuangan" class="form-select">
                            <option value="">Semua Ruangan</option>
                            @foreach (collect($pegawai)->pluck('ruangan')->unique() as $ruangan)
                                <option value="{{ $ruangan }}">
                                    {{ $ruangan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button type="button" class="btn btn-light w-100"
                            onclick="resetFilter()">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </button>
                    </div>

                </div>
            </div>

            {{-- AREA YANG AKAN DICETAK --}}
            <div id="printArea">

                {{-- KOP LAPORAN --}}
                <div class="print-header">
                    <div class="print-logo">
                        <img src="{{ asset('assets/images/logopyk.png') }}"
                            alt="Logo RSUD dr. Adnaan WD Payakumbuh">
                    </div>

                    <div class="print-title">
                        <h3>RSUD dr. Adnaan WD Payakumbuh</h3>
                        <h4>LAPORAN DATA PEGAWAI</h4>
                    </div>
                </div>

                {{-- TABEL LAPORAN --}}
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0"
                        id="tabelPegawai">

                        <thead>
                            <tr>
                                <th style="width: 55px;">No.</th>
                                <th>Nama Pegawai</th>
                                <th>NIP</th>
                                <th>Jenis Kelamin</th>
                                <th>Jabatan</th>
                                <th>Ruangan Saat Ini</th>
                                <th>Pendidikan Terakhir</th>
                                <th>Golongan</th>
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
                                    <td>{{ $item['jk'] }}</td>
                                    <td>{{ $item['jabatan'] }}</td>
                                    <td>{{ $item['ruangan'] }}</td>
                                    <td>{{ $item['pendidikan'] }}</td>

                                    <td>
                                        <span class="badge bg-primary-subtle text-primary">
                                            {{ $item['golongan'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                    <div id="dataKosong" class="text-center text-muted py-4 d-none">
                        <i class="bi bi-search fs-3 d-block mb-2"></i>
                        Data pegawai tidak ditemukan.
                    </div>
                </div>

            </div>

            <div class="p-3">
                <small class="text-muted">
                    * Laporan menampilkan data pegawai berdasarkan informasi
                    kepegawaian yang tersedia.
                </small>
            </div>

        </section>

    </div>
</main>

{{-- FILTER TABEL --}}
<script>
    const cariPegawai = document.getElementById('cariPegawai');
    const filterRuangan = document.getElementById('filterRuangan');
    const tabel = document.getElementById('tabelPegawai');
    const jumlahBaris = tabel.querySelectorAll('tbody tr');
    const dataKosong = document.getElementById('dataKosong');

    function filterData() {
        const kataKunci = cariPegawai.value.toLowerCase();
        const ruanganDipilih = filterRuangan.value.toLowerCase();

        let jumlah = 0;

        jumlahBaris.forEach((row) => {
            const teks = row.innerText.toLowerCase();
            const ruangan = row.cells[5].innerText.toLowerCase();

            const cocokCari = teks.includes(kataKunci);
            const cocokRuangan =
                !ruanganDipilih || ruangan === ruanganDipilih;

            if (cocokCari && cocokRuangan) {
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
        cariPegawai.value = '';
        filterRuangan.value = '';
        filterData();
    }

    cariPegawai.addEventListener('input', filterData);
    filterRuangan.addEventListener('change', filterData);
</script>

{{-- PENGATURAN CETAK --}}
<style>
    /* Kop laporan hanya muncul saat dicetak */
    @media screen {
        .print-header {
            display: none;
        }
    }

    @media print {

        @page {
            size: landscape;
            margin: 1.5cm;
        }

        /* Sembunyikan seluruh halaman */
        body * {
            visibility: hidden !important;
        }

        /* Tampilkan hanya area laporan */
        #printArea,
        #printArea * {
            visibility: visible !important;
        }

        #printArea {
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
            color: black !important;
        }

        /* Kop laporan */
        .print-header {
            display: flex !important;
            align-items: center;
            justify-content: center;
            gap: 20px;
            width: 100%;
            padding-bottom: 12px;
            margin-bottom: 20px;
            border-bottom: 3px solid black;
            text-align: center;
        }

        .print-logo {
            flex: 0 0 85px;
        }

        .print-logo img {
            display: block;
            width: 85px;
            height: 85px;
            object-fit: contain;
        }

        .print-title {
            flex: 1;
            text-align: center;
            padding-right: 85px;
        }

        .print-title h3 {
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 8px;
            text-transform: uppercase;
            color: black !important;
        }

        .print-title h4 {
            font-size: 15px;
            font-weight: bold;
            margin: 0;
            color: black !important;
        }

        /* Tabel laporan */
        #tabelPegawai {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 10px !important;
            margin: 0 !important;
        }

        #tabelPegawai th,
        #tabelPegawai td {
            border: 1px solid black !important;
            padding: 7px 5px !important;
            color: black !important;
            background: white !important;
            vertical-align: middle !important;
        }

        #tabelPegawai th {
            text-align: center !important;
            font-weight: bold !important;
        }

        #tabelPegawai td:first-child,
        #tabelPegawai td:last-child {
            text-align: center !important;
        }

        #tabelPegawai tr {
            page-break-inside: avoid !important;
        }

        /* Hilangkan tampilan responsif saat mencetak */
        .table-responsive {
            overflow: visible !important;
        }

        /* Hindari pemotongan tabel */
        #printArea {
            page-break-inside: auto;
        }
    }
</style>

@endsection
