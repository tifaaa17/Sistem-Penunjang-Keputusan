@php
    $nilaiTersimpan = isset($penilaian) ? $penilaian : collect();
@endphp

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

@if(!isset($muridEdit))
    <div class="mb-4">
        <label class="form-label fw-semibold">Pilih Murid</label>
        <select name="murid_id" class="form-select" required>
            <option value="">-- Pilih Murid --</option>
            @foreach($murid as $item)
                <option value="{{ $item->id }}"
                    {{ old('murid_id') == $item->id ? 'selected' : '' }}>
                    {{ $item->nis }} - {{ $item->nama }}
                </option>
            @endforeach
        </select>
    </div>
@else
    <div class="alert alert-primary">
        <strong>{{ $muridEdit->nama }}</strong>
        <br>
        NIS: {{ $muridEdit->nis }} | Kelas: {{ $muridEdit->kelas ?? '-' }}
    </div>
@endif

<h5 class="fw-bold mb-3">Penilaian Berdasarkan Kriteria</h5>

@foreach($kriteria as $item)
    <div class="card border mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <span class="badge bg-primary">{{ $item->kode }}</span>
                    <strong class="ms-2">{{ $item->nama }}</strong>
                </div>
                <small class="text-muted">
                    Bobot: {{ number_format($item->bobot, 2) }}
                </small>
            </div>

            <label class="form-label fw-semibold">Pilih nilai</label>
            <select name="nilai[{{ $item->id }}]" class="form-select" required>
                <option value="">-- Pilih nilai 1–5 --</option>

                @foreach($item->subkriteria->sortBy('nilai') as $sub)
                    @php
                        $nilaiLama = old(
                            'nilai.' . $item->id,
                            $nilaiTersimpan->get($item->id)
                        );
                    @endphp
                    <option value="{{ $sub->nilai }}"
                        {{ (string)$nilaiLama === (string)$sub->nilai ? 'selected' : '' }}>
                        {{ $sub->nilai }} - {{ $sub->keterangan }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
@endforeach

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('penilaian.index') }}" class="btn btn-light border">
        Batal
    </a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i> Simpan Penilaian
    </button>
</div>