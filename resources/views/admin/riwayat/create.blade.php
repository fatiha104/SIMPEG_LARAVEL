
@extends('admin.layouts.app')

@section('title', 'Tambah Riwayat Penempatan')

@section('content')


<div class="container-fluid py-4">

    <div class="mb-4">
        <h4 class="mb-1">Tambah Riwayat Penempatan</h4>
        <p class="text-muted mb-0">
            Masukkan informasi ruangan, seksi/kasubag, dan bidang/bagian.
        </p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="d-flex align-items-center">
                <i class="bi bi-person-circle fs-2 text-primary me-3"></i>
                <div>
                    <h6 class="mb-1">Nama Pegawai</h6>
                    <small class="text-muted">NIP. 199XXXXXXXXXXXXX</small>
                </div>
            </div>
        </div>
    </div>

    <form action="#" method="POST" id="formPenempatan">
        @csrf

        @include('admin.riwayat.form')

    </form>

</div>

<script>
document.getElementById('formPenempatan').addEventListener('submit', function(event) {
    event.preventDefault();

    alert('Tampilan masih dalam tahap pengembangan. Data belum disimpan ke database.');
});
</script>

@endsection
