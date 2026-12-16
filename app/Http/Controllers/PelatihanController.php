<?php

namespace App\Http\Controllers;

use App\Models\Pelatihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade\Pdf;

class PelatihanController extends Controller
{
    private function rules(): array
    {
        return [
            'tema'      => 'required|string|max:255',
            'mentor'    => 'required|string|max:255',
            'platform'  => 'required|string|max:100',
            'waktu'     => 'required|date',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi' => 'nullable|string|max:3000',
            'materi'    => 'nullable|string|max:3000',
            'manfaat'   => 'nullable|string|max:3000',
        ];
    }

    private function messages(): array
    {
        return [
            'tema.required'     => 'Tema wajib diisi.',
            'mentor.required'   => 'Mentor wajib diisi.',
            'platform.required' => 'Platform wajib diisi.',
            'waktu.required'    => 'Waktu wajib diisi.',
            'waktu.date'        => 'Format waktu tidak valid.',
            'gambar.image'      => 'File harus berupa gambar.',
            'gambar.mimes'      => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max'        => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    private function folderGambar(): string
    {
        return public_path('gambar-pelatihan');
    }

    private function hapusGambar(?string $gambar): void
    {
        if (!$gambar) {
            return;
        }

        $namaFile = basename($gambar);
        $path = $this->folderGambar() . DIRECTORY_SEPARATOR . $namaFile;

        if (File::exists($path)) {
            File::delete($path);
        }
    }

    private function simpanGambar(Request $request): ?string
    {
        if (!$request->hasFile('gambar')) {
            return null;
        }

        $folder = $this->folderGambar();

        if (!File::isDirectory($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $file = $request->file('gambar');

        $namaFile = uniqid('pelatihan_')
            . '.' . $file->getClientOriginalExtension();

        $file->move($folder, $namaFile);

        return $namaFile;
    }

    public function index()
    {
        $pelatihans = Pelatihan::orderBy('waktu', 'desc')->get();

        return view('admin.pelatihan.index', compact('pelatihans'));
    }

    public function create()
    {
        return view('admin.pelatihan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            $this->rules(),
            $this->messages()
        );

        $gambar = $this->simpanGambar($request);

        if ($gambar) {
            $data['gambar'] = $gambar;
        }

        Pelatihan::create($data);

        return redirect()
            ->route('admin.pelatihan.index')
            ->with('success', 'Data pelatihan berhasil ditambahkan.');
    }

    public function show($id)
    {
        $pelatihan = Pelatihan::findOrFail($id);

        return view('admin.pelatihan.show', compact('pelatihan'));
    }

    public function edit($id)
    {
        $pelatihan = Pelatihan::findOrFail($id);

        return view('admin.pelatihan.edit', compact('pelatihan'));
    }

    public function update(Request $request, $id)
    {
        $pelatihan = Pelatihan::findOrFail($id);

        $data = $request->validate(
            $this->rules(),
            $this->messages()
        );

        if ($request->hasFile('gambar')) {
            $gambarBaru = $this->simpanGambar($request);

            if ($gambarBaru) {
                $this->hapusGambar($pelatihan->gambar);
                $data['gambar'] = $gambarBaru;
            }
        }

        $pelatihan->update($data);

        return redirect()
            ->route('admin.pelatihan.index')
            ->with('success', 'Data pelatihan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pelatihan = Pelatihan::findOrFail($id);

        $this->hapusGambar($pelatihan->gambar);

        $pelatihan->delete();

        return redirect()
            ->route('admin.pelatihan.index')
            ->with('success', 'Data pelatihan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $pelatihans = Pelatihan::orderBy('waktu', 'desc')->get();

        $pdf = Pdf::loadView(
            'admin.pelatihan.pdf',
            compact('pelatihans')
        )->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pelatihan-online.pdf');
    }
}
