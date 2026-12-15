@extends('layouts.public')

@section('title', 'Beranda')

@section('content')

<style>
    .home-hero {
        min-height: 600px;
        display: flex;
        align-items: center;
        padding: 65px 0;
        background: linear-gradient(115deg, #0d1428 35%, #42152f 100%);
        color: white;
    }

    .home-content {
        width: 100%;
        max-width: 800px;
        margin: 0 auto;
    }

    .home-hero h2 {
        font-size: clamp(2rem, 4vw, 3rem);
        line-height: 1.2;
        font-weight: 800;
        margin-bottom: 15px;
    }

    .home-hero p {
        font-size: 16px;
        line-height: 1.6;
    }

    .text-rose {
        color: #ed1748;
    }

    .search-box {
        display: flex;
        align-items: center;
        background: white;
        padding: 7px;
        border-radius: 14px;
        margin-top: 22px;
        margin-bottom: 30px;
    }

    .search-box input {
        border: none;
        box-shadow: none !important;
    }

    .search-box button {
        border-radius: 10px;
        white-space: nowrap;
    }

    .stat-box {
        text-align: center;
        padding: 10px;
    }

    .stat-box h3 {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 2px;
    }

    .stat-box small {
        color: #aab2c5;
    }

    .home-hero .btn-primary {
        background: #ed1748;
        border-color: #ed1748;
    }

    .home-hero .btn-primary:hover {
        background: #c9103b;
        border-color: #c9103b;
    }

    @media (max-width: 576px) {
        .home-hero {
            min-height: 600px;
            padding: 45px 15px;
        }

        .home-hero h2 {
            font-size: 30px;
        }
    }
</style>

<section class="home-hero">
    <div class="container">
        <div class="home-content">

            <span class="badge rounded-pill text-bg-danger mb-3 px-3 py-2">
                Pelatihan online terbuka untuk umum
            </span>

            <h2>
                Naik level lewat
                <span class="text-rose">kelas online</span>
                bersama mentor pilihan.
            </h2>

            <p class="text-white-50 mb-0">
                Cari tema yang kamu butuhkan, cek jadwalnya,
                lalu bergabung lewat platform favoritmu.
            </p>

            <form action="{{ route('katalog') }}" method="GET"
                  class="search-box shadow-sm">

                <i class="bi bi-search text-muted ms-3"></i>

                <input type="text"
                       name="q"
                       class="form-control"
                       placeholder="Cari tema, mentor, atau platform...">

                <button type="submit" class="btn btn-primary px-4">
                    Cari
                </button>
            </form>

            <div class="row g-3 mb-4">

                <div class="col-4">
                    <div class="stat-box">
                        <h3 class="text-white">{{ $total }}</h3>
                        <small>Kelas</small>
                    </div>
                </div>

                <div class="col-4">
                    <div class="stat-box">
                        <h3 class="text-white">{{ $totalMentor }}</h3>
                        <small>Mentor</small>
                    </div>
                </div>

                <div class="col-4">
                    <div class="stat-box">
                        <h3 class="text-white">{{ $totalPlatform }}</h3>
                        <small>Platform</small>
                    </div>
                </div>

            </div>

            <a href="{{ route('katalog') }}"
               class="btn btn-primary px-4 py-2">
                Lihat Jadwal Kelas
            </a>

        </div>
    </div>
</section>

@endsection
