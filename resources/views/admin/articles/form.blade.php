@php($isEditing = isset($article))
<form class="card border-0 shadow-sm" method="POST" action="{{ $isEditing ? route('admin.articles.update', $article) : route('admin.articles.store') }}" enctype="multipart/form-data">
    @csrf
    @if ($isEditing) @method('PUT') @endif
    <div class="card-body p-4">
        <div class="mb-3">
            <label class="form-label" for="judul">Judul</label>
            <input class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $article->judul ?? '') }}" required>
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="slug">Slug URL</label>
            <input class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $article->slug ?? '') }}" required>
            @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="ringkasan">Ringkasan</label>
            <textarea class="form-control @error('ringkasan') is-invalid @enderror" id="ringkasan" name="ringkasan" rows="3" required>{{ old('ringkasan', $article->ringkasan ?? '') }}</textarea>
            @error('ringkasan')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="konten">Konten</label>
            <textarea class="form-control @error('konten') is-invalid @enderror" id="konten" name="konten" rows="10" required>{{ old('konten', $article->konten ?? '') }}</textarea>
            @error('konten')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        @if ($isEditing && $article->gambar)
            <div class="mb-3"><img class="rounded" src="{{ $article->imageUrl() }}" alt="{{ $article->judul }}" style="max-height: 120px"></div>
        @endif
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label" for="gambar">Gambar (opsional)</label>
                <input class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,.webp">
                <div class="form-text">JPG, PNG, atau WebP, maksimal 2 MB.</div>
                @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="draft" @selected(old('status', $article->status ?? 'draft') === 'draft')>Draft</option>
                    <option value="published" @selected(old('status', $article->status ?? 'draft') === 'published')>Terbit</option>
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="published_at">Waktu terbit (opsional)</label>
            <input class="form-control @error('published_at') is-invalid @enderror" id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', isset($article) ? $article->published_at?->format('Y-m-d\TH:i') : '') }}">
            @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.articles.index') }}">Batal</a>
    </div>
</form>
