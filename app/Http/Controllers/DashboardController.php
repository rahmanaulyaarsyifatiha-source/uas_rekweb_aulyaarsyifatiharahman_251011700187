<?php

namespace App\Http\Controllers;

use App\Models\Tanaman;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan ringkasan data tanaman untuk halaman dashboard admin.
     */
    public function index(): View
    {
        $totalTanaman = Tanaman::count();

        $countsPerJenis = Tanaman::query()
            ->selectRaw('jenis, COUNT(*) as total')
            ->groupBy('jenis')
            ->pluck('total', 'jenis');

        $terbaru = Tanaman::query()
            ->latest('id_tanaman')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalTanaman' => $totalTanaman,
            'countsPerJenis' => $countsPerJenis,
            'jenisList' => Tanaman::JENIS,
            'terbaru' => $terbaru,
        ]);
    }
}
