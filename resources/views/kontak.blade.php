@extends('layouts.app')
@section('title', 'Kontak - SIDB')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4">Hubungi Kami</h1>

    <div class="row">
        <div class="col-md-6">
            <h4>Informasi Kontak</h4>
            <ul class="list-unstyled mt-3">
                <li class="mb-3"> <strong>Alamat:</strong><br>Jl. Tegal Rotan No.72 Sawah Baru Ciputat Tangsel</li>
                <li class="mb-3"> <strong>Telepon:</strong><br>085172118045</li>
                <li class="mb-3"> <strong>Email:</strong><br>info@sidb.sch.id</li>
                <li class="mb-3"> <strong>Jam Operasional:</strong><br>Senin - Jumat, 07.00 - 16.00 WIB</li>
            </ul>
        </div>
        <div class="col-md-6">
            <h4>Kirim Pesan</h4>
            <p class="text-muted">Pesan Anda akan masuk ke inbox admin sekolah.</p>
            @if (session('status'))
                <div class="alert alert-success mt-3" role="status">{{ session('status') }}</div>
            @endif
            <form action="{{ route('kontak.send') }}" method="POST" class="mt-3">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" maxlength="120" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" maxlength="255" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Pesan</label>
                    <textarea id="message" name="message" class="form-control @error('message') is-invalid @enderror" rows="4" maxlength="5000" required>{{ old('message') }}</textarea>
                    @error('message')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100">Kirim</button>
            </form>
        </div>
    </div>
</div>
@endsection