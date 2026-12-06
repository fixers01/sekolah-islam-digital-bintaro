<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sekolah Islam Digital Bintaro')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow">
        <div class="container">
            <a class="navbar-brand d-inline-flex align-items-center p-0" href="{{ route('beranda') }}" aria-label="Sekolah Islam Digital Bintaro, kembali ke Beranda">
                <img src="{{ asset('program/logo.png') }}" alt="Logo Sekolah Islam Digital Bintaro" style="height: 48px; width: auto;">
                <span class="ms-2 d-none d-md-inline fs-6 fw-semibold text-nowrap">Sekolah Islam Digital Bintaro</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Tampilkan atau sembunyikan navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}" @if(request()->routeIs('beranda')) aria-current="page" @endif>Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}" href="{{ route('profil') }}" @if(request()->routeIs('profil')) aria-current="page" @endif>Profil</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('program') ? 'active' : '' }}" href="{{ route('program') }}" @if(request()->routeIs('program')) aria-current="page" @endif>Program</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}" href="{{ route('berita.index') }}" @if(request()->routeIs('berita.*')) aria-current="page" @endif>Berita</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}" @if(request()->routeIs('kontak')) aria-current="page" @endif>Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>@yield('content')</main>

    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-1 fw-bold">Sekolah Islam Digital Bintaro</p>
            <p class="small mb-0">&copy; {{ date('Y') }} - Membangun Generasi Qurani & Digital</p>
            <p class="small mb-0 mt-2"><a class="link-light text-decoration-none" href="{{ route('admin.login') }}">Login Admin</a></p>
        </div>
    </footer>
</body>
</html>