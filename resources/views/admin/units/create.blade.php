@extends('layouts.app')
@section('title', 'Tambah Unit')
@section('content')
<h3>Tambah Unit</h3>
<div class="card shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('admin.units.store') }}">
    @csrf
    @include('admin.units._form', ['unit' => null])
    <button class="btn btn-danger">Simpan</button>
    <a href="{{ route('admin.units.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div></div>
@endsection
