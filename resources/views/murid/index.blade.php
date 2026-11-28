@extends('layouts.app')

@section('title', 'Data Murid')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Murid</h4>
            <p class="text-muted mb-0">
                Kelola data murid SLB Triasih.
            </p>
        </div>

        <a href="{{ route('murid.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Murid
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="content-card mb-4">
        <form action="{{ route('murid.index') }}" method="GET">

            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Cari Murid</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Masukkan nama atau NIS..."
                           value="{{ $search }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Kelas</label>
                    <select name="kelas" class="form-select">
                        <option value="">Semua Kelas</option>
                        @foreach($daftarKelas as $itemKelas)
                            <option value="{{ $itemKelas }}"
                                {{ $kelas == $itemKelas ? 'selected' : '' }}>
                                {{ $itemKelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="">Semua</option>
                        <option value="Laki-laki"
                            {{ $jenisKelamin == 'Laki-laki' ? 'selected' : '' }}>
                            Laki-laki
                        </option>
                        <option value="Perempuan"
                            {{ $jenisKelamin == 'Perempuan' ? 'selected' : '' }}>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label fw-semibold">Urutkan</label>
                    <select name="sort" class="form-select">
                        <option value="nama_asc" {{ $sort == 'nama_asc' ? 'selected' : '' }}>
                            Nama A-Z
                        </option>
                        <option value="nama_desc" {{ $sort == 'nama_desc' ? 'selected' : '' }}>
                            Nama Z-A
                        </option>
                        <option value="nis" {{ $sort == 'nis' ? 'selected' : '' }}>
                            NIS
                        </option>
                        <option value="kelas" {{ $sort == 'kelas' ? 'selected' : '' }}>
                            Kelas
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('murid.index') }}" class="btn btn-light">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </div>
        </form>
    </div>

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">Daftar Murid</h5>
                <small class="text-muted">
                    Total data ditemukan: {{ $murid->total() }} murid
                </small>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('murid.index') }}"
                   onclick="window.print(); return false;"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-printer"></i> Cetak
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="60">No.</th>
                        <th>NIS</th>
                        <th>Nama Murid</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas</th>
                        <th>Keterangan</th>
                        <th width="140" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($murid as $index => $item)
                        <tr>
                            <td>{{ $murid->firstItem() + $index }}</td>
                            <td>{{ $item->nis }}</td>
                            <td class="fw-semibold">{{ $item->nama }}</td>
                            <td>{{ $item->jenis_kelamin ?? '-' }}</td>
                            <td>{{ $item->kelas ?? '-' }}</td>
                            <td>{{ $item->keterangan ?? '-' }}</td>

                            <td class="text-center">
                                <a href="{{ route('murid.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning"
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('murid.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data murid ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Data murid tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">
                Menampilkan {{ $murid->firstItem() ?? 0 }}
                sampai {{ $murid->lastItem() ?? 0 }}
                dari {{ $murid->total() }} data
            </small>

            {{ $murid->links() }}
        </div>

    </div>

</div>

<style>
@media print {
    .sidebar, .topbar, nav, button, .btn, form,
    .pagination, .d-flex.justify-content-between.align-items-center.mb-4 {
        display: none !important;
    }

    .content-card {
        box-shadow: none !important;
        border: none !important;
    }

    body {
        background: white !important;
    }

    .main-content {
        margin: 0 !important;
        padding: 0 !important;
    }
}
</style>

@endsection
