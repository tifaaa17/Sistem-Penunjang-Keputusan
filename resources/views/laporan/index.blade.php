@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Laporan Hasil Perhitungan</h4>
        <p class="text-muted mb-0">
            Lihat, cetak, dan unduh laporan hasil metode SAW.
        </p>
    </div>

    @if($hasil->isEmpty())
        <div class="alert alert-warning">
            Belum ada hasil perhitungan. Silakan lakukan proses SAW terlebih dahulu.
        </div>
    @else
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card content-card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Murid</div>
                        <h3 class="fw-bold">{{ $hasil->count() }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card content-card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Kategori Siap</div>
                        <h3 class="fw-bold text-success">
                            {{ $hasil->where('kategori', 'Siap')->count() }}
                        </h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card content-card h-100">
                    <div class="card-body">
                        <div class="text-muted small">Kategori Cukup Siap</div>
                        <h3 class="fw-bold text-warning">
                            {{ $hasil->where('kategori', 'Cukup Siap')->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card content-card">
            <div class="card-body">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h5 class="fw-bold mb-0">Daftar Hasil Perangkingan</h5>

                    <div class="d-flex gap-2">
                        <a href="{{ route('laporan.export') }}" class="btn btn-success btn-sm">
                            <i class="bi bi-file-earmark-spreadsheet me-1"></i>
                            Export CSV
                        </a>

                        <a href="{{ route('laporan.cetak') }}"
                           target="_blank" class="btn btn-primary btn-sm">
                            <i class="bi bi-printer me-1"></i>
                            Cetak / PDF
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Ranking</th>
                                <th>NIS</th>
                                <th>Nama Murid</th>
                                <th>Kelas</th>
                                <th>Nilai Akhir</th>
                                <th>Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($hasil as $item)
                                <tr>
                                    <td>{{ $item->ranking }}</td>
                                    <td>{{ $item->murid->nis }}</td>
                                    <td class="fw-semibold">{{ $item->murid->nama }}</td>
                                    <td>{{ $item->murid->kelas ?? '-' }}</td>
                                    <td>{{ number_format($item->nilai_akhir, 4) }}</td>
                                    <td>
                                        @if($item->kategori === 'Siap')
                                            <span class="badge bg-success">Siap</span>
                                        @elseif($item->kategori === 'Cukup Siap')
                                            <span class="badge bg-warning text-dark">Cukup Siap</span>
                                        @else
                                            <span class="badge bg-danger">Belum Siap</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <p class="text-muted small mb-0">
                    Data laporan mengikuti hasil perhitungan SAW terakhir.
                </p>
            </div>
        </div>
    @endif
</div>
@endsection