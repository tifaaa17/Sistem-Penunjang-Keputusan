@extends('layouts.app')

@section('title', 'Edit Kriteria')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-1">Edit Kriteria</h4>
    <p class="text-secondary mb-0">Perbarui kriteria dan indikator penilaian.</p>
</div>

<form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST">
    @csrf
    @method('PUT')
    @include('kriteria.form')
</form>
@endsection
