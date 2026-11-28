<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\HasilPerhitungan;
use Illuminate\Support\Facades\DB;

class PerhitunganController extends Controller
{
    public function index()
    {
        $hasil = HasilPerhitungan::with('murid')
            ->orderBy('ranking')
            ->get();

        return view('perhitungan.index', compact('hasil'));
    }

    public function proses()
    {
        $kriteria = Kriteria::orderBy('kode')->get();

        if ($kriteria->isEmpty()) {
            return back()->with('error', 'Data kriteria belum tersedia.');
        }

        $totalBobot = (float) $kriteria->sum('bobot');

        if (abs($totalBobot - 1) > 0.001) {
            return back()->with(
                'error',
                'Total bobot kriteria harus 1,00. Periksa kembali data kriteria.'
            );
        }

        $semuaMurid = Murid::with('penilaian')->get();

        // Hanya murid dengan penilaian lengkap yang dihitung.
        $muridLengkap = $semuaMurid->filter(function ($murid) use ($kriteria) {
            $nilai = $murid->penilaian->keyBy('kriteria_id');

            foreach ($kriteria as $item) {
                if (!$nilai->has($item->id)) {
                    return false;
                }
            }

            return true;
        })->values();

        if ($muridLengkap->isEmpty()) {
            return back()->with(
                'error',
                'Belum ada murid dengan penilaian lengkap untuk seluruh kriteria.'
            );
        }

        // Mengambil nilai tertinggi dan terendah setiap kriteria.
        $batas = [];

        foreach ($kriteria as $item) {
            $daftarNilai = $muridLengkap->map(function ($murid) use ($item) {
                return (float) $murid->penilaian
                    ->firstWhere('kriteria_id', $item->id)->nilai;
            });

            $batas[$item->id] = [
                'max' => $daftarNilai->max(),
                'min' => $daftarNilai->min(),
            ];
        }

        $hasilPerhitungan = [];

        foreach ($muridLengkap as $murid) {
            $nilaiMurid = $murid->penilaian->keyBy('kriteria_id');
            $nilaiAkhir = 0;

            foreach ($kriteria as $item) {
                $nilai = (float) $nilaiMurid->get($item->id)->nilai;

                if ($item->atribut === 'benefit') {
                    $pembagi = $batas[$item->id]['max'];
                    $normalisasi = $pembagi > 0 ? $nilai / $pembagi : 0;
                } else {
                    $pembagi = $nilai;
                    $normalisasi = $pembagi > 0
                        ? $batas[$item->id]['min'] / $pembagi
                        : 0;
                }

                $nilaiAkhir += $normalisasi * (float) $item->bobot;
            }

            $hasilPerhitungan[] = [
                'murid_id' => $murid->id,
                'nilai_akhir' => round($nilaiAkhir, 4),
            ];
        }

        // Urutkan nilai tertinggi ke terendah.
        usort($hasilPerhitungan, function ($a, $b) {
            return $b['nilai_akhir'] <=> $a['nilai_akhir'];
        });

        DB::transaction(function () use ($hasilPerhitungan) {
            // Hapus hasil sebelumnya agar peringkat selalu diperbarui.
            HasilPerhitungan::query()->delete();

            foreach ($hasilPerhitungan as $index => $item) {
                $nilai = $item['nilai_akhir'];

                if ($nilai >= 0.80) {
                    $kategori = 'Siap';
                } elseif ($nilai >= 0.60) {
                    $kategori = 'Cukup Siap';
                } else {
                    $kategori = 'Belum Siap';
                }

                HasilPerhitungan::create([
                    'murid_id' => $item['murid_id'],
                    'nilai_akhir' => $nilai,
                    'ranking' => $index + 1,
                    'kategori' => $kategori,
                ]);
            }
        });

        return redirect()->route('perhitungan.index')
            ->with('success', 'Perhitungan SAW berhasil dilakukan.');
    }
}