@extends('layouts.public')

@section('title', 'FAQ')

@section('content')
<style>
    .faq-item { background: #fff; border-radius: 1rem; box-shadow: 0 2px 8px rgba(15,23,42,.06); margin-bottom: 12px; overflow: hidden; }
    .faq-q {
        width: 100%; text-align: left; background: none; border: 0; padding: 18px 20px;
        font-weight: 600; font-size: 1rem; color: var(--ink, #1e293b);
        display: flex; justify-content: space-between; align-items: center; gap: 12px; cursor: pointer;
    }
    .faq-q:hover { background: var(--rose-soft); }
    .faq-q .ikon { transition: transform .25s; color: var(--rose); flex-shrink: 0; }
    .faq-item.buka .faq-q { background: var(--rose-soft); color: var(--rose-dark); }
    .faq-item.buka .ikon { transform: rotate(180deg); }
    .faq-a { max-height: 0; overflow: hidden; transition: max-height .3s ease; }
    .faq-a .isi { padding: 16px 20px 20px; color: #475569; }
</style>

<div class="judul-halaman">
    <div class="container">
        <h2 class="fw-bold mb-1">Pertanyaan Umum</h2>
        <p class="text-white-50 mb-0">Jawaban untuk hal yang sering ditanyakan.</p>
    </div>
</div>

<div class="container py-5" style="max-width: 760px;">

    <div class="faq-item buka">
        <button type="button" class="faq-q">
            <span>Apakah perlu login untuk melihat jadwal?</span>
            <i class="bi bi-chevron-down ikon"></i>
        </button>
        <div class="faq-a"><div class="isi">Tidak. Semua jadwal bisa dilihat tanpa akun. Login hanya untuk admin yang mengelola data.</div></div>
    </div>

    <div class="faq-item">
        <button type="button" class="faq-q">
            <span>Bagaimana kalau jadwal berubah?</span>
            <i class="bi bi-chevron-down ikon"></i>
        </button>
        <div class="faq-a"><div class="isi">Admin memperbarui data kapan saja, dan halaman Jadwal langsung menampilkan data terbaru.</div></div>
    </div>

    <div class="faq-item">
        <button type="button" class="faq-q">
            <span>Platform apa saja yang dipakai?</span>
            <i class="bi bi-chevron-down ikon"></i>
        </button>
        <div class="faq-a"><div class="isi">Tergantung kelasnya, misalnya Zoom atau Google Meet. Platform tertera di kartu dan halaman detail.</div></div>
    </div>

</div>

<script>
    document.querySelectorAll('.faq-item').forEach(function (item) {
        var jawaban = item.querySelector('.faq-a');

        // Item yang terbuka dari awal
        if (item.classList.contains('buka')) {
            jawaban.style.maxHeight = jawaban.scrollHeight + 'px';
        }

        item.querySelector('.faq-q').addEventListener('click', function () {
            var sudahBuka = item.classList.contains('buka');

            // Tutup semua dulu (hanya satu yang terbuka)
            document.querySelectorAll('.faq-item').forEach(function (lain) {
                lain.classList.remove('buka');
                lain.querySelector('.faq-a').style.maxHeight = null;
            });

            // Buka yang diklik, kecuali tadi sudah terbuka (jadi menutup)
            if (!sudahBuka) {
                item.classList.add('buka');
                jawaban.style.maxHeight = jawaban.scrollHeight + 'px';
            }
        });
    });
</script>
@endsection