<div class="card kartu-jadwal h-100 shadow-sm">
    <div class="position-relative">
        @if ($p->gambar)
            @php
                $namaFile = basename($p->gambar);
            @endphp
            <img src="{{ asset('gambar-pelatihan/' . $namaFile) }}" class="gambar" alt="{{ $p->tema }}">
        @else
            <div class="kosong"><i class="bi bi-play-circle"></i></div>
        @endif
        <div class="tanggal-chip"><b>{{ $p->waktu->format('d') }}</b><small>{{ $p->waktu->format('M Y') }}</small></div>
    </div>
    <div class="card-body d-flex flex-column">
        <h5 class="fw-bold">{{ $p->tema }}</h5>
        <p class="text-muted small mb-3"><i class="bi bi-person-fill text-rose"></i> {{ $p->mentor }}</p>
        <div class="mt-auto d-flex justify-content-between align-items-center">
            <span class="badge text-bg-light border"><i class="bi bi-broadcast text-rose"></i> {{ $p->platform }}</span>
            <a href="{{ route('katalog.detail', $p->id_pelatihan) }}" class="btn btn-night btn-sm">Lihat Detail</a>
        </div>
    </div>
</div>