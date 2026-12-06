@extends('admin.layouts.app')
@section('title', 'Pesan Masuk - Admin SIDB')

@section('content')
    <div class="mb-4">
        <h1 class="h2 fw-bold mb-1">Pesan Masuk</h1>
        <p class="text-muted mb-0">Pesan dari formulir Hubungi Kami.</p>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse ($messages as $message)
            <article class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                        <div>
                            <h2 class="h5 fw-bold mb-1">{{ $message->name }}</h2>
                            <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                        </div>
                        <time class="small text-muted" datetime="{{ $message->created_at->toIso8601String() }}">
                            {{ $message->created_at->format('d/m/Y H:i') }}
                        </time>
                    </div>
                    <p class="mb-0 text-break" style="white-space: pre-line">{{ $message->message }}</p>
                </div>
            </article>
        @empty
            <div class="card border-0 shadow-sm">
                <p class="card-body text-center text-muted mb-0">Belum ada pesan masuk.</p>
            </div>
        @endforelse
    </div>

    @if ($messages->hasPages())
        <div class="mt-4">{{ $messages->links() }}</div>
    @endif
@endsection
