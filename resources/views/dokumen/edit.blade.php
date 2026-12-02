
@extends('layouts.app')

@section('title', 'Ubah Dokumen')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="mb-1">Ubah Dokumen</h4>
        <p class="text-muted mb-0">Silakan perbarui file dokumen kepegawaian Anda.</p>
    </div>

    @include('dokumen.form')
</div>
@endsection
