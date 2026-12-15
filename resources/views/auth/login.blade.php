<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin - Ruang Belajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/tema.css') }}" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at 20% 15%, rgba(225,29,72,.35), transparent 40%),
                        linear-gradient(160deg, var(--night), var(--night-2));
        }
        .kartu-masuk { width: 100%; max-width: 400px; border-radius: 1.5rem; box-shadow: 0 25px 60px rgba(0,0,0,.45); }
        .ikon-bulat { width: 64px; height: 64px; border-radius: 50%; background: var(--rose-soft); color: var(--rose); display: inline-flex; align-items: center; justify-content: center; font-size: 1.8rem; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="card kartu-masuk">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <span class="ikon-bulat mb-3"><i class="bi bi-shield-lock-fill"></i></span>
                <h4 class="fw-bold mb-1">Masuk Admin</h4>
                <small class="text-muted">Ruang Belajar</small>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf
                <div class="form-floating mb-3">
                    <input type="text" name="username" id="username" value="{{ old('username') }}" class="form-control" placeholder="Username" autofocus>
                    <label for="username">Username</label>
                </div>
                <div class="form-floating mb-4">
                    <input type="password" name="password" id="password" class="form-control" placeholder="Password">
                    <label for="password">Password</label>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
            </form>

            <p class="text-center small text-muted mt-4 mb-1">Akun demo: <strong>admin</strong> / <strong>admin123</strong></p>
            <p class="text-center small mb-0"><a href="{{ route('home') }}" class="text-decoration-none">&larr; Kembali ke beranda</a></p>
        </div>
    </div>
</body>
</html>