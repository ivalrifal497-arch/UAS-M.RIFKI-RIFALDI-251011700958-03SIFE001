@extends('layouts.public')

@section('title', 'Cara Ikut')

@section('content')
<div class="judul-halaman">
    <div class="container">
        <h2 class="fw-bold mb-1">Cara Ikut Kelas</h2>
        <p class="text-white-50 mb-0">Tiga langkah mudah untuk bergabung.</p>
    </div>
</div>

<div class="container py-5" style="max-width: 800px;">
    <div class="d-flex gap-3 mb-4">
        <div class="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px;background:var(--rose);">1</div>
        <div>
            <h5 class="fw-bold mb-1">Pilih tema pelatihan</h5>
            <p class="text-muted mb-0">Buka menu Jadwal, lalu cari kelas lewat kolom pencarian atau filter platform.</p>
        </div>
    </div>
    <div class="d-flex gap-3 mb-4">
        <div class="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px;background:var(--rose);">2</div>
        <div>
            <h5 class="fw-bold mb-1">Catat jadwalnya</h5>
            <p class="text-muted mb-0">Klik Lihat Detail untuk mengetahui tanggal, jam, dan nama mentor.</p>
        </div>
    </div>
    <div class="d-flex gap-3 mb-5">
        <div class="rounded-circle text-white fw-bold d-flex align-items-center justify-content-center flex-shrink-0" style="width:48px;height:48px;background:var(--rose);">3</div>
        <div>
            <h5 class="fw-bold mb-1">Masuk lewat platform</h5>
            <p class="text-muted mb-0">Pada waktu yang ditentukan, bergabung melalui Zoom, Google Meet, atau platform lain sesuai kelas.</p>
        </div>
    </div>

    <a href="{{ route('katalog') }}" class="btn btn-primary px-4">Lihat Jadwal Kelas</a>
</div>
@endsection