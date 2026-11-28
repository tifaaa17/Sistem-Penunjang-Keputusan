@extends('layouts.app')

@section('title', 'Data Penilaian')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Penilaian Murid</h4>
            <p class="text-muted mb-0">Kelola nilai setiap murid berdasarkan kriteria SAW.</p>
        </div>
        <a href="{{ route('penilaian.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Penilaian
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card content-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIS</th>
                            <th>Nama Murid</th>
                            <th>Kelas</th>
                            <th>Progres Penilaian</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($murid as $index => $item)
                            @php
                                $jumlahNilai = $item->penilaian->count();
                                $selesai = $jumlahKriteria > 0 && $jumlahNilai >= $jumlahKriteria;
                            @endphp
                            <tr>
                                <td>{{ $murid->firstItem() + $index }}</td>
                                <td>{{ $item->nis }}</td>
                                <td class="fw-semibold">{{ $item->nama }}</td>
                                <td>{{ $item->kelas ?? '-' }}</td>
                                <td>{{ $jumlahNilai }} / {{ $jumlahKriteria }} kriteria</td>
                                <td>
                                    @if($selesai)
                                        <span class="badge bg-success">Lengkap</span>
                                    @elseif($jumlahNilai > 0)
                                        <span class="badge bg-warning text-dark">Belum Lengkap</span>
                                    @else
                                        <span class="badge bg-secondary">Belum Dinilai</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($jumlahNilai > 0)
                                        <a href="{{ route('penilaian.edit', $item->id) }}"
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                    @else
                                        <a href="{{ route('penilaian.create') }}"
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-plus-lg"></i> Nilai
                                        </a>
                                    @endif

                                    @if($jumlahNilai > 0)
                                        <form action="{{ route('penilaian.destroy', $item->id) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Hapus seluruh penilaian murid ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data murid.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $murid->links() }}
        </div>
    </div>
</div>
@endsection