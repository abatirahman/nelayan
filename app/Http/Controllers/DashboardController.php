<?php

namespace App\Http\Controllers;

use App\Models\Desa;
use App\Models\Distribusi;
use App\Models\JenisBantuan;
use App\Models\Kelompok;

class DashboardController extends Controller
{
    public function index()
    {
        // Super Admin memiliki dashboard sendiri yang terpisah.
        if (auth()->user()?->isSuperAdmin()) {
            return redirect()->route('super-admin.dashboard');
        }

        $totalKelompok = Kelompok::count();
        $totalDesa = Desa::count();
        $totalDistribusi = Distribusi::count();
        $totalJenisBantuan = JenisBantuan::count();

        $recentKelompoks = Kelompok::with('desa')->latest()->take(5)->get();
        $recentDistribusis = Distribusi::with(['kelompok', 'jenisBantuan'])->latest('tanggal')->take(5)->get();

        // Statistik untuk grafik visualisasi
        $distribusiPerBantuan = JenisBantuan::withCount('distribusis')
            ->orderByDesc('distribusis_count')
            ->take(6)
            ->get();

        $chartBantuanLabels = $distribusiPerBantuan->pluck('nama_bantuan')->toArray();
        $chartBantuanValues = $distribusiPerBantuan->pluck('distribusis_count')->toArray();

        $kelompokPerKecamatan = Desa::join('kelompoks', 'desas.id', '=', 'kelompoks.desa_id')
            ->selectRaw('desas.kecamatan, count(kelompoks.id) as total')
            ->groupBy('desas.kecamatan')
            ->orderByDesc('total')
            ->take(6)
            ->pluck('total', 'kecamatan')
            ->toArray();

        $chartKecamatanLabels = array_keys($kelompokPerKecamatan);
        $chartKecamatanValues = array_values($kelompokPerKecamatan);

        return view('dashboard', compact(
            'totalKelompok',
            'totalDesa',
            'totalDistribusi',
            'totalJenisBantuan',
            'recentKelompoks',
            'recentDistribusis',
            'chartBantuanLabels',
            'chartBantuanValues',
            'chartKecamatanLabels',
            'chartKecamatanValues'
        ));
    }
}
