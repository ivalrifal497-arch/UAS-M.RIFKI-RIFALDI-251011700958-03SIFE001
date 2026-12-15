@extends('layouts.admin')

@section('title', 'Edit Pelatihan')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Edit Pelatihan <span class="text-muted">#{{ $pelatihan->id_pelatihan }}</span></h5>
                <form action="{{ route('admin.pelatihan.update', $pelatihan->id_pelatihan) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('admin.pelatihan._form')
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Perbarui</button>
                        <a href="{{ route('admin.pelatihan.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card text-bg-dark">
            <div class="card-body p-4">
                <h6 class="fw-bold"><i class="bi bi-info-circle text-warning"></i> Info</h6>
                <ul class="small mb-0 ps-3">
                    <li>Dibuat: {{ $pelatihan->created_at->format('d M Y H:i') }}</li>
                    <li>Diubah: {{ $pelatihan->updated_at->format('d M Y H:i') }}</li>
                    <li>Kosongkan gambar jika tidak ingin menggantinya.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection