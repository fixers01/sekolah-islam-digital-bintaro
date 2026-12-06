@extends('layouts.app')
@section('title', 'Program - SIDB')

@section('content')
<div class="bg-primary text-white py-5">
    <div class="container text-center">
        <h1 class="fw-bold">Program Unggulan</h1>
        <p class="lead mb-0">Berbagai program untuk membentuk generasi Qurani & digital</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        @foreach($programs as $program)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="{{ $program->imageUrl() }}" 
                    class="card-img-top" 
                    style="height: 200px; object-fit: cover;"
                    alt="{{ $program->nama_program }}">
                <div class="card-body">
                    <div class="d-flex gap-2 mb-2">
                        <span class="badge bg-primary">{{ $program->kategori }}</span>
                        <span class="badge bg-secondary">{{ $program->jenjang }}</span>
                    </div>
                    <h5 class="card-title fw-bold">{{ $program->nama_program }}</h5>
                    <p class="card-text text-muted small">
                        {{ Str::limit($program->deskripsi, 110) }}
                    </p>
                </div>
                <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center gap-2 flex-wrap">
                    <small class="text-muted">Durasi: {{ $program->durasi }}</small>
                    <a href="{{ route('program.show', $program) }}" class="btn btn-outline-primary btn-sm">Detail Program</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection