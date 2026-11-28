@php
    $sub = isset($kriteria)
        ? $kriteria->subkriteria->keyBy('nilai')
        : collect();

    $indikator = [
        1 => 'Belum menunjukkan kemampuan',
        2 => 'Mulai menunjukkan kemampuan dengan banyak bantuan',
        3 => 'Mampu dengan pendampingan',
        4 => 'Mampu dengan sedikit bantuan',
        5 => 'Mampu secara mandiri atau dengan baik',
    ];
@endphp

<div class="content-card">
    <div class="mb-3">
        <label class="form-label fw-semibold">Kode Kriteria</label>
        <input type="text" name="kode"
            class="form-control @error('kode') is-invalid @enderror"
            value="{{ old('kode', $kriteria->kode ?? '') }}"
            placeholder="Contoh: C1" required>
        @error('kode')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Nama Kriteria</label>
        <input type="text" name="nama"
            class="form-control @error('nama') is-invalid @enderror"
            value="{{ old('nama', $kriteria->nama ?? '') }}"
            placeholder="Masukkan nama kriteria" required>
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Atribut</label>
            <select name="atribut" class="form-select" required>
                <option value="">Pilih atribut</option>
                <option value="benefit" @selected(old('atribut', $kriteria->atribut ?? '') == 'benefit')>Benefit</option>
                <option value="cost" @selected(old('atribut', $kriteria->atribut ?? '') == 'cost')>Cost</option>
            </select>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Bobot</label>
            <input type="number" name="bobot" step="0.01" min="0" max="1"
                class="form-control @error('bobot') is-invalid @enderror"
                value="{{ old('bobot', $kriteria->bobot ?? '') }}"
                placeholder="Contoh: 0.30" required>
            @error('bobot')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <hr class="my-4">

    <h6 class="fw-bold mb-1">Subkriteria Penilaian</h6>
    <p class="text-secondary small mb-3">
        Masukkan indikator penilaian untuk skala nilai 1 sampai 5.
    </p>

    @for($nilai = 1; $nilai <= 5; $nilai++)
        <div class="mb-3">
            <label class="form-label fw-semibold">
                Nilai {{ $nilai }}
            </label>

            <textarea name="subkriteria[]" rows="2"
                class="form-control @error('subkriteria.'.$nilai-1) is-invalid @enderror"
                placeholder="{{ $indikator[$nilai] }}"
                required>{{ old('subkriteria.'.($nilai-1), optional($sub->get($nilai))->keterangan) }}</textarea>

            @error('subkriteria.'.($nilai-1))
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
    @endfor

    <div class="d-flex justify-content-end gap-2 mt-4">
        <a href="{{ route('kriteria.index') }}" class="btn btn-light">
            Batal
        </a>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Simpan Kriteria
        </button>
    </div>
</div>