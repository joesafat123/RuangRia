@extends('layouts.app')
@section('title', $unit->name)
@section('content')
<a href="{{ route('units.index') }}" class="btn btn-sm btn-outline-secondary mb-3">&larr; Kembali</a>

<div class="card shadow-sm">
    <div class="card-body">
        <span class="badge bg-{{ $unit->statusBadgeColor() }}">{{ $unit->statusLabel() }}</span>
        <h3 class="mt-2">{{ $unit->name }}</h3>
        <p class="text-muted">Kode Unit: {{ $unit->code }}</p>
        <p>{{ $unit->description ?: 'Tidak ada deskripsi.' }}</p>
        <p class="fw-bold fs-5">Rp {{ number_format($unit->price_per_day, 0, ',', '.') }} / hari</p>
        <div class="mb-3">
            @foreach($unit->categories as $cat)
                <span class="badge bg-light text-dark border">{{ $cat->name }}</span>
            @endforeach
            @foreach($unit->themes as $t)
                <span class="badge bg-danger">{{ $t->name }}</span>
            @endforeach
        </div>

        @if($unit->isAvailable())
            <a href="{{ route('loans.create', ['unit' => $unit->id]) }}" class="btn btn-bd">Sewa Unit Ini</a>
        @else
            <button class="btn btn-secondary" disabled>Unit Tidak Tersedia</button>
        @endif
    </div>
</div>
@endsection
