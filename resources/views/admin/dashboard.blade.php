@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('content')
<div class="bd-section-title">
    <span class="bd-emoji">📊</span>
    <h3 class="mb-0">Dashboard Admin</h3>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-3">
        <div class="bd-stat bd-stat--pink">
            <div class="bd-stat-label">Total Unit</div>
            <h2>{{ $stats['total_units'] }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bd-stat bd-stat--purple">
            <div class="bd-stat-label">Total Anggota</div>
            <h2>{{ $stats['total_members'] }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bd-stat bd-stat--gold">
            <div class="bd-stat-label">Peminjaman Aktif</div>
            <h2>{{ $stats['active_loans'] }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bd-stat bd-stat--red">
            <div class="bd-stat-label">Terlambat</div>
            <h2>{{ $stats['overdue_loans'] }}</h2>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-md-3">
        <div class="bd-stat bd-stat--purple">
            <div class="bd-stat-label">Unit Rusak / Hilang</div>
            <h2>{{ $stats['damaged_lost_units'] }}</h2>
        </div>
    </div>
    <div class="col-md-3">
        <div class="bd-stat bd-stat--gold">
            <div class="bd-stat-label">Belum Dibayar</div>
            <h2>{{ $stats['unpaid_loans'] }}</h2>
        </div>
    </div>
</div>
@endsection
