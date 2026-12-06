@extends('admin.layouts.app')
@section('title', 'Profil Sekolah - Admin SIDB')

@section('content')
    <h1 class="h2 fw-bold mb-4">Profil Sekolah</h1>
    <form class="card border-0 shadow-sm" method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body p-4">
            @foreach (['nama_sekolah' => 'Nama sekolah', 'tagline' => 'Tagline'] as $field => $label)
                <div class="mb-3">
                    <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                    <input class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $profile->{$field}) }}" required>
                    @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @endforeach
            @foreach (['deskripsi' => 'Deskripsi', 'visi' => 'Visi', 'misi' => 'Misi'] as $field => $label)
                <div class="mb-3">
                    <label class="form-label" for="{{ $field }}">{{ $label }}</label>
                    <textarea class="form-control @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}" rows="4" required>{{ old($field, $profile->{$field}) }}</textarea>
                    @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @endforeach
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="alamat">Alamat</label>
                    <input class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" value="{{ old('alamat', $profile->alamat) }}">
                    @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="telepon">Telepon</label>
                    <input class="form-control @error('telepon') is-invalid @enderror" id="telepon" name="telepon" value="{{ old('telepon', $profile->telepon) }}">
                    @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $profile->email) }}">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            @if ($profile->logo)
                <div class="mb-3"><img class="rounded" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->logo) }}" alt="Logo sekolah saat ini" style="max-height: 100px"></div>
            @endif
            <div class="mb-3">
                <label class="form-label" for="logo">Logo (opsional)</label>
                <input class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" type="file" accept=".jpg,.jpeg,.png,.webp">
                <div class="form-text">JPG, PNG, atau WebP, maksimal 2 MB.</div>
                @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="card-footer bg-white">
            <button class="btn btn-primary" type="submit">Simpan Profil</button>
        </div>
    </form>
@endsection
