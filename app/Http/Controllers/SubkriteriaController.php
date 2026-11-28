<?php

namespace App\Http\Controllers;

use App\Models\Subkriteria;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class SubkriteriaController extends Controller
{
    public function index(Request $request)
    {
        $query = Subkriteria::with('kriteria');

        if ($request->search) {
            $query->where('keterangan', 'like', '%' . $request->search . '%');
        }

        if ($request->kriteria_id) {
            $query->where('kriteria_id', $request->kriteria_id);
        }

        $sort = $request->sort ?? 'nilai_asc';

        if ($sort === 'nilai_desc') {
            $query->orderBy('nilai', 'desc');
        } else {
            $query->orderBy('nilai', 'asc');
        }

        $subkriteria = $query->paginate(10)->withQueryString();
        $kriteria = Kriteria::orderBy('kode')->get();

        return view('subkriteria.index', compact(
            'subkriteria',
            'kriteria',
            'sort'
        ));
    }

    public function create()
    {
        $kriteria = Kriteria::orderBy('kode')->get();

        return view('subkriteria.create', compact('kriteria'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kriteria_id' => 'required|exists:kriteria,id',
            'nilai' => 'required|integer|min:1|max:5',
            'keterangan' => 'required|string|max:255',
        ]);

        Subkriteria::create($request->only([
            'kriteria_id',
            'nilai',
            'keterangan'
        ]));

        return redirect()->route('subkriteria.index')
            ->with('success', 'Subkriteria berhasil ditambahkan.');
    }

    public function edit(Subkriteria $subkriterium)
    {
        $kriteria = Kriteria::orderBy('kode')->get();

        return view('subkriteria.edit', compact(
            'subkriterium',
            'kriteria'
        ));
    }

    public function update(Request $request, Subkriteria $subkriterium)
    {
        $request->validate([
            'kriteria_id' => 'required|exists:kriteria,id',
            'nilai' => 'required|integer|min:1|max:5',
            'keterangan' => 'required|string|max:255',
        ]);

        $subkriterium->update($request->only([
            'kriteria_id',
            'nilai',
            'keterangan'
        ]));

        return redirect()->route('subkriteria.index')
            ->with('success', 'Subkriteria berhasil diperbarui.');
    }

    public function destroy(Subkriteria $subkriterium)
    {
        $subkriterium->delete();

        return redirect()->route('subkriteria.index')
            ->with('success', 'Subkriteria berhasil dihapus.');
    }
}
