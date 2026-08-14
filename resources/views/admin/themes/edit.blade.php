@extends('layouts.app')
@section('title', 'Edit Tema')
@section('content')
<h3>Edit Tema</h3>
<div class="card"><div class="card-body">
<form method="POST" action="{{ route('admin.themes.update', $theme) }}">
    @csrf @method('PUT')
    @include('admin.themes._form', ['theme' => $theme])
    <button class="btn btn-bd">Simpan</button>
    <a href="{{ route('admin.themes.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div></div>
@endsection
