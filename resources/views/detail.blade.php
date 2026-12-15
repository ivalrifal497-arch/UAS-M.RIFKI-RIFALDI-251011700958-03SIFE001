@extends('layouts.public')

@section('title', $pelatihan->tema)

@section('content')
@php
    $daftarMateri  = array_filter(array_map('trim', explode("\n", (string) $pelatihan->materi)));
    $daftarManfaat = array_filter(array_map('trim', explode("\n", (string) $pelatihan->manfaat)));
@endphp

<div class="judul-halaman">
    <div class="container">
        <a href="{{ route('katalog') }}" class="text-white-50 text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke jadwal</a>
        <h2 class="fw-bold mt-2 mb-0">{{ $pelatihan->tema }}</h2>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">

        <div class="col-lg-8">
            @if ($pelatihan->gambar)
                @php
                    $namaFile = basename($pelatihan->gambar);
                @endphp
                <img src="{{ asset('gambar-pelatihan/' . $namaFile) }}" class="img-fluid rounded-4 shadow-sm w-100 mb-4" style="max-height:400px; object-fit:cover;" alt="{{ $pelatihan->tema }}">
            @else
                <div class="rounded-4 d-flex align-items-center justify-content-center text-rose mb-4" style="height:300px; font-size:5rem; background: linear-gradient(135deg, var(--rose-soft), #e2e8f0);">
                    <i class="bi bi-play-circle"></i>
                </div>
            @endif

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-info-circle text-rose"></i> Tentang Pelatihan</h5>
                    @if ($pelatihan->deskripsi)
                        <p class="mb-0" style="line-height:1.8;">{!! nl2br(e($pelatihan->deskripsi)) !!}</p>
                    @else
                        <p class="text-muted mb-0">Penjelasan untuk pelatihan ini belum tersedia.</p>
                    @endif
                </div>
            </div>

            @if (count($daftarMateri))
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-journal-check text-rose"></i> Materi yang Dipelajari</h5>
                    <ul class="list-unstyled mb-0">
                        @foreach ($daftarMateri as $m)
                            <li class="d-flex gap-2 mb-2">
                                <span class="badge rounded-pill text-bg-danger align-self-start mt-1">{{ $loop->iteration }}</span>
                                <span>{{ $m }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            @if (count($daftarManfaat))
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-stars text-rose"></i> Manfaat yang Didapat</h5>
                    <ul class="list-unstyled mb-0">
                        @foreach ($daftarManfaat as $f)
                            <li class="d-flex gap-2 mb-2">
                                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                <span>{{ $f }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm" style="position: sticky; top: 20px;">
                <div class="card-body p-4">
                    <span class="badge text-bg-danger mb-3">{{ $pelatihan->platform }}</span>
                    <h5 class="fw-bold">Informasi Kelas</h5>
                    <hr>
                    <p class="mb-2"><i class="bi bi-person-fill text-rose"></i> <strong>Mentor</strong><br><span class="ms-4">{{ $pelatihan->mentor }}</span></p>
                    <p class="mb-2"><i class="bi bi-broadcast text-rose"></i> <strong>Platform</strong><br><span class="ms-4">{{ $pelatihan->platform }}</span></p>
                    <p class="mb-2"><i class="bi bi-calendar-event text-rose"></i> <strong>Tanggal</strong><br><span class="ms-4">{{ $pelatihan->waktu->format('d M Y') }}</span></p>
                    <p class="mb-4"><i class="bi bi-clock text-rose"></i> <strong>Jam</strong><br><span class="ms-4">{{ $pelatihan->waktu->format('H:i') }} WIB</span></p>
                    <a href="{{ route('katalog') }}" class="btn btn-night w-100">Kembali ke Jadwal</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection