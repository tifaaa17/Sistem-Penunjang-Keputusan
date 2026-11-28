@extends('layouts.app')

@section('title', 'Perhitungan SAW')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Perhitungan Metode SAW</h4>
            <p class="text-muted mb-0">
                Hasil perhitungan kesiapan kenaikan kelas murid.
            </p>
        </div>

        <form action="{{ route('perhitungan.proses') }}" method="POST"
              onsubmit="return confirm('Lakukan perhitungan SAW sekarang?')">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-calculator me-1"></i>
                Proses Perhitungan
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card content-card h-100">
                <div class="card-body">
                    <div class="text-muted small">Jumlah Murid Terhitung</div>
                    <h3 class="fw-bold mb-0">{{ $hasil->count() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card content-card h-100">
                <div class="card-body">
                    <div class="text-muted small">Murid dengan Kategori Siap</div>
                    <h3 class="fw-bold text-success mb-0">
                        {{ $hasil->where('kategori', 'Siap')->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card content-card h-100">
                <div class="card-body">
                    <div class="text-muted small">Murid dengan Kategori Belum Siap</div>
                    <h3 class="fw-bold text-danger mb-0">
                        {{ $hasil->where('kategori', 'Belum Siap')->count() }}
                    </h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card content-card mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Hasil Perangkingan</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Ranking</th>
                            <th>NIS</th>
                            <th>Nama Murid</th>
                            <th>Kelas</th>
                            <th>Nilai Akhir</th>
                            <th>Kategori Kesiapan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($hasil as $item)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $item->ranking }}
                                    </span>
                                </td>
                                <td>{{ $item->murid->nis }}</td>
                                <td class="fw-semibold">
                                    {{ $item->murid->nama }}
                                </td>
                                <td>{{ $item->murid->kelas ?? '-' }}</td>
                                <td class="fw-bold">
                                    {{ number_format($item->nilai_akhir, 4) }}
                                </td>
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
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="bi bi-calculator fs-2 d-block mb-2"></i>
                                    Belum ada hasil perhitungan.
                                    <br>
                                    Klik tombol Proses Perhitungan untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card content-card">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Keterangan Kategori Kesiapan</h5>

            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Rentang Nilai</th>
                            <th>Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>0,80 – 1,00</td>
                            <td><span class="badge bg-success">Siap</span></td>
                        </tr>
                        <tr>
                            <td>0,60 – 0,79</td>
                            <td><span class="badge bg-warning text-dark">Cukup Siap</span></td>
                        </tr>
                        <tr>
                            <td>0,00 – 0,59</td>
                            <td><span class="badge bg-danger">Belum Siap</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection