@extends('layouts.app')
@section('title', 'Edit User')
@section('content')
<h3>Edit User</h3>
<div class="card shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('admin.users.update', $user) }}">
    @csrf @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama *</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Email *</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Password <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Role *</label>
        <select name="role" class="form-select" required>
            <option value="user" @selected(old('role', $user->role) == 'user')>User (Anggota)</option>
            <option value="admin" @selected(old('role', $user->role) == 'admin')>Admin</option>
        </select>
    </div>
    <button class="btn btn-danger">Simpan</button>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Batal</a>
</form>
</div></div>
@endsection
