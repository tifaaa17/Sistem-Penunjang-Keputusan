<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\HasilPerhitungan;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'jumlahMurid' => Murid::count(),
            'jumlahKriteria' => Kriteria::count(),
            'jumlahPenilaian' => Penilaian::count(),
            'jumlahHasil' => HasilPerhitungan::count(),
            'hasilTerbaru' => HasilPerhitungan::with('murid')
                ->orderBy('ranking')
                ->limit(5)
                ->get(),
        ]);
    }
}
