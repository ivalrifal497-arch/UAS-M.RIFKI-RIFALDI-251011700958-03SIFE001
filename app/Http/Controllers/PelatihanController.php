<?php

namespace App\Http\Controllers;

use App\Models\Pelatihan;
use Illuminate\Http\Request;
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
            'gambar.mimes'      => 'Gambar harus berformat jpg, jpeg, png, atau webp.',
            'gambar.max'        => 'Ukuran gambar maksimal 2 MB.',
        ];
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
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('gambar')) {
            $dir = public_path('gambar-pelatihan');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move($dir, $namaFile);
            $data['gambar'] = $namaFile;
        }

        Pelatihan::create($data);

        return redirect()->route('admin.pelatihan.index')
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
        $data = $request->validate($this->rules(), $this->messages());

        if ($request->hasFile('gambar')) {
            if ($pelatihan->gambar) {
                $fileLama = public_path('gambar-pelatihan/' . basename($pelatihan->gambar));
                if (file_exists($fileLama)) {
                    @unlink($fileLama);
                }
            }

            $dir = public_path('gambar-pelatihan');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $file = $request->file('gambar');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move($dir, $namaFile);
            $data['gambar'] = $namaFile;
        }

        $pelatihan->update($data);

        return redirect()->route('admin.pelatihan.index')
            ->with('success', 'Data pelatihan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pelatihan = Pelatihan::findOrFail($id);

        if ($pelatihan->gambar) {
            $fileLama = public_path('gambar-pelatihan/' . basename($pelatihan->gambar));
            if (file_exists($fileLama)) {
                @unlink($fileLama);
            }
        }

        $pelatihan->delete();

        return redirect()->route('admin.pelatihan.index')
            ->with('success', 'Data pelatihan berhasil dihapus.');
    }

    public function exportPdf()
    {
        $pelatihans = Pelatihan::orderBy('waktu', 'desc')->get();
        $pdf = Pdf::loadView('admin.pelatihan.pdf', compact('pelatihans'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-pelatihan-online.pdf');
    }
}