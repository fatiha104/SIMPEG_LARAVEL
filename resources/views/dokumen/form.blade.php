
@php
    $daftarDokumen = [
        'Akta Kelahiran',
        'SK CPNS Terakhir',
        'SK KGB',
        'Nota Dinas/SK Penempatan',
        'Ijazah',
        'Transkrip Nilai',
        'STR',
        'SIP',
        'SK Tugas Belajar/Izin Belajar',
        'Akta Nikah/Cerai',
        'KTP',
        'BPJS',
        'Karis/Karsu',
        'Karpej',
        'Pas Foto',
        'Kartu Keluarga (KK)',
    ];
@endphp

<div class="dashboard-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        <div class="panel">
            <div class="panel-header">
                <div>
                    <div class="section-title mb-1">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <span>Upload Dokumen</span>
                    </div>
                    <p class="text-muted mb-0">
                        Lengkapi dokumen kepegawaian dengan mengunggah file sesuai jenis dokumen.
                    </p>
                </div>
            </div>

            <div class="p-3 p-lg-4">
                <form id="formDokumen">
                    @csrf

                    <div class="row g-3">

                        <div class="col-12">
                            <label for="jenis_dokumen" class="form-label fw-semibold">
                                Jenis Dokumen <span class="text-danger">*</span>
                            </label>

                            <select name="jenis_dokumen" id="jenis_dokumen"
                                    class="form-select" required>
                                <option value="">-- Pilih Jenis Dokumen --</option>
                                @foreach ($daftarDokumen as $item)
                                    <option value="{{ $item }}"
                                        {{ old('jenis_dokumen', request('jenis')) == $item ? 'selected' : '' }}>
                                        {{ $item }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="file_dokumen" class="form-label fw-semibold">
                                Pilih File <span class="text-danger">*</span>
                            </label>

                            <input type="file" name="file_dokumen" id="file_dokumen"
                                   class="form-control"
                                   accept=".pdf,.jpg,.jpeg,.png" required>

                            <small class="text-muted">
                                Format file yang diperbolehkan: PDF, JPG, JPEG, atau PNG.
                            </small>
                        </div>

                        <div class="col-12">
                            <div id="previewFile" class="alert alert-light border d-none mb-0">
                                <i class="bi bi-file-earmark me-2"></i>
                                <span id="namaFile"></span>
                            </div>
                        </div>

                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                        <a href="{{ url('/dokumen') }}" class="btn btn-light border">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Simpan Dokumen
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputFile = document.getElementById('file_dokumen');
    const preview = document.getElementById('previewFile');
    const namaFile = document.getElementById('namaFile');

    inputFile.addEventListener('change', function () {
        if (this.files.length > 0) {
            namaFile.textContent = this.files[0].name;
            preview.classList.remove('d-none');
        } else {
            preview.classList.add('d-none');
        }
    });

    document.getElementById('formDokumen').addEventListener('submit', function (e) {
        e.preventDefault();

        if (!inputFile.files.length) {
            alert('Silakan pilih file dokumen terlebih dahulu.');
            return;
        }

        alert('Tampilan berhasil diuji. Penyimpanan dokumen belum terhubung dengan database.');
    });
});
</script>
