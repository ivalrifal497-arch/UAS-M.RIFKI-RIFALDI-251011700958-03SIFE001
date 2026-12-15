@extends('layouts.public')

@section('title', 'Profil')

@section('content')

@php
    // DATA PROFIL
    $nama   = 'M. RIFKI RIFALDI';
    $peran  = 'Mahasiswa Sistem Informasi';
    $kampus = 'Universitas Pamulang';
    $nim    = '251011700958';
    $email  = 'rifal27@gmail.com';

    $tentang = [
        'Bagi saya, cara terbaik memahami teknologi adalah dengan langsung membuatnya. Karena itu saya senang belajar lewat proyek: dari merancang tabel database, menyusun tampilan, sampai memastikan semua bagian bekerja sama dengan baik.',
        'Setiap proyek mengajarkan hal baru, terutama saat menemukan kesalahan lalu mencari cara memperbaikinya. Kebiasaan itu yang terus saya bawa dalam setiap tugas perkuliahan.',
    ];

    $pengalaman = [
        [
            'tahun'  => '2025 - Sekarang',
            'judul'  => 'Mahasiswa Sistem Informasi',
            'tempat' => 'Universitas Pamulang',
            'isi'    => 'Menempuh pendidikan di bidang sistem informasi dengan fokus pada pengembangan aplikasi dan pengelolaan data.',
        ],
        [
            'tahun'  => '2026',
            'judul'  => 'Latihan Perancangan Basis Data',
            'tempat' => 'Tugas dan latihan mandiri',
            'isi'    => 'Merancang dan mencoba berbagai database untuk studi kasus seperti perpustakaan, inventaris, koperasi, dan kepegawaian menggunakan MySQL.',
        ],
        [
            'tahun'  => '2026',
            'judul'  => 'Website Profil dan Portofolio Prodi',
            'tempat' => 'Proyek perkuliahan',
            'isi'    => 'Membuat website profil mahasiswa dengan halaman portofolio proyek dan panel admin untuk mengelola data proyek dan pengguna.',
        ],
        [
            'tahun'  => '2026',
            'judul'  => 'Aplikasi Pelatihan Online',
            'tempat' => 'Proyek UAS Rekayasa Web',
            'isi'    => 'Membangun aplikasi berbasis Laravel lengkap dengan login admin, pengelolaan data, pencarian, dan laporan PDF.',
        ],
    ];

    $inisial = collect(explode(' ', $nama))
        ->filter()
        ->map(fn ($k) => mb_substr($k, 0, 1))
        ->take(2)
        ->implode('');
@endphp

<style>
    /* Sembunyikan scrollbar vertikal/horizontal tapi tetap bisa di-scroll */
    html,
    body {
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    html::-webkit-scrollbar,
    body::-webkit-scrollbar {
        display: none;
    }

    /* Area profil lebih ringkas */
    .profile-page {
        padding-top: 24px;
        padding-bottom: 28px;
        background: #faf7f2;
    }

    .profile-page .row {
        align-items: flex-start;
    }

    /* Semua kartu */
    .profile-page .profile-card,
    .profile-page .content-card {
        background: #fff;
        border: none;
        border-radius: 18px;
        overflow: hidden;
    }

    /* Kartu identitas */
    .profile-page .profile-cover {
        height: 80px;
        background: linear-gradient(
            135deg,
            var(--rose),
            var(--night)
        );
    }

    .profile-page .profile-avatar-wrap {
        margin-top: -50px;
        position: relative;
        width: 110px;
        height: 110px;
        margin-left: auto;
        margin-right: auto;
    }

    .profile-page .profile-photo,
    .profile-page .profile-fallback {
        width: 110px;
        height: 110px;
        border-radius: 50%;
    }

    .profile-page .profile-photo {
        object-fit: cover;
        background: #fff;
        display: block;
    }

    .profile-page .profile-info {
        padding: 0 20px 20px;
    }

    .profile-page .profile-name {
        font-size: 20px;
        margin-top: 10px;
    }

    .profile-page .profile-details li {
        margin-bottom: 10px;
        color: #555;
        overflow-wrap: anywhere;
    }

    /* Kartu konten kanan */
    .profile-page .content-card {
        margin-bottom: 16px;
    }

    .profile-page .content-card:last-child {
        margin-bottom: 0;
    }

    .profile-page .card-body {
        padding: 20px 22px;
    }

    .profile-page .section-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 14px;
        color: #292d32;
    }

    .profile-page .about-text {
        font-size: 14px;
        line-height: 1.65;
        color: #444;
    }

    /* Timeline pengalaman lebih rapat */
    .profile-page .timeline {
        border-left: 3px solid var(--rose-soft);
        margin-left: 8px;
        padding-left: 18px;
    }

    .profile-page .timeline-item {
        position: relative;
        padding-bottom: 16px;
    }

    .profile-page .timeline-item:last-child {
        padding-bottom: 0;
    }

    .profile-page .timeline-dot {
        position: absolute;
        width: 13px;
        height: 13px;
        left: -26px;
        top: 4px;
        border-radius: 50%;
        background: var(--rose);
        border: 3px solid white;
        box-shadow: 0 0 0 2px var(--rose-soft);
    }

    .profile-page .timeline-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 2px;
    }

    .profile-page .timeline-desc {
        font-size: 13px;
        line-height: 1.5;
        color: #777;
        margin-bottom: 0;
    }

    @media (max-width: 576px) {
        .profile-page .card-body {
            padding: 18px;
        }

        .profile-page .profile-name {
            font-size: 18px;
        }

        .profile-page .section-title {
            font-size: 16px;
        }
    }
