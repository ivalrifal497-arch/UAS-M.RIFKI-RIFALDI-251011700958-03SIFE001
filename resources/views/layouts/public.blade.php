<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - Ruang Belajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/tema.css') }}" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; }
        main { flex: 1; }
        .nav-gelap { background: var(--night); }
        .nav-gelap .navbar-brand { color: #fff; font-weight: 800; }
        .nav-gelap .nav-link { color: rgba(255,255,255,.75); font-weight: 500; }
        .nav-gelap .nav-link:hover { color: #fff; }
        .nav-gelap .nav-link.aktif { color: #fff; box-shadow: inset 0 -2px 0 var(--rose); }
        .kartu-jadwal { transition: transform .2s, box-shadow .2s; overflow: hidden; }
        .kartu-jadwal:hover { transform: translateY(-5px); box-shadow: 0 14px 28px rgba(15,23,42,.12) !important; }
        .kartu-jadwal .gambar { height: 190px; width: 100%; object-fit: cover; display: block; }
        .kartu-jadwal .kosong { height: 190px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--rose-soft), #e2e8f0); color: var(--rose); font-size: 3rem; }
        .tanggal-chip { position: absolute; top: 12px; left: 12px; background: var(--night); color: #fff; border-radius: .75rem; padding: .35rem .7rem; text-align: center; line-height: 1.1; }
        .tanggal-chip b { display: block; font-size: 1.2rem; }
        .tanggal-chip small { font-size: .7rem; text-transform: uppercase; letter-spacing: .05em; }
        .judul-halaman { background: linear-gradient(160deg, var(--night), var(--night-2)); color: #fff; padding: 48px 0; }
        footer { background: var(--night); color: rgba(255,255,255,.7); }
        footer a { color: rgba(255,255,255,.85); text-decoration: none; }
        footer a:hover { color: #fff; text-decoration: underline; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg nav-gelap">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-lightning-charge-fill text-rose"></i> Ruang Belajar</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <i class="bi bi-list text-white fs-2"></i>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'aktif' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('profile') ? 'aktif' : '' }}" href="{{ route('profile') }}">Profil</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('katalog*') ? 'aktif' : '' }}" href="{{ route('katalog') }}">Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('cara') ? 'aktif' : '' }}" href="{{ route('cara') }}">Cara Ikut</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('faq') ? 'aktif' : '' }}" href="{{ route('faq') }}">FAQ</a></li>
                    <li class="nav-item">
                        @auth
                            <a class="btn btn-primary btn-sm" href="{{ route('admin.pelatihan.index') }}">Dashboard</a>
                        @else
                            <a class="btn btn-outline-light btn-sm rounded-pill px-3" href="{{ route('login') }}"><i class="bi bi-person-lock"></i> Admin</a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>@yield('content')</main>

    <footer class="py-4 text-center mt-5">
        <div class="mb-2 small">
            <a href="{{ route('home') }}">Beranda</a> &middot;
            <a href="{{ route('about') }}">Tentang</a>
        </div>
        <small>&copy; 2026 Ruang Belajar &middot; M. RIFKI RIFALDI &middot; 251011700958 &middot; Universitas Pamulang</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>