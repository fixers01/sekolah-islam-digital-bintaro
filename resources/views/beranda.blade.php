@extends('layouts.app')
@section('title', 'Beranda - SIDB')

@section('content')
<div class="bg-primary text-white py-5">
    <div class="container py-5 text-center">
        <h1 class="display-4 fw-bold mb-3">{{ $profile?->nama_sekolah ?? 'Sekolah Islam Digital Bintaro' }}</h1>
        <p class="lead mb-4">{{ $profile?->tagline ?? 'Membangun generasi Qurani yang melek teknologi' }}</p>
        <a href="{{ route('program') }}" class="btn btn-light btn-lg px-4">Lihat Program</a>
    </div>
</div>

<div class="container py-5">
    <div class="row text-center g-4">
        <div class="col-md-4">
            <div class="p-4">
                <div class="display-4 mb-3"></div>
                <h4>Tahfidz Al-Quran</h4>
                <p class="text-muted">Program hafalan dengan metode talaqqi</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4">
                <div class="display-4 mb-3"></div>
                <h4>Digital Skills</h4>
                <p class="text-muted">Coding, robotik, desain grafis</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4">
                <div class="display-4 mb-3"></div>
                <h4>Bahasa Asing</h4>
                <p class="text-muted">Arab & Inggris aktif</p>
            </div>
        </div>
    </div>
</div>

@if ($articles->isNotEmpty())
    <section class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="fw-bold mb-0">Berita Terbaru</h2>
            <a href="{{ route('berita.index') }}">Semua berita</a>
        </div>
        <div class="row g-4">
            @foreach ($articles as $article)
                <div class="col-md-4">
                    <article class="card h-100 shadow-sm border-0">
                        @if ($article->imageUrl())
                            <img class="card-img-top" src="{{ $article->imageUrl() }}" alt="{{ $article->judul }}" style="height: 180px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <small class="text-muted">{{ $article->published_at?->format('d M Y') }}</small>
                            <h3 class="h5 fw-bold mt-2"><a class="text-decoration-none" href="{{ route('berita.show', $article->slug) }}">{{ $article->judul }}</a></h3>
                            <p class="text-muted mb-0">{{ $article->ringkasan }}</p>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </section>
@endif
@endsection