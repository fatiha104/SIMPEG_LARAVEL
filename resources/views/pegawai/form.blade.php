
{{-- IDENTITAS PRIBADI --}}
<div class="panel mb-4">

    <div class="panel-header">
        <div>
            <h2 class="h5 mb-1 section-title">
                <i class="bi bi-person"></i>
                <span>Identitas Pribadi</span>
            </h2>
            <p class="text-muted mb-0">
                Lengkapi informasi identitas pribadi Anda.
            </p>
        </div>
    </div>

    <div class="p-3 p-lg-4">
        <div class="row g-3">

            <div class="col-12 mb-2">
                <label class="form-label fw-semibold">Pas Foto</label>

                <input
                    type="file"
                    name="foto"
                    id="foto"
                    class="form-control"
                    accept="image/jpeg,image/png"
                >

                <small class="text-muted d-block mt-1">
                    Format JPG atau PNG.
                </small>

                <div class="mt-3">
                    <img
                        id="previewFoto"
                        src="{{ asset('assets/images/avatar/avatar.jpg') }}"
                        alt="Preview Foto"
                        class="rounded border"
                        style="width: 110px; height: 140px; object-fit: cover;"
                    >
                </div>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama lengkap"
                >
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">Tempat Lahir</label>
                <input
                    type="text"
                    name="tempat_lahir"
                    class="form-control"
                    value="{{ old('tempat_lahir') }}"
                    placeholder="Masukkan tempat lahir"
                >
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">Tanggal Lahir</label>
                <input
                    type="date"
                    name="tanggal_lahir"
                    class="form-control"
                    value="{{ old('tanggal_lahir') }}"
                >
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">Jenis Kelamin</label>

                <select name="jenis_kelamin" class="form-select">
                    <option value="">-- Pilih Jenis Kelamin --</option>

                    <option value="Laki-laki"
                        @selected(old('jenis_kelamin') == 'Laki-laki')>
                        Laki-laki
                    </option>

                    <option value="Perempuan"
                        @selected(old('jenis_kelamin') == 'Perempuan')>
                        Perempuan
                    </option>
                </select>
            </div>

        </div>
    </div>
</div>


{{-- DATA KEPEGAWAIAN --}}
<div class="panel mb-4">

    <div class="panel-header">
        <div>
            <h2 class="h5 mb-1 section-title">
                <i class="bi bi-briefcase"></i>
                <span>Data Kepegawaian</span>
            </h2>
            <p class="text-muted mb-0">
                Lengkapi informasi status dan jabatan kepegawaian Anda.
            </p>
        </div>
    </div>

    <div class="p-3 p-lg-4">
        <div class="row g-3">

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">NIP</label>
                <input
                    type="text"
                    name="nip"
                    class="form-control"
                    value="{{ old('nip') }}"
                    placeholder="Masukkan NIP"
                >
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">Jenis Pegawai</label>

                <select name="jenis_pegawai" class="form-select">
                    <option value="">-- Pilih Jenis Pegawai --</option>

                    @foreach (['PNS', 'P3K', 'P3K PW', 'TPL'] as $jenis)
                        <option
                            value="{{ $jenis }}"
                            @selected(old('jenis_pegawai') == $jenis)
                        >
                            {{ $jenis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">Pangkat</label>
                <input
                    type="text"
                    name="pangkat"
                    class="form-control"
                    value="{{ old('pangkat') }}"
                    placeholder="Masukkan pangkat"
                >
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">Golongan</label>
                <input
                    type="text"
                    name="golongan"
                    class="form-control"
                    value="{{ old('golongan') }}"
                    placeholder="Masukkan golongan"
                >
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">Jenis Jabatan</label>

                <select name="jenis_jabatan" class="form-select">
                    <option value="">-- Pilih Jenis Jabatan --</option>

                    @foreach (['JFK', 'JS', 'JP', 'JFT'] as $jenis)
                        <option
                            value="{{ $jenis }}"
                            @selected(old('jenis_jabatan') == $jenis)
                        >
                            {{ $jenis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">Jabatan</label>
                <input
                    type="text"
                    name="jabatan"
                    class="form-control"
                    value="{{ old('jabatan') }}"
                    placeholder="Masukkan nama jabatan"
                >
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">TMT CPNS</label>
                <input
                    type="date"
                    name="tmt_cpns"
                    class="form-control"
                    value="{{ old('tmt_cpns') }}"
                >
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">Pendidikan Terakhir</label>
                <input
                    type="text"
                    name="pendidikan_terakhir"
                    class="form-control"
                    value="{{ old('pendidikan_terakhir') }}"
                    placeholder="Contoh: S1 - Sistem Informasi"
                >
            </div>

        </div>
    </div>
</div>


{{-- NOMOR DOKUMEN --}}
<div class="panel mb-4">

    <div class="panel-header">
        <div>
            <h2 class="h5 mb-1 section-title">
                <i class="bi bi-card-text"></i>
                <span>Nomor Dokumen Kepegawaian</span>
            </h2>
            <p class="text-muted mb-0">
                Masukkan nomor dokumen kepegawaian yang dimiliki.
            </p>
        </div>
    </div>

    <div class="p-3 p-lg-4">
        <div class="row g-3">

            <div class="col-12 col-md-4">
                <label class="form-label fw-semibold">Nomor STR</label>
                <input
                    type="text"
                    name="nomor_str"
                    class="form-control"
                    value="{{ old('nomor_str') }}"
                    placeholder="Masukkan nomor STR"
                >
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label fw-semibold">Nomor SIP</label>
                <input
                    type="text"
                    name="nomor_sip"
                    class="form-control"
                    value="{{ old('nomor_sip') }}"
                    placeholder="Masukkan nomor SIP"
                >
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label fw-semibold">Nomor KGB</label>
                <input
                    type="text"
                    name="nomor_kgb"
                    class="form-control"
                    value="{{ old('nomor_kgb') }}"
                    placeholder="Masukkan nomor KGB"
                >
            </div>

        </div>
    </div>
</div>


{{-- TOMBOL --}}
<div class="d-flex flex-wrap justify-content-between gap-2 mb-4">

    <a href="{{ url('/pegawai/data-pegawai') }}"
       class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-1"></i>
        Batal
    </a>

    <button type="submit" class="btn btn-primary btn-sm">
        <i class="bi bi-save me-1"></i>
        Simpan Data
    </button>

</div>


{{-- PREVIEW FOTO --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const inputFoto = document.getElementById('foto');
    const previewFoto = document.getElementById('previewFoto');

    if (inputFoto && previewFoto) {

        inputFoto.addEventListener('change', function (event) {

            const file = event.target.files[0];

            if (file) {
                previewFoto.src = URL.createObjectURL(file);
            }

        });

    }

});
</script>
