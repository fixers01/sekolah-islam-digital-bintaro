@php($isEditing = isset($program))
<form class="card border-0 shadow-sm" method="POST" action="{{ $isEditing ? route('admin.programs.update', $program) : route('admin.programs.store') }}" enctype="multipart/form-data">
    @csrf
    @if ($isEditing) @method('PUT') @endif
    <div class="card-body p-4">
        <div class="mb-3">
            <label class="form-label" for="nama_program">Nama program</label>
            <input class="form-control @error('nama_program') is-invalid @enderror" id="nama_program" name="nama_program" value="{{ old('nama_program', $program->nama_program ?? '') }}" required>
            @error('nama_program')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="deskripsi">Deskripsi</label>
            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="5" required>{{ old('deskripsi', $program->deskripsi ?? '') }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label" for="kategori">Kategori</label>
                <input class="form-control @error('kategori') is-invalid @enderror" id="kategori" name="kategori" value="{{ old('kategori', $program->kategori ?? '') }}" required>
                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="jenjang">Jenjang</label>
                <input class="form-control @error('jenjang') is-invalid @enderror" id="jenjang" name="jenjang" value="{{ old('jenjang', $program->jenjang ?? '') }}" required>
                @error('jenjang')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label" for="durasi">Durasi</label>
                <input class="form-control @error('durasi') is-invalid @enderror" id="durasi" name="durasi" value="{{ old('durasi', $program->durasi ?? '') }}" required>
                @error('durasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        @if ($isEditing)
            <div class="mb-3"><img class="rounded" src="{{ $program->imageUrl() }}" alt="{{ $program->nama_program }}" style="max-height: 120px"></div>
        @endif
        <div class="mb-3">
            <label class="form-label" for="gambar">Gambar {{ $isEditing ? '(opsional)' : '' }}</label>
            <input class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,.webp" {{ $isEditing ? '' : 'required' }}>
            <div class="form-text">JPG, PNG, atau WebP, maksimal 2 MB.</div>
            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.programs.index') }}">Batal</a>
    </div>
</form>
