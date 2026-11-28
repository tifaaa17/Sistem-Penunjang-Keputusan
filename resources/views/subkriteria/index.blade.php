
@extends('layouts.app')

@section('title', 'Data Subkriteria')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Subkriteria</h4>
            <p class="text-muted mb-0">Kelola nilai dan keterangan setiap kriteria.</p>
        </div>

        <a href="{{ route('subkriteria.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Subkriteria
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="content-card mb-4">
        <form method="GET" action="{{ route('subkriteria.index') }}">
            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Cari Keterangan</label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari subkriteria..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Kriteria</label>
                    <select name="kriteria_id" class="form-select">
                        <option value="">Semua Kriteria</option>
                        @foreach($kriteria as $item)
                            <option value="{{ $item->id }}"
                                {{ request('kriteria_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->kode }} - {{ $item->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-semibold">Urutkan Nilai</label>
                    <select name="sort" class="form-select">
                        <option value="nilai_asc" {{ $sort == 'nilai_asc' ? 'selected' : '' }}>Nilai 1–5</option>
                        <option value="nilai_desc" {{ $sort == 'nilai_desc' ? 'selected' : '' }}>Nilai 5–1</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-primary flex-fill">
                        <i class="bi bi-funnel"></i> Filter
                    </button>
                    <a href="{{ route('subkriteria.index') }}" class="btn btn-light">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </div>
        </form>
    </div>

    <div class="content-card">

        <h5 class="fw-bold mb-3">Daftar Subkriteria</h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Nilai</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($subkriteria as $index => $item)
                        <tr>
                            <td>{{ $subkriteria->firstItem() + $index }}</td>
                            <td>{{ $item->kriteria->kode ?? '-' }}</td>
                            <td>{{ $item->kriteria->nama ?? '-' }}</td>
                            <td>
                                <span class="badge bg-primary">{{ $item->nilai }}</span>
                            </td>
                            <td>{{ $item->keterangan }}</td>
                            <td class="text-center">
                                <a href="{{ route('subkriteria.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('subkriteria.destroy', $item->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus subkriteria ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada data subkriteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $subkriteria->links() }}

    </div>

</div>

@endsection