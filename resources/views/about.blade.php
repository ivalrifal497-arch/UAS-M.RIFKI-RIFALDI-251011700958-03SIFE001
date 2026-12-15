@extends('layouts.public')

@section('title', 'Tentang')

@section('content')
<div class="judul-halaman">
    <div class="container">
        <h2 class="fw-bold mb-1">Tentang Aplikasi</h2>
        <p class="text-white-50 mb-0">Sedikit cerita tentang Ruang Belajar.</p>
    </div>
</div>

<div class="container py-5" style="max-width: 800px;">
    <p>Ruang Belajar adalah aplikasi pengelolaan data <strong>pelatihan online</strong>, dibuat untuk Ujian Akhir Semester mata kuliah Rekayasa Web, Program Studi Sistem Informasi, Universitas Pamulang.</p>
    <p>Pengunjung dapat melihat jadwal, mentor, dan platform setiap pelatihan tanpa login. Admin dapat menambah, mengubah, menghapus, dan mengekspor data ke PDF setelah masuk.</p>

    <div class="row g-3 mt-3">
        <div class="col-md-4">
            <div class="card shadow-sm h-100"><div class="card-body">
                <i class="bi bi-search fs-3 text-rose"></i>
                <h6 class="fw-bold mt-2">Cari Pelatihan</h6>
                <small class="text-muted">Cari berdasarkan tema, mentor, atau platform, dan filter per platform.</small>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100"><div class="card-body">
                <i class="bi bi-calendar-check fs-3 text-rose"></i>
                <h6 class="fw-bold mt-2">Lihat Jadwal</h6>
                <small class="text-muted">Setiap pelatihan punya halaman detail lengkap.</small>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100"><div class="card-body">
                <i class="bi bi-shield-lock fs-3 text-rose"></i>
                <h6 class="fw-bold mt-2">Dikelola Admin</h6>
                <small class="text-muted">Data hanya bisa diubah setelah login.</small>
            </div></div>
        </div>
    </div>

    <h5 class="fw-bold mt-5 mb-3">Teknologi yang dipakai</h5>
    <div class="d-flex flex-wrap gap-2">
        <span class="badge text-bg-dark px-3 py-2">Laravel</span>
        <span class="badge text-bg-dark px-3 py-2">MySQL</span>
        <span class="badge text-bg-dark px-3 py-2">Bootstrap 5</span>
        <span class="badge text-bg-dark px-3 py-2">DataTables</span>
        <span class="badge text-bg-dark px-3 py-2">DomPDF</span>
    </div>
</div>
@endsection