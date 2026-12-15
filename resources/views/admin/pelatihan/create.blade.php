@extends('layouts.admin')

@section('title', 'Tambah Pelatihan')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Tambah Pelatihan Baru</h5>
                <form action="{{ route('admin.pelatihan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('admin.pelatihan._form')
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Simpan</button>
                        <a href="{{ route('admin.pelatihan.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card text-bg-dark">
            <div class="card-body p-4">
                <h6 class="fw-bold"><i class="bi bi-lightbulb text-warning"></i> Tips</h6>
                <ul class="small mb-0 ps-3">
                    <li>Kolom bertanda * wajib diisi.</li>
                    <li>Gambar maksimal 2 MB.</li>
                    <li>Data langsung tampil di halaman depan.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection