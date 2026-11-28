@extends('layouts.app')

@section('title', 'Tambah Penilaian')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Tambah Penilaian Murid</h4>
        <p class="text-muted mb-0">Isi nilai murid untuk setiap kriteria.</p>
    </div>

    <div class="card content-card">
        <div class="card-body p-4">
            <form action="{{ route('penilaian.store') }}" method="POST">
                @csrf
                @include('penilaian.form')
            </form>
        </div>
    </div>
</div>
@endsection