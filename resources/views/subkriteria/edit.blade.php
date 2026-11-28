@extends('layouts.app')

@section('title', 'Edit Subkriteria')

@section('content')

<div class="content-card">
    <h5 class="fw-bold mb-4">Edit Subkriteria</h5>

    <form action="{{ route('subkriteria.update', $subkriterium->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Pilih Kriteria</label>
            <select name="kriteria_id" class="form-select" required>
                @foreach($kriteria as $item)
                    <option value="{{ $item->id }}"
                        {{ old('kriteria_id', $subkriterium->kriteria_id) == $item->id ? 'selected' : '' }}>
                        {{ $item->kode }} - {{ $item->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Nilai</label>
            <select name="nilai" class="form-select" required>
                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}"
                        {{ old('nilai', $subkriterium->nilai) == $i ? 'selected' : '' }}>
                        {{ $i }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan Subkriteria</label>
            <textarea name="keterangan" class="form-control" rows="3" required>{{ old('keterangan', $subkriterium->keterangan) }}</textarea>
        </div>

        <button class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Simpan Perubahan
        </button>

        <a href="{{ route('subkriteria.index') }}" class="btn btn-light">Kembali</a>
    </form>
</div>

@endsection
