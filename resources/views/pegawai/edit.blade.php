
@extends('layouts.app')

@section('title', 'Edit Data Pegawai')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <h4 class="mb-1">Edit Data Pegawai</h4>
        <p class="text-muted mb-0">
            Perbarui identitas pribadi, data kepegawaian,
            dan nomor dokumen Anda.
        </p>
    </div>

    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>
        Perubahan data akan diajukan untuk diperiksa dan diverifikasi
        oleh bagian kepegawaian.
    </div>

    <form
        action="#"
        method="POST"
        enctype="multipart/form-data"
        id="formEditPegawai"
    >
        @csrf
        @method('PUT')

        @include('pegawai.form')

    </form>

</div>

<script>
document.getElementById('formEditPegawai').addEventListener('submit', function (event) {

    event.preventDefault();

    alert('Tampilan masih dalam tahap pengembangan. Perubahan belum disimpan ke database.');

});
</script>

@endsection
