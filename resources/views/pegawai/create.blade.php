
@extends('layouts.app')

@section('title', 'Tambah Data Pegawai')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <h4 class="mb-1">Lengkapi Data Pegawai</h4>
        <p class="text-muted mb-0">
            Silakan lengkapi identitas pribadi, data kepegawaian,
            dan nomor dokumen Anda.
        </p>
    </div>

    <form
        action="#"
        method="POST"
        enctype="multipart/form-data"
        id="formPegawai"
    >
        @csrf

        @include('pegawai.form')

    </form>

</div>

<script>
document.getElementById('formPegawai').addEventListener('submit', function (event) {

    event.preventDefault();

    alert('Tampilan masih dalam tahap pengembangan. Data belum disimpan ke database.');

});
</script>

@endsection
