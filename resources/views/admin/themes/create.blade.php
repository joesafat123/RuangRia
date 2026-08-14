@extends('layouts.app')
@section('title', 'Tambah Tema')
@section('content')
<h3>Tambah Tema</h3>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.themes.store') }}">
    @csrf
    @include('admin.themes._form', ['theme' => null])
    <button class="btn btn-bd">Simpan</button>
    <a href="{{ route('admin.themes.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div></div>
@endsection
