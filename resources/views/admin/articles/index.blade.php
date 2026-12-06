@extends('admin.layouts.app')
@section('title', 'Kelola Berita - Admin SIDB')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h2 fw-bold mb-0">Berita</h1>
        <a class="btn btn-primary" href="{{ route('admin.articles.create') }}">Tambah Berita</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Judul</th><th>Slug</th><th>Status</th><th>Tanggal terbit</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($articles as $article)
                        <tr>
                            <td>{{ $article->judul }}</td>
                            <td>{{ $article->slug }}</td>
                            <td><span class="badge {{ $article->status === 'published' ? 'bg-success' : 'bg-secondary' }}">{{ $article->status === 'published' ? 'Terbit' : 'Draft' }}</span></td>
                            <td>{{ $article->published_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.articles.edit', $article) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Hapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-muted py-4" colspan="5">Belum ada berita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($articles->hasPages())
            <div class="card-body">{{ $articles->links() }}</div>
        @endif
    </div>
@endsection