</style>

{{-- HEADER PROFIL --}}
<div class="judul-halaman">
    <div class="container">
        <h2 class="fw-bold mb-1">Profil Saya</h2>
        <p class="text-white-50 mb-0">
            Belajar sambil membangun, satu proyek pada satu waktu.
        </p>
    </div>
</div>

{{-- KONTEN PROFIL --}}
<div class="profile-page">
    <div class="container">

        <div class="row g-3">

            {{-- KOLOM KIRI --}}
            <div class="col-lg-4">
                <div class="card profile-card shadow-sm">

                    <div class="profile-cover"></div>

                    <div class="profile-info text-center">

                        <div class="profile-avatar-wrap">
                            <img
                                src="{{ asset('images/M.RIFKI RIFALDI.jpeg') }}"
                                alt="Foto {{ $nama }}"
                                class="profile-photo border border-4 border-white shadow-sm"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';"
                            >

                            <span
                                class="profile-fallback border border-4 border-white shadow-sm align-items-center justify-content-center text-white fw-bold"
                                style="display:none; font-size:2rem; background:var(--rose);">
                                {{ $inisial }}
                            </span>
                        </div>

                        <h4 class="profile-name fw-bold mb-1">
                            {{ $nama }}
                        </h4>

                        <span class="badge text-bg-danger mb-3">
                            {{ $peran }}
                        </span>

                        <ul class="list-unstyled text-start small profile-details mb-0">

                            <li>
                                <i class="bi bi-building text-rose me-1"></i>
                                {{ $kampus }}
                            </li>

                            <li>
                                <i class="bi bi-card-text text-rose me-1"></i>
                                NIM {{ $nim }}
                            </li>

                            @if ($email)
                                <li class="mb-0">
                                    <i class="bi bi-envelope text-rose me-1"></i>
                                    {{ $email }}
                                </li>
                            @endif

                        </ul>

                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN --}}
            <div class="col-lg-8">

                {{-- TENTANG SAYA --}}
                <div class="card content-card shadow-sm">
                    <div class="card-body">

                        <h5 class="section-title">
                            <i class="bi bi-person-lines-fill text-rose me-1"></i>
                            Tentang Saya
                        </h5>

                        @foreach ($tentang as $paragraf)
                            <p class="about-text {{ $loop->last ? 'mb-0' : 'mb-2' }}">
                                {{ $paragraf }}
                            </p>
                        @endforeach

                    </div>
                </div>

                {{-- PENGALAMAN --}}
                <div class="card content-card shadow-sm">
                    <div class="card-body">

                        <h5 class="section-title">
                            <i class="bi bi-briefcase text-rose me-1"></i>
                            Pengalaman
                        </h5>

                        <div class="timeline">

                            @foreach ($pengalaman as $p)
                                <div class="timeline-item">

                                    <span class="timeline-dot"></span>

                                    <span
                                        class="badge rounded-pill mb-1"
                                        style="background:var(--rose-soft); color:var(--rose-dark);">
                                        {{ $p['tahun'] }}
                                    </span>

                                    <h6 class="timeline-title">
                                        {{ $p['judul'] }}
                                    </h6>

                                    <div class="small text-rose fw-semibold mb-1">
                                        {{ $p['tempat'] }}
                                    </div>

                                    <p class="timeline-desc">
                                        {{ $p['isi'] }}
                                    </p>

                                </div>
                            @endforeach

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection