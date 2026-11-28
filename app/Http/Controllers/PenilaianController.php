<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenilaianController extends Controller
{
    public function index()
    {
        $murid = Murid::with('penilaian')
            ->orderBy('nama')
            ->paginate(10);

        $jumlahKriteria = Kriteria::count();

        return view('penilaian.index', compact('murid', 'jumlahKriteria'));
    }

    public function create()
    {
        $murid = Murid::orderBy('nama')->get();
        $kriteria = Kriteria::with('subkriteria')->orderBy('kode')->get();

        return view('penilaian.create', compact('murid', 'kriteria'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'murid_id' => 'required|exists:murid,id',
            'nilai' => 'required|array',
            'nilai.*' => 'required|integer|min:1|max:5',
        ]);

        $kriteria = Kriteria::all();

        if ($kriteria->isEmpty() || count($data['nilai']) !== $kriteria->count()) {
            return back()->withInput()
                ->withErrors(['nilai' => 'Pastikan seluruh kriteria sudah memiliki nilai.']);
        }

        DB::transaction(function () use ($data, $kriteria) {
            foreach ($kriteria as $item) {
                Penilaian::updateOrCreate(
                    [
                        'murid_id' => $data['murid_id'],
                        'kriteria_id' => $item->id,
                    ],
                    [
                        'nilai' => $data['nilai'][$item->id],
                    ]
                );
            }
        });

        return redirect()->route('penilaian.index')
            ->with('success', 'Penilaian murid berhasil disimpan.');
    }

    public function edit(Murid $murid)
    {
        $kriteria = Kriteria::with('subkriteria')->orderBy('kode')->get();

        $penilaian = Penilaian::where('murid_id', $murid->id)
            ->pluck('nilai', 'kriteria_id');

        return view('penilaian.edit', compact('murid', 'kriteria', 'penilaian'));
    }

    public function update(Request $request, Murid $murid)
    {
        $data = $request->validate([
            'nilai' => 'required|array',
            'nilai.*' => 'required|integer|min:1|max:5',
        ]);

        $kriteria = Kriteria::all();

        if ($kriteria->isEmpty() || count($data['nilai']) !== $kriteria->count()) {
            return back()->withInput()
                ->withErrors(['nilai' => 'Pastikan seluruh kriteria sudah memiliki nilai.']);
        }

        DB::transaction(function () use ($data, $kriteria, $murid) {
            foreach ($kriteria as $item) {
                Penilaian::updateOrCreate(
                    [
                        'murid_id' => $murid->id,
                        'kriteria_id' => $item->id,
                    ],
                    [
                        'nilai' => $data['nilai'][$item->id],
                    ]
                );
            }
        });

        return redirect()->route('penilaian.index')
            ->with('success', 'Penilaian murid berhasil diperbarui.');
    }

    public function destroy(Murid $murid)
    {
        Penilaian::where('murid_id', $murid->id)->delete();

        return redirect()->route('penilaian.index')
            ->with('success', 'Penilaian murid berhasil dihapus.');
    }
}