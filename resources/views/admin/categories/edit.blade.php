@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('content')
<h3>Edit Kategori</h3>
<div class="card shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('admin.categories.update', $category) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama Kategori *</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" class="form-control">{{ old('description', $category->description) }}</textarea>
    </div>
    <button class="btn btn-danger">Simpan</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div></div>
@endsection
