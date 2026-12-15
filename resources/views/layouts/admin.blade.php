<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Ruang Belajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('css/tema.css') }}" rel="stylesheet">
    <style>
        .nav-admin { background: var(--night); }
        .nav-admin .navbar-brand { color: #fff; font-weight: 800; }
        .tab-menu { color: rgba(255,255,255,.7); text-decoration: none; padding: .45rem 1rem; border-radius: 50rem; font-size: .9rem; font-weight: 600; }
        .tab-menu:hover { color: #fff; background: rgba(255,255,255,.1); }
        .tab-menu.aktif { background: var(--rose); color: #fff; }
        .kaki { text-align: center; font-size: .8rem; color: #64748b; padding: 24px 0; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg nav-admin">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.pelatihan.index') }}"><i class="bi bi-lightning-charge-fill text-rose"></i> Ruang Belajar</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menuAdmin">
                <i class="bi bi-list text-white fs-2"></i>
            </button>
            <div class="collapse navbar-collapse" id="menuAdmin">
                <div class="d-flex flex-column flex-lg-row gap-1 ms-lg-4 my-2 my-lg-0">
                    <a href="{{ route('admin.pelatihan.index') }}" class="tab-menu {{ request()->routeIs('admin.pelatihan.*') && !request()->routeIs('admin.pelatihan.pdf') ? 'aktif' : '' }}">
                        <i class="bi bi-grid"></i> Data Pelatihan
                    </a>
                    <a href="{{ route('admin.pelatihan.pdf') }}" class="tab-menu"><i class="bi bi-file-earmark-pdf"></i> Laporan PDF</a>
                 </div>
                <div class="ms-lg-auto d-flex align-items-center gap-3 text-white">
                    <small class="opacity-75">{{ Auth::user()->name }}</small>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <div class="kaki">&copy; 2026 Ruang Belajar &middot; M. RIFKI RIFALDI &middot; 251011700958</div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    @stack('scripts')
</body>
</html>