<?php

namespace App\Http\Controllers;

use App\Models\Murid;
use Illuminate\Http\Request;

class MuridController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $sort = $request->sort ?? 'nama_asc';
        $kelas = $request->kelas;
        $jenisKelamin = $request->jenis_kelamin;

        $query = Murid::query();

        // Pencarian nama dan NIS
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        // Filter kelas
        if ($kelas) {
            $query->where('kelas', $kelas);
        }

        // Filter jenis kelamin
        if ($jenisKelamin) {
            $query->where('jenis_kelamin', $jenisKelamin);
        }

        // Pengurutan data
        switch ($sort) {
            case 'nama_desc':
                $query->orderBy('nama', 'desc');
                break;

            case 'nis':
                $query->orderBy('nis', 'asc');
                break;

            case 'kelas':
                $query->orderBy('kelas', 'asc')
                      ->orderBy('nama', 'asc');
                break;

            default:
                $query->orderBy('nama', 'asc');
                break;
        }

        $murid = $query->paginate(10)->withQueryString();

        $daftarKelas = Murid::whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');

        return view('murid.index', compact(
            'murid',
            'search',
            'sort',
            'kelas',
            'jenisKelamin',
            'daftarKelas'
        ));
    }

    public function create()
    {
        return view('murid.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|string|max:50|unique:murid,nis',
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'kelas' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        Murid::create($request->only([
            'nis',
            'nama',
            'jenis_kelamin',
            'kelas',
            'keterangan'
        ]));

        return redirect()->route('murid.index')
            ->with('success', 'Data murid berhasil ditambahkan.');
    }

    public function edit(Murid $murid)
    {
        return view('murid.edit', compact('murid'));
    }

    public function update(Request $request, Murid $murid)
    {
        $request->validate([
            'nis' => 'required|string|max:50|unique:murid,nis,' . $murid->id,
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'kelas' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $murid->update($request->only([
            'nis',
            'nama',
            'jenis_kelamin',
            'kelas',
            'keterangan'
        ]));

        return redirect()->route('murid.index')
            ->with('success', 'Data murid berhasil diperbarui.');
    }

    public function destroy(Murid $murid)
    {
        if ($murid->penilaian()->exists() || $murid->hasilPerhitungan()->exists()) {
            return redirect()->route('murid.index')
                ->with('error', 'Data murid tidak dapat dihapus karena sudah memiliki penilaian atau hasil perhitungan.');
        }

        $murid->delete();

        return redirect()->route('murid.index')
            ->with('success', 'Data murid berhasil dihapus.');
    }
}
