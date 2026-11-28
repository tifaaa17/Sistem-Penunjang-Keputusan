
@extends('layouts.app')

@section('title', 'Tambah Kriteria')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Tambah Kriteria</h4>
    <p class="text-secondary mb-0">Masukkan kriteria, bobot, dan indikator penilaian.</p>
</div>

<form action="{{ route('kriteria.store') }}" method="POST">
    @csrf
    @include('kriteria.form')
</form>
@endsection