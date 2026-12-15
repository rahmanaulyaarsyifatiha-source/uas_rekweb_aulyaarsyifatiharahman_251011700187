<?php

namespace App\Http\Controllers;

use App\Models\Tanaman;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman depan publik dengan koleksi tanaman kebun.
     */
    public function index(): View
    {
        $tanaman = Tanaman::query()
            ->latest('id_tanaman')
            ->get();

        $countsPerJenis = Tanaman::query()
            ->selectRaw('jenis, COUNT(*) as total')
            ->groupBy('jenis')
            ->pluck('total', 'jenis');

        return view('home.index', [
            'tanaman' => $tanaman,
            'countsPerJenis' => $countsPerJenis,
            'jenisList' => Tanaman::JENIS,
            'totalTanaman' => $tanaman->count(),
            'totalJenisAktif' => $countsPerJenis->count(),
        ]);
    }

    /**
     * Tampilkan halaman detail satu tanaman untuk pengunjung publik.
     */
    public function show(Tanaman $tanaman): View
    {
        $lainnya = Tanaman::query()
            ->where('id_tanaman', '!=', $tanaman->id_tanaman)
            ->latest('id_tanaman')
            ->take(3)
            ->get();

        return view('home.show', compact('tanaman', 'lainnya'));
    }
}
