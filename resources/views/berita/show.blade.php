@extends('layouts.app')
@section('title', $article->judul . ' - Berita SIDB')

@section('content')
    <article class="container py-5" style="max-width: 900px;">
        <a class="btn btn-outline-secondary mb-4" href="{{ route('berita.index') }}">Kembali ke Berita</a>
        <p class="text-muted mb-2">{{ $article->published_at?->format('d M Y') }}</p>
        <h1 class="fw-bold mb-4">{{ $article->judul }}</h1>
        @if ($article->imageUrl())
            <img class="img-fluid rounded shadow-sm mb-4" src="{{ $article->imageUrl() }}" alt="{{ $article->judul }}">
        @endif
        <p class="lead">{{ $article->ringkasan }}</p>
        <div style="white-space: pre-line">{{ $article->konten }}</div>
    </article>
@endsection
