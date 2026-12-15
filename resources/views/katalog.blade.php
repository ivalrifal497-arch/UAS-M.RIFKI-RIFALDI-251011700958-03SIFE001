@extends('layouts.public')

@section('title', 'Jadwal')

@section('content')
<div class="judul-halaman">
    <div class="container">
        <h2 class="fw-bold mb-1">Jadwal Pelatihan</h2>
        <p class="text-white-50 mb-0">Pilih kelas yang sesuai kebutuhanmu.</p>
    </div>
</div>

<div class="container py-5">
    <form method="GET" action="{{ route('katalog') }}" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari tema, mentor, atau platform...">
        </div>
        <div class="col-md-3">
            <select name="platform" class="form-select">
                <option value="">Semua platform</option>
                @foreach ($daftarPlatform as $pf)
                    <option value="{{ $pf }}" {{ $platform === $pf ? 'selected' : '' }}>{{ $pf }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-fill" type="submit"><i class="bi bi-search"></i> Cari</button>
            <a href="{{ route('katalog') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="row g-4">
        @forelse ($pelatihans as $p)
            <div class="col-md-6 col-lg-4">@include('partials.kartu', ['p' => $p])</div>
        @empty
            <div class="col-12 text-center text-muted py-5">
                <i class="bi bi-emoji-frown fs-1"></i>
                <p class="mt-2">Tidak ada pelatihan yang cocok.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">{{ $pelatihans->links() }}</div>
</div>
@endsection