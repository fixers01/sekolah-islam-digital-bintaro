@extends('layouts.app')
@section('title', $program->nama_program . ' - Program SIDB')

@section('content')
<div class="container py-5">
    <a href="{{ route('program') }}" class="btn btn-outline-secondary mb-4">Kembali ke Program</a>

    <div class="row g-4 align-items-start">
        <div class="col-lg-5">
            <img src="{{ $program->imageUrl() }}" class="img-fluid rounded shadow-sm" alt="{{ $program->nama_program }}">
        </div>
        <div class="col-lg-7">
            <div class="d-flex gap-2 mb-3">
                <span class="badge bg-primary">{{ $program->kategori }}</span>
                <span class="badge bg-secondary">{{ $program->jenjang }}</span>
            </div>
            <h1 class="fw-bold mb-3">{{ $program->nama_program }}</h1>
            <p class="lead">{{ $program->deskripsi }}</p>
            <p class="mb-0"><strong>Durasi:</strong> {{ $program->durasi }}</p>
        </div>
    </div>
</div>
@endsection