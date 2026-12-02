
<div class="panel mb-4">

    {{-- HEADER --}}
    <div class="panel-header">
        <div>
            <h2 class="h5 mb-1 section-title">
                <i class="bi bi-building"></i>
                <span>Informasi Penempatan</span>
            </h2>
            <p class="text-muted mb-0">
                Lengkapi informasi riwayat penempatan Anda.
            </p>
        </div>
    </div>

    {{-- FORM --}}
    <div class="p-3 p-lg-4">

        <div class="row g-3">

            {{-- RUANGAN --}}
            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">
                    Ruangan <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    name="ruangan"
                    class="form-control"
                    value="{{ old('ruangan') }}"
                    placeholder="Masukkan nama ruangan"
                    required
                >
            </div>

            {{-- SEKSI / KASUBAG --}}
            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">
                    Seksi/Kasubag <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    name="seksi_kasubag"
                    class="form-control"
                    value="{{ old('seksi_kasubag') }}"
                    placeholder="Masukkan seksi atau kasubag"
                    required
                >
            </div>

            {{-- BIDANG / BAGIAN --}}
            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">
                    Bidang/Bagian <span class="text-danger">*</span>
                </label>
                <input
                    type="text"
                    name="bidang_bagian"
                    class="form-control"
                    value="{{ old('bidang_bagian') }}"
                    placeholder="Masukkan bidang atau bagian"
                    required
                >
            </div>

            {{-- TERHITUNG MULAI --}}
            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">
                    Terhitung Mulai Tanggal <span class="text-danger">*</span>
                </label>
                <input
                    type="date"
                    name="tanggal_mulai"
                    class="form-control"
                    value="{{ old('tanggal_mulai') }}"
                    required
                >
            </div>

            {{-- BERAKHIR --}}
            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">
                    Berakhir Tanggal
                </label>
                <input
                    type="date"
                    name="tanggal_berakhir"
                    class="form-control"
                    value="{{ old('tanggal_berakhir') }}"
                >
                <small class="text-muted d-block mt-1">
                    <i class="bi bi-info-circle me-1"></i>
                    Kosongkan jika masih aktif di penempatan tersebut.
                </small>
            </div>

        </div>

    </div>
</div>

{{-- TOMBOL --}}
<div class="d-flex flex-wrap justify-content-between gap-2 mb-4">

    <a href="{{ url('/admin/riwayat') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-1"></i>
        Batal
    </a>

    <button type="submit" class="btn btn-primary btn-sm">
        <i class="bi bi-save me-1"></i>
        Simpan Penempatan
    </button>

</div>
