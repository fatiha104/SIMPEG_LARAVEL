
@extends('layouts.app')

@section('title', 'Unggah Dokumen')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="mb-1">Unggah Dokumen</h4>
        <p class="text-muted mb-0">Silakan pilih jenis dokumen dan unggah file Anda.</p>
    </div>

    @include('dokumen.form')
</div>
@endsection
