<?php

namespace App\Http\Controllers;

use App\Models\HasilPerhitungan;

class LaporanController extends Controller
{
    public function index()
    {
        $hasil = HasilPerhitungan::with('murid')
            ->orderBy('ranking')
            ->get();

        return view('laporan.index', compact('hasil'));
    }

    public function cetak()
    {
        $hasil = HasilPerhitungan::with('murid')
            ->orderBy('ranking')
            ->get();

        return view('laporan.cetak', compact('hasil'));
    }

    public function exportCsv()
    {
        $hasil = HasilPerhitungan::with('murid')
            ->orderBy('ranking')
            ->get();

        $namaFile = 'laporan-hasil-saw-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($hasil) {
            $output = fopen('php://output', 'w');

            // BOM agar karakter terbaca dengan baik di Excel.
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'Ranking',
                'NIS',
                'Nama Murid',
                'Kelas',
                'Nilai Akhir',
                'Kategori Kesiapan'
            ], ';');

            foreach ($hasil as $item) {
                fputcsv($output, [
                    $item->ranking,
                    $item->murid->nis,
                    $item->murid->nama,
                    $item->murid->kelas ?? '-',
                    number_format($item->nilai_akhir, 4, '.', ''),
                    $item->kategori
                ], ';');
            }

            fclose($output);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}