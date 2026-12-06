@extends('layouts.app')
@section('title', 'Profil - SIDB')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <h1 class="fw-bold mb-4">{{ $profile?->nama_sekolah ?? 'Tentang Kami' }}</h1>
            @if ($profile?->logo)
                <img class="img-fluid rounded mb-4" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($profile->logo) }}" alt="Logo {{ $profile->nama_sekolah }}" style="max-height: 120px;">
            @endif
            <p class="lead mb-0">
                {{ $profile?->deskripsi ?? 'Sekolah Islam Digital Bintaro adalah lembaga pendidikan Islam modern yang memadukan kurikulum pesantren dengan teknologi digital.' }}
            </p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <details class="border rounded p-4 h-100">
                <summary class="h4 fw-bold">Visi</summary>
                <div class="mt-3">
                    <p class="mb-0">{{ $profile?->visi ?? 'Menjadi sekolah Islam terdepan yang melahirkan generasi Qurani, berakhlak mulia, dan siap menghadapi perkembangan teknologi serta tantangan masa depan.' }}</p>
                </div>
            </details>
        </div>
        <div class="col-md-4">
            <details class="border rounded p-4 h-100">
                <summary class="h4 fw-bold">Misi</summary>
                <div class="mt-3">
                    <p class="mb-0" style="white-space: pre-line">{{ $profile?->misi ?? "Menyelenggarakan pendidikan tahfidz Al-Quran yang berkualitas.\nMengembangkan keterampilan digital dan kemampuan berpikir kreatif.\nMembentuk karakter Islami melalui pembiasaan dan keteladanan.\nMenyiapkan siswa agar percaya diri berkontribusi di tingkat global." }}</p>
                </div>
            </details>
        </div>
        <div class="col-md-4">
            <details class="border rounded p-4 h-100">
                <summary class="h4 fw-bold">Pendekatan Pendidikan</summary>
                <div class="mt-3">
                    <p class="mb-0">Pembelajaran mengintegrasikan nilai-nilai Islam, penguatan hafalan Al-Quran, penguasaan teknologi, dan bahasa asing dalam kegiatan yang mendorong siswa untuk terus belajar dan berkarya.</p>
                </div>
            </details>
        </div>
    </div>
    @if ($profile?->alamat || $profile?->telepon || $profile?->email)
        <div class="mt-5">
            <h2 class="h4 fw-bold">Informasi Kontak</h2>
            @if ($profile->alamat)<p class="mb-1">{{ $profile->alamat }}</p>@endif
            @if ($profile->telepon)<p class="mb-1">{{ $profile->telepon }}</p>@endif
            @if ($profile->email)<p class="mb-1">{{ $profile->email }}</p>@endif
        </div>
    @endif
</div>
@endsection