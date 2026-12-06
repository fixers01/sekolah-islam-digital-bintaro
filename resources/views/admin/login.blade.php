<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - SIDB</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="card shadow-sm border-0 w-100" style="max-width: 440px;">
            <div class="card-body p-4 p-md-5">
                <h1 class="h3 fw-bold mb-2">Login Administrator</h1>
                <p class="text-muted mb-4">Masuk untuk mengelola website sekolah.</p>
                <p class="small text-muted">Gunakan email dan kata sandi admin yang sudah dibuat. Untuk akses, hubungi pengelola sekolah.</p>
                <form method="POST" action="{{ route('admin.login.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="email@example.com" autocomplete="username" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password">Kata sandi</label>
                        <input class="form-control @error('password') is-invalid @enderror" id="password" name="password" type="password" autocomplete="current-password" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Masuk</button>
                </form>
                <a class="d-inline-block mt-3 small" href="{{ route('beranda') }}">Kembali ke website</a>
            </div>
        </div>
    </main>
</body>
</html>
