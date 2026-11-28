
@extends('layouts.app')

@section('title', 'Tambah Murid')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold">Tambah Data Murid</h4>
    <p class="text-secondary">Masukkan informasi murid dengan benar.</p>
</div>

<div class="content-card">
    <form action="{{ route('murid.store') }}" method="POST">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">NIS</label>
                <input type="text" name="nis" class="form-control"
                       value="{{ old('nis') }}" required>
                @error('nis') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Nama Murid</label>
                <input type="text" name="nama" class="form-control"
                       value="{{ old('nama') }}" required>
                @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="">Pilih jenis kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Kelas</label>
                <input type="text" name="kelas" class="form-control"
                       value="{{ old('kelas') }}" placeholder="Contoh: Kelas 1">
            </div>

            <div class="col-12">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control"
                          rows="3">{{ old('keterangan') }}</textarea>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan
            </button>
            <a href="{{ route('murid.index') }}" class="btn btn-light border">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection