<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pelatihan Online</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10.5px; color: #1e293b; margin: 0; }
        .kop { background: #0b1020; color: #fff; padding: 14px 18px; }
        .kop h2 { margin: 0; font-size: 17px; }
        .kop p { margin: 3px 0 0; font-size: 10px; color: #cbd5e1; }
        .garis { height: 4px; background: #e11d48; }
        .isi { padding: 14px 18px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #e11d48; color: #fff; padding: 7px; text-align: left; font-size: 10px; }
        td { padding: 6px 7px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        tr:nth-child(even) td { background: #f8fafc; }
        .c { text-align: center; }
        .ringkas { margin-bottom: 10px; font-size: 10.5px; }
        .ttd { margin-top: 26px; width: 100%; }
        .ttd td { border: 0; background: none !important; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>Ruang Belajar &mdash; Laporan Data Pelatihan Online</h2>
        <p>Dicetak pada {{ now()->format('d-m-Y H:i') }} oleh {{ Auth::user()->name }}</p>
    </div>
    <div class="garis"></div>

    <div class="isi">
        <p class="ringkas">
            Total pelatihan: <b>{{ $pelatihans->count() }}</b> &middot;
            Mentor: <b>{{ $pelatihans->pluck('mentor')->unique()->count() }}</b> &middot;
            Platform: <b>{{ $pelatihans->pluck('platform')->unique()->count() }}</b>
        </p>

        <table>
            <thead>
                <tr>
                    <th class="c" width="28">No</th>
                    <th class="c" width="38">ID</th>
                    <th class="c" width="64">Gambar</th>
                    <th>Tema</th>
                    <th>Mentor</th>
                    <th>Platform</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pelatihans as $p)
                <tr>
                    <td class="c">{{ $loop->iteration }}</td>
                    <td class="c">{{ $p->id_pelatihan }}</td>
                    <td class="c">
                        @if ($p->gambar && file_exists(storage_path('app/public/' . $p->gambar)))
                            <img src="{{ storage_path('app/public/' . $p->gambar) }}" width="52">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $p->tema }}</td>
                    <td>{{ $p->mentor }}</td>
                    <td>{{ $p->platform }}</td>
                    <td>{{ $p->waktu->format('d-m-Y H:i') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="c">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>

        <table class="ttd">
            <tr>
                <td></td>
                <td width="200" class="c">
                    Mengetahui,<br><br><br><br>
                    <b>M. RIFKI RIFALDI</b><br>NIM 251011700958
                </td>
            </tr>
        </table>
    </div>
</body>
</html>