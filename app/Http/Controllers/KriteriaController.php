<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriteria = Kriteria::with('subkriteria')
            ->orderBy('kode')
            ->get();

        return view('kriteria.index', compact('kriteria'));
    }

    public function create()
    {
        return view('kriteria.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:10|unique:kriteria,kode',
            'nama' => 'required|string|max:255',
            'atribut' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:1',
            'subkriteria' => 'required|array|size:5',
            'subkriteria.*' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($data) {
            $kriteria = Kriteria::create([
                'kode' => $data['kode'],
                'nama' => $data['nama'],
                'atribut' => $data['atribut'],
                'bobot' => $data['bobot'],
            ]);

            foreach ($data['subkriteria'] as $nilai => $keterangan) {
                $kriteria->subkriteria()->create([
                    'nilai' => $nilai + 1,
                    'keterangan' => $keterangan,
                ]);
            }
        });

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriterium)
    {
        $kriterium->load('subkriteria');

        return view('kriteria.edit', [
            'kriteria' => $kriterium,
        ]);
    }

    public function update(Request $request, Kriteria $kriterium)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:10|unique:kriteria,kode,' . $kriterium->id,
            'nama' => 'required|string|max:255',
            'atribut' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:1',
            'subkriteria' => 'required|array|size:5',
            'subkriteria.*' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($data, $kriterium) {
            $kriterium->update([
                'kode' => $data['kode'],
                'nama' => $data['nama'],
                'atribut' => $data['atribut'],
                'bobot' => $data['bobot'],
            ]);

            foreach ($data['subkriteria'] as $index => $keterangan) {
                $kriterium->subkriteria()->updateOrCreate(
                    ['nilai' => $index + 1],
                    ['keterangan' => $keterangan]
                );
            }
        });

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriterium)
    {
        if ($kriterium->penilaian()->exists()) {
            return redirect()->route('kriteria.index')
                ->with('error', 'Kriteria tidak dapat dihapus karena sudah digunakan dalam penilaian.');
        }

        $kriterium->delete();

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil dihapus.');
    }
}
