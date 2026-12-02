
@extends('layouts.app')

@section('title', 'Ubah Pengajuan Cuti')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="mb-1">Ubah Pengajuan Cuti Tahunan</h4>
        <p class="text-muted mb-0">
            Perbarui informasi pengajuan cuti tahunan Anda.
        </p>
    </div>

    @include('cuti.form')

</div>
@endsection
