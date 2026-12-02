
@extends('layouts.app')

@section('title', 'Buat Pengajuan Cuti')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="mb-1">Formulir Pengajuan Cuti Tahunan</h4>
        <p class="text-muted mb-0">
            Silakan lengkapi informasi pengajuan cuti Anda.
        </p>
    </div>

    @include('cuti.form')

</div>
@endsection
