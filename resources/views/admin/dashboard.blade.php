@extends('admin.layouts.app')
@section('title', 'Dashboard Admin - SIDB')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">Dashboard</h1>
            <p class="text-muted mb-0">Ringkasan pengelolaan website sekolah.</p>
        </div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <p class="text-muted mb-1">Total Program</p>
                <p class="display-6 fw-bold mb-0">{{ $programCount }}</p>
            </div></div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <p class="text-muted mb-1">Total Berita</p>
                <p class="display-6 fw-bold mb-0">{{ $articleCount }}</p>
            </div></div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <p class="text-muted mb-1">Berita Terbit</p>
                <p class="display-6 fw-bold mb-0">{{ $publishedArticleCount }}</p>
            </div></div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <p class="text-muted mb-1">Total Pesan Masuk</p>
                <p class="display-6 fw-bold mb-0">{{ $contactMessageCount }}</p>
            </div></div>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h2 class="h5 fw-bold">Menu Pengelolaan</h2>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-primary" href="{{ route('admin.articles.index') }}">Kelola Berita</a>
                <a class="btn btn-outline-primary" href="{{ route('admin.contact-messages.index') }}">Lihat Pesan Masuk</a>
                <a class="btn btn-outline-primary" href="{{ route('admin.programs.index') }}">Kelola Program</a>
                <a class="btn btn-outline-primary" href="{{ route('admin.profile.edit') }}">Kelola Profil Sekolah</a>
                <a class="btn btn-outline-secondary" href="{{ route('admin.reports.programs') }}" target="_blank" rel="noopener">Lihat Laporan PDF</a>
            </div>
        </div>
    </div>
@endsection
