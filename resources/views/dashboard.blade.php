@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
    .dashboard-header {
        background: linear-gradient(120deg, #173b70, #2878c7);
        color: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .stat-card {
        border: none;
        border-radius: 14px;
        padding: 20px;
        color: white;
        min-height: 135px;
        transition: 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-4px);
    }

    .stat-blue {
        background: linear-gradient(135deg, #2563a6, #398bd8);
    }

    .stat-purple {
        background: linear-gradient(135deg, #6653a5, #9581d5);
    }

    .stat-green {
        background: linear-gradient(135deg, #16866b, #35b994);
    }

    .stat-orange {
        background: linear-gradient(135deg, #d17b29, #f0aa50);
    }

    .stat-card h2 {
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 0;
    }

    .stat-card p {
        margin-bottom: 8px;
        opacity: 0.9;
    }

    .dashboard-table {
        border-radius: 14px;
        overflow: hidden;
        border: none;
    }

    .dashboard-table .card-header {
        background: #eaf2fb;
        border-bottom: 1px solid #dce7f3;
        padding: 18px 20px;
    }

    .table thead th {
        background: #244d7c;
        color: white;
        font-weight: 600;
        border: none;
        padding: 13px;
    }

    .table tbody td {
        padding: 12px;
        vertical-align: middle;
    }
</style>

<div class="dashboard-header shadow-sm">
    <h3 class="fw-bold mb-2">Dashboard</h3>
    <p class="mb-0">
        Selamat datang di Sistem Pendukung Keputusan
        Kesiapan Kenaikan Kelas Murid SLB Triasih.
    </p>
</div>

<div class="row g-3">

    <div class="col-md-3 col-sm-6">
        <div class="card stat-card stat-blue shadow-sm">
            <p>Jumlah Murid</p>
            <h2>{{ $jumlahMurid }}</h2>
            <small>Data murid terdaftar</small>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card stat-card stat-purple shadow-sm">
            <p>Jumlah Kriteria</p>
            <h2>{{ $jumlahKriteria }}</h2>
            <small>Kriteria penilaian</small>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card stat-card stat-green shadow-sm">
            <p>Data Penilaian</p>
            <h2>{{ $jumlahPenilaian }}</h2>
            <small>Data penilaian murid</small>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card stat-card stat-orange shadow-sm">
            <p>Hasil Perhitungan</p>
            <h2>{{ $jumlahHasil }}</h2>
            <small>Hasil perhitungan SAW</small>
        </div>
    </div>

</div>

<div class="card dashboard-table shadow-sm mt-4">

    <div class="card-header">
        <h5 class="fw-bold mb-1">Hasil Perhitungan Terbaru</h5>
        <small class="text-muted">
            Ringkasan hasil perangkingan kesiapan murid
        </small>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">

                <thead>
                    <tr>
                        <th>Ranking</th>
                        <th>Nama Murid</th>
                        <th>Nilai Akhir</th>
                        <th>Kategori</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($hasilTerbaru as $hasil)
                    <tr>
                        <td>
                            <span class="badge bg-primary rounded-pill px-3">
                                {{ $hasil->ranking }}
                            </span>
                        </td>

                        <td class="fw-semibold">
                            {{ $hasil->murid->nama }}
                        </td>

                        <td>
                            {{ number_format($hasil->nilai_akhir, 4) }}
                        </td>

                        <td>
                            @if($hasil->kategori == 'Siap')
                                <span class="badge bg-success">Siap</span>
                            @elseif($hasil->kategori == 'Cukup Siap')
                                <span class="badge bg-warning text-dark">Cukup Siap</span>
                            @else
                                <span class="badge bg-danger">Belum Siap</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Belum ada hasil perhitungan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</div>

@endsection