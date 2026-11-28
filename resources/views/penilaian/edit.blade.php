@extends('layouts.app')

@section('title', 'Edit Penilaian')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Penilaian Murid</h4>
        <p class="text-muted mb-0">Perbarui nilai berdasarkan perkembangan murid.</p>
    </div>

    <div class="card content-card">
        <div class="card-body p-4">
            <form action="{{ route('penilaian.update', $murid->id) }}" method="POST">
                @csrf
                @method('PUT')

                @php
                    $muridEdit = $murid;
                @endphp

                @include('penilaian.form')
            </form>
        </div>
    </div>
</div>
@endsection