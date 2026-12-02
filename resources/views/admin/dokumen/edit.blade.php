
@extends('admin.layouts.app')

@section('title', 'Pemeriksaan Dokumen')

@section('content')

<main class="dashboard-content">
    <div class="container-fluid px-3 px-lg-4 py-4">

        {{-- HEADER HALAMAN --}}
        <div class="page-heading">
            <div class="page-heading-copy">
                <span class="page-icon">
                    <i class="bi bi-folder-check" aria-hidden="true"></i>
                </span>

                <div>
                    <p class="eyebrow mb-1">ADMIN WORKSPACE</p>
                    <h1 class="h3 mb-1">Pemeriksaan Dokumen</h1>
                    <p class="text-muted mb-0">
                        Periksa dan verifikasi dokumen kepegawaian pegawai.
                    </p>
                </div>
            </div>

            <div class="heading-actions">
                <a href="{{ url('/admin/dokumen') }}" class="btn btn-light btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>
            </div>
        </div>

        {{-- INFORMASI --}}
        <div class="alert alert-info d-flex align-items-center mt-3 mb-3">
            <i class="bi bi-info-circle fs-4 me-3"></i>
            <div>
                <strong>Informasi Pemeriksaan</strong>
                <div class="small">
                    Periksa kesesuaian dokumen dengan persyaratan kepegawaian.
                    Berikan catatan apabila dokumen tidak sesuai atau perlu diperbaiki.
                </div>
            </div>
        </div>

        {{-- IDENTITAS PEGAWAI --}}
        <section class="panel mb-3">
            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-person-vcard"></i>
                        <span>Identitas Pegawai</span>
                    </h2>
                    <p class="text-muted mb-0">
                        Informasi pegawai yang mengunggah dokumen.
                    </p>
                </div>
            </div>

            <div class="p-3 p-lg-4">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Nama Lengkap</small>
                        <div class="fw-semibold">Andi Saputra</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">NIP</small>
                        <div class="fw-semibold">199001012015011001</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Jenis Pegawai</small>
                        <div class="fw-semibold">PNS</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Jabatan</small>
                        <div class="fw-semibold">Perawat</div>
                    </div>

                </div>
            </div>
        </section>

        {{-- INFORMASI DOKUMEN --}}
        <section class="panel mb-3">
            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Informasi Dokumen</span>
                    </h2>
                    <p class="text-muted mb-0">
                        Detail dokumen yang diajukan untuk diverifikasi.
                    </p>
                </div>
            </div>

            <div class="p-3 p-lg-4">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Nama Dokumen</small>
                        <div class="fw-semibold">SK CPNS Terakhir</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Ketentuan</small>
                        <div>
                            <span class="badge bg-primary-subtle text-primary">
                                Wajib
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Tanggal Unggah</small>
                        <div class="fw-semibold">25 November 2026</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <small class="text-muted">Status Verifikasi</small>
                        <div>
                            <span class="badge bg-warning text-dark">
                                Menunggu Verifikasi
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- FILE DOKUMEN --}}
        <section class="panel mb-3">
            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-file-pdf"></i>
                        <span>File Dokumen</span>
                    </h2>
                    <p class="text-muted mb-0">
                        Periksa file dokumen yang telah diunggah pegawai.
                    </p>
                </div>
            </div>

            <div class="p-3 p-lg-4">

                <div class="alert alert-secondary mb-0">
                    <i class="bi bi-file-earmark-pdf me-2"></i>
                    <strong>File dokumen belum terhubung.</strong>
                    <div class="small mt-1">
                        Pratinjau dan tombol unduh akan tersedia setelah
                        sistem penyimpanan dokumen terhubung.
                    </div>
                </div>

            </div>
        </section>

        {{-- CATATAN PEMERIKSAAN --}}
        <section class="panel mb-3">
            <div class="panel-header">
                <div>
                    <h2 class="h5 mb-1 section-title">
                        <i class="bi bi-chat-left-text"></i>
                        <span>Catatan Pemeriksaan</span>
                    </h2>
                    <p class="text-muted mb-0">
                        Isi catatan apabila dokumen perlu diperbaiki.
                    </p>
                </div>
            </div>

            <div class="p-3 p-lg-4">
                <label for="catatan_admin" class="form-label">
                    Catatan Admin
                </label>

                <textarea
                    id="catatan_admin"
                    name="catatan_admin"
                    class="form-control"
                    rows="3"
                    placeholder="Tuliskan alasan atau bagian dokumen yang perlu diperbaiki..."
                ></textarea>

                <small class="text-muted">
                    Catatan diperlukan apabila dokumen dikembalikan untuk perbaikan.
                </small>
            </div>
        </section>

        {{-- TOMBOL TINDAKAN --}}
        <div class="d-flex justify-content-end flex-wrap gap-2">

            <a href="{{ url('/admin/dokumen') }}" class="btn btn-light">
                Batal
            </a>

            <button type="button" class="btn btn-danger" id="btnPerbaikan">
                <i class="bi bi-x-circle me-1"></i>
                Perlu Perbaikan
            </button>

            <button type="button" class="btn btn-success" id="btnSetujui">
                <i class="bi bi-check-circle me-1"></i>
                Setujui Dokumen
            </button>

        </div>

    </div>
</main>

<script>
document.getElementById('btnSetujui').addEventListener('click', function () {
    alert('Fitur persetujuan dokumen masih dalam tahap pengembangan. Status belum disimpan.');
});

document.getElementById('btnPerbaikan').addEventListener('click', function () {
    const catatan = document.getElementById('catatan_admin').value.trim();

    if (!catatan) {
        alert('Silakan isi catatan pemeriksaan terlebih dahulu.');
        document.getElementById('catatan_admin').focus();
        return;
    }

    alert('Fitur pengembalian dokumen untuk perbaikan masih dalam tahap pengembangan.');
});
</script>

@endsection
