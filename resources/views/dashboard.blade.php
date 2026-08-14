@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="bd-section-title">
    <span class="bd-emoji">👋</span>
    <h3 class="mb-0">Halo, {{ auth()->user()->name }}</h3>
</div>

@unless($hasProfile)
<div class="alert alert-warning">
    Anda belum melengkapi profil. <a href="{{ route('profile.edit') }}" class="fw-bold">Lengkapi sekarang</a> agar terdaftar sebagai anggota dan bisa meminjam unit.
</div>
@endunless

<div class="row g-3 mt-1">
    <div class="col-md-4">
        <div class="bd-stat bd-stat--pink">
            <div class="bd-stat-label">Unit Sedang Dipinjam</div>
            <h2>{{ $activeLoansCount }} / 2</h2>
        </div>
    </div>
</div>

<div class="mt-4 d-flex flex-wrap gap-2">
    <a href="{{ route('units.index') }}" class="btn btn-bd">🔎 Cari Unit Dekorasi</a>
    @if(Route::has('recommend.index'))
    <a href="{{ route('recommend.index') }}" class="btn btn-outline-danger">✨ Rekomendasi Paket</a>
    @endif
    <a href="{{ route('loans.index') }}" class="btn btn-outline-secondary">📋 Peminjaman Saya</a>
</div>
@endsection
