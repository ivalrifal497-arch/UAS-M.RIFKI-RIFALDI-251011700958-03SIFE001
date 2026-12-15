<div class="mb-3">
    <label class="form-label">Tema <span class="text-danger">*</span></label>
    <input type="text" name="tema" value="{{ old('tema', $pelatihan->tema ?? '') }}"
           class="form-control @error('tema') is-invalid @enderror">
    @error('tema') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Mentor <span class="text-danger">*</span></label>
    <input type="text" name="mentor" value="{{ old('mentor', $pelatihan->mentor ?? '') }}"
           class="form-control @error('mentor') is-invalid @enderror">
    @error('mentor') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Platform <span class="text-danger">*</span></label>
    <input type="text" name="platform" value="{{ old('platform', $pelatihan->platform ?? '') }}"
           placeholder="Contoh: Zoom, Google Meet"
           class="form-control @error('platform') is-invalid @enderror">
    @error('platform') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Waktu <span class="text-danger">*</span></label>
    <input type="datetime-local" name="waktu"
           value="{{ old('waktu', isset($pelatihan) ? $pelatihan->waktu->format('Y-m-d\TH:i') : '') }}"
           class="form-control @error('waktu') is-invalid @enderror">
    @error('waktu') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi / Pengertian</label>
    <textarea name="deskripsi" rows="4" placeholder="Jelaskan apa itu pelatihan ini..."
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $pelatihan->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Materi yang Dipelajari</label>
    <textarea name="materi" rows="4" placeholder="Satu materi per baris"
              class="form-control @error('materi') is-invalid @enderror">{{ old('materi', $pelatihan->materi ?? '') }}</textarea>
    <div class="form-text">Tulis satu materi per baris (tekan Enter untuk baris baru).</div>
    @error('materi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Manfaat</label>
    <textarea name="manfaat" rows="4" placeholder="Satu manfaat per baris"
              class="form-control @error('manfaat') is-invalid @enderror">{{ old('manfaat', $pelatihan->manfaat ?? '') }}</textarea>
    <div class="form-text">Tulis satu manfaat per baris.</div>
    @error('manfaat') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Gambar</label>
    <input type="file" name="gambar" accept="image/*"
           class="form-control @error('gambar') is-invalid @enderror">
    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">Format jpg, jpeg, png, webp. Maksimal 2 MB.</div>

    @if (isset($pelatihan) && $pelatihan->gambar)
        <div class="mt-2">
            <small class="text-muted d-block">Gambar saat ini:</small>
            <img src="{{ asset('storage/' . $pelatihan->gambar) }}" width="150" class="rounded border">
        </div>
    @endif
</div>