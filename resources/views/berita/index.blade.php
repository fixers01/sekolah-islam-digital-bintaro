@extends('layouts.app')
@section('title', 'Berita - SIDB')

@section('content')
    <header class="bg-primary text-white py-5">
        <div class="container">
            <h1 class="fw-bold">Berita Sekolah</h1>
            <p class="lead mb-0">Informasi dan kabar terbaru dari sekolah.</p>
        </div>
    </header>
    <section class="container py-5">
        <div class="row g-4">
            @forelse ($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <article class="card h-100 shadow-sm border-0">
                        @if ($article->imageUrl())
                            <img class="card-img-top" src="{{ $article->imageUrl() }}" alt="{{ $article->judul }}" style="height: 200px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <small class="text-muted">{{ $article->published_at?->format('d M Y') }}</small>
                            <h2 class="h5 fw-bold mt-2"><a class="text-decoration-none" href="{{ route('berita.show', $article->slug) }}">{{ $article->judul }}</a></h2>
                            <p class="text-muted mb-0">{{ $article->ringkasan }}</p>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12"><p class="text-muted">Belum ada berita yang diterbitkan.</p></div>
            @endforelse
        </div>
        <div class="mt-4">{{ $articles->links() }}</div>
    </section>
@endsection
