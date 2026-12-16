@extends('layouts.admin')

@section('title', 'Data Pelatihan')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Data Pelatihan Online</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.pelatihan.pdf') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>
                <a href="{{ route('admin.pelatihan.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Tambah Data
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tabel-pelatihan" class="table table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Tema</th>
                        <th>Mentor</th>
                        <th>Platform</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pelatihans as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->id_pelatihan }}</td>
                        <td>
                            @if ($p->gambar)
                                <img src="{{ asset('gambar-pelatihan/' . basename($p->gambar)) }}" width="60" height="45" class="rounded" style="object-fit:cover;">
                            @else
                                <span class="text-muted small">Tidak ada</span>
                            @endif
                        </td>
                        <td>{{ $p->tema }}</td>
                        <td>{{ $p->mentor }}</td>
                        <td>{{ $p->platform }}</td>
                        <td>{{ $p->waktu->format('d-m-Y H:i') }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.pelatihan.show', $p->id_pelatihan) }}" class="btn btn-info btn-sm text-white">Detail</a>
                            <a href="{{ route('admin.pelatihan.edit', $p->id_pelatihan) }}" class="btn btn-success btn-sm">Edit</a>
                            <form action="{{ route('admin.pelatihan.destroy', $p->id_pelatihan) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tabel-pelatihan').DataTable({
            columnDefs: [{ orderable: false, targets: [2, 7] }]
        });
    });
</script>
@endpush