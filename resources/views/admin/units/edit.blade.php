@extends('layouts.app')
@section('title', 'Edit Unit')
@section('content')
<h3>Edit Unit</h3>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.units.update', $unit) }}">
    @csrf @method('PUT')
    @include('admin.units._form', ['unit' => $unit])
    <button class="btn btn-bd">Simpan</button>
    <a href="{{ route('admin.units.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div></div>
@endsection
