<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin SIDB')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('admin.dashboard') }}">Admin SIDB</a>
            <div class="d-flex align-items-center gap-3 text-white">
                <span class="d-none d-sm-inline">{{ request()->attributes->get('admin')->name }}</span>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm" type="submit">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row g-4">
            <aside class="col-lg-3">
                <nav class="list-group shadow-sm">
                    <a class="list-group-item list-group-item-action {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="list-group-item list-group-item-action {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}" href="{{ route('admin.contact-messages.index') }}">Pesan Masuk</a>
                    <a class="list-group-item list-group-item-action {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}">Berita</a>
                    <a class="list-group-item list-group-item-action {{ request()->routeIs('admin.programs.*') ? 'active' : '' }}" href="{{ route('admin.programs.index') }}">Program</a>
                    <a class="list-group-item list-group-item-action {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.edit') }}">Profil Sekolah</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('admin.reports.programs') }}" target="_blank" rel="noopener">Lihat Laporan Program PDF</a>
                    <a class="list-group-item list-group-item-action" href="{{ route('beranda') }}" target="_blank" rel="noopener">Lihat Website</a>
                </nav>
            </aside>
            <main class="col-lg-9">
                @if (session('status'))
                    <div class="alert alert-success" role="status">{{ session('status') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
