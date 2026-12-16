@extends('layouts.admin')

@section('title', 'Detail Pelatihan')

@section('content')
<div class="card shadow-sm overflow-hidden">
    <div class="row g-0">
        <div class="col-md-5">
            @if ($pelatihan->gambar)
                <img src="{{ asset('gambar-pelatihan/' . basename($pelatihan->gambar)) }}" class="w-100 h-100" style="object-fit:cover; min-height:260px;" alt="">
            @else
                <div class="d-flex align-items-center justify-content-center h-100 text-rose bg-light" style="min-height:260px; font-size:4rem;">
                    <i class="bi bi-play-circle"></i>
                </div>
            @endif
        </div>
        <div class="col-md-7">
            <div class="card-body p-4">
                <span class="badge text-bg-danger mb-2">{{ $pelatihan->platform }}</span>
                <h4 class="fw-bold">{{ $pelatihan->tema }}</h4>
                <dl class="row mt-3 mb-4">
                    <dt class="col-sm-4">ID Pelatihan</dt><dd class="col-sm-8">#{{ $pelatihan->id_pelatihan }}</dd>
                    <dt class="col-sm-4">Mentor</dt><dd class="col-sm-8">{{ $pelatihan->mentor }}</dd>
                    <dt class="col-sm-4">Platform</dt><dd class="col-sm-8">{{ $pelatihan->platform }}</dd>
                    <dt class="col-sm-4">Waktu</dt><dd class="col-sm-8">{{ $pelatihan->waktu->format('d-m-Y H:i') }}</dd>
                </dl>
                <a href="{{ route('admin.pelatihan.edit', $pelatihan->id_pelatihan) }}" class="btn btn-primary">Edit</a>
                <a href="{{ route('admin.pelatihan.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection