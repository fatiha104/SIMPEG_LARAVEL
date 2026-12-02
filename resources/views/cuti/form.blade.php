
@php
    // Data pegawai simulasi. Nantinya diambil dari akun pegawai.
    $pegawai = [
        'nama' => 'Nama Pegawai',
        'nip' => '198XXXXXXXXXXXXX',
        'jabatan' => 'Jabatan Pegawai',
        'masa_kerja' => '5 Tahun',
        'unit_kerja' => 'RSUD dr. Adnaan WD Payakumbuh',
    ];

    // Data saldo simulasi.
    $saldo = [
        ['periode' => 'N-2', 'sisa' => 7],
        ['periode' => 'N-1', 'sisa' => 8],
        ['periode' => 'N', 'sisa' => 10],
    ];
@endphp

<div class="panel">

    <div class="panel-header">
        <div>
            <h2 class="h5 mb-1 section-title">
                <i class="bi bi-file-earmark-plus"></i>
                <span>Formulir Pengajuan Cuti Tahunan</span>
            </h2>
            <p class="text-muted mb-0">
                Lengkapi informasi berikut untuk mengajukan cuti tahunan.
            </p>
        </div>
    </div>

    <div class="p-3 p-lg-4">

        <form id="formCuti">
            @csrf

            {{-- I. Data Pegawai --}}
            <section class="mb-4">

                <h2 class="h5 mb-3 section-title">
                    <i class="bi bi-person-vcard"></i>
                    <span>I. Data Pegawai</span>
                </h2>

                <div class="row g-3">

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">Nama Pegawai</label>
                        <input type="text" class="form-control"
                               value="{{ $pegawai['nama'] }}" readonly>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">NIP</label>
                        <input type="text" class="form-control"
                               value="{{ $pegawai['nip'] }}" readonly>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">Jabatan</label>
                        <input type="text" class="form-control"
                               value="{{ $pegawai['jabatan'] }}" readonly>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-semibold">Masa Kerja</label>
                        <input type="text" class="form-control"
                               value="{{ $pegawai['masa_kerja'] }}" readonly>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Unit Kerja</label>
                        <input type="text" class="form-control"
                               value="{{ $pegawai['unit_kerja'] }}" readonly>
                    </div>

                </div>
            </section>

            <div class="border-top my-4"></div>

            {{-- II. Jenis Cuti --}}
            <section class="mb-4">

                <h2 class="h5 mb-3 section-title">
                    <i class="bi bi-calendar-check"></i>
                    <span>II. Jenis Cuti yang Diambil</span>
                </h2>

                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold">Jenis Cuti</label>
                    <input type="text" class="form-control"
                           value="Cuti Tahunan" readonly>
                    <input type="hidden" name="jenis_cuti" value="Cuti Tahunan">
                </div>

            </section>

            <div class="border-top my-4"></div>

            {{-- III. Alasan Cuti --}}
            <section class="mb-4">

                <h2 class="h5 mb-3 section-title">
                    <i class="bi bi-chat-left-text"></i>
                    <span>III. Alasan Cuti</span>
                </h2>

                <label for="alasan" class="form-label fw-semibold">
                    Alasan Pengajuan <span class="text-danger">*</span>
                </label>

                <textarea name="alasan" id="alasan" class="form-control"
                          rows="3" required
                          placeholder="Tuliskan alasan pengajuan cuti tahunan Anda"></textarea>

            </section>

            <div class="border-top my-4"></div>

            {{-- IV. Lamanya Cuti --}}
            <section class="mb-4">

                <h2 class="h5 mb-3 section-title">
                    <i class="bi bi-calendar-range"></i>
                    <span>IV. Lamanya Cuti</span>
                </h2>

                <div class="row g-3">

                    <div class="col-12 col-md-6">
                        <label for="tanggal_mulai" class="form-label fw-semibold">
                            Mulai Tanggal <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="tanggal_mulai"
                               id="tanggal_mulai" class="form-control" required>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="tanggal_selesai" class="form-label fw-semibold">
                            Sampai Tanggal <span class="text-danger">*</span>
                        </label>
                        <input type="date" name="tanggal_selesai"
                               id="tanggal_selesai" class="form-control" required>
                    </div>

                </div>

                <div class="alert alert-info mt-3 mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Jumlah hari kerja akan dihitung oleh sistem berdasarkan
                    kalender kerja dan ketentuan hari libur yang berlaku.
                </div>

            </section>

            <div class="border-top my-4"></div>

            {{-- V. Catatan Cuti --}}
            <section class="mb-4">

                <h2 class="h5 mb-3 section-title">
                    <i class="bi bi-journal-text"></i>
                    <span>V. Catatan Cuti Tahunan</span>
                </h2>

                <div class="table-responsive">
                    <table class="table align-middle mb-2">

                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th class="text-center">Sisa Cuti</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($saldo as $item)
                                <tr>
                                    <td>{{ $item['periode'] }}</td>
                                    <td class="text-center fw-semibold">
                                        {{ $item['sisa'] }} hari
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Sisa cuti ditampilkan otomatis berdasarkan saldo cuti pegawai.
                </small>

            </section>

            <div class="border-top my-4"></div>

            {{-- VI. Alamat Selama Cuti --}}
            <section class="mb-4">

                <h2 class="h5 mb-3 section-title">
                    <i class="bi bi-geo-alt"></i>
                    <span>VI. Alamat Selama Menjalankan Cuti</span>
                </h2>

                <div class="mb-3">
                    <label for="alamat" class="form-label fw-semibold">
                        Alamat Selama Cuti <span class="text-danger">*</span>
                    </label>
                    <textarea name="alamat" id="alamat" class="form-control"
                              rows="3" required
                              placeholder="Masukkan alamat lengkap selama menjalankan cuti"></textarea>
                </div>

                <div class="mb-3">
                    <label for="telepon" class="form-label fw-semibold">
                        Nomor Telepon <span class="text-danger">*</span>
                    </label>
                    <input type="tel" name="telepon" id="telepon"
                           class="form-control" required
                           placeholder="Contoh: 08xxxxxxxxxx">
                </div>

            </section>

            <div class="border-top my-4"></div>

            {{-- Pernyataan --}}
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox"
                       id="pernyataan" required>
                <label class="form-check-label" for="pernyataan">
                    Saya menyatakan bahwa data pengajuan cuti yang saya isi
                    adalah benar dan dapat dipertanggungjawabkan.
                </label>
            </div>

            {{-- Tombol --}}
            <div class="d-flex flex-wrap justify-content-between gap-2">

                <a href="{{ url('/cuti') }}" class="btn btn-light border btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>

                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-send me-1"></i>
                    Kirim Pengajuan
                </button>

            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formCuti');
    const mulai = document.getElementById('tanggal_mulai');
    const selesai = document.getElementById('tanggal_selesai');

    mulai.addEventListener('change', function () {
        selesai.min = this.value;

        if (selesai.value && selesai.value < this.value) {
            selesai.value = '';
        }
    });

    selesai.addEventListener('change', function () {
        if (mulai.value && this.value < mulai.value) {
            alert('Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');
            this.value = '';
        }
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        alert('Formulir berhasil diuji. Pengajuan belum disimpan karena database belum dihubungkan.');
    });
});
</script>
