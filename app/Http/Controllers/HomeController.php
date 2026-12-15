<?php

namespace App\Http\Controllers;

use App\Models\Pelatihan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $total = Pelatihan::count();
        $totalMentor = Pelatihan::distinct()->count('mentor');
        $totalPlatform = Pelatihan::distinct()->count('platform');

        return view('home', compact('total', 'totalMentor', 'totalPlatform'));
    }

    public function profile()
    {
        return view('profile');
    }

    public function about()
    {
        return view('about');
    }

    public function jadwal()
    {
        $jadwals = Pelatihan::orderBy('waktu', 'asc')->get();

        return view('jadwal', compact('jadwals'));
    }

    public function katalog(Request $request)
    {
        $q = $request->query('q');
        $platform = $request->query('platform');

        $pelatihans = Pelatihan::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('tema', 'like', "%{$q}%")
                      ->orWhere('mentor', 'like', "%{$q}%")
                      ->orWhere('platform', 'like', "%{$q}%");
                });
            })
            ->when($platform, fn ($query) => $query->where('platform', $platform))
            ->orderBy('waktu', 'asc')
            ->paginate(6)
            ->withQueryString();

        $daftarPlatform = Pelatihan::select('platform')->distinct()->orderBy('platform')->pluck('platform');

        return view('katalog', compact('pelatihans', 'daftarPlatform', 'q', 'platform'));
    }

    public function detail($id)
    {
        $pelatihan = Pelatihan::findOrFail($id);

        return view('detail', compact('pelatihan'));
    }
}