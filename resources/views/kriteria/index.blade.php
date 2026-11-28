@extends('layouts.app')

@section('title', 'Data Kriteria')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Data Kriteria</h4>
        <p class="text-secondary mb-0">Kelola kriteria dan bobot penilaian SAW.</p>
    </div>
    <a href="{{ route('kriteria.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kriteria
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="content-card">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Kriteria</th>
                    <th>Atribut</th>
                    <th>Bobot</th>
                    <th>Subkriteria</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kriteria as $item)
                <tr>
                    <td class="fw-bold">{{ $item->kode }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>
                        <span class="badge {{ $item->atribut == 'benefit' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ ucfirst($item->atribut) }}
                        </span>
                    </td>
                    <td>{{ number_format($item->bobot, 2, ',', '.') }}</td>
                    <td>
                        <span class="badge bg-light text-dark">
                            {{ $item->subkriteria->count() }} indikator
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('kriteria.edit', $item->id) }}"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('kriteria.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kriteria ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-secondary">
                        Belum ada data kriteria.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 text-end">
        <strong>Total Bobot:</strong>
        {{ number_format($kriteria->sum('bobot'), 2, ',', '.') }}
    </div>
</div>
@endsection
