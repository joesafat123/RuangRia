@extends('layouts.app')
@section('title', 'Kelola Anggota')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola User & Anggota</h3>
    <a href="{{ route('admin.users.create') }}" class="btn btn-danger btn-sm">+ Tambah User</a>
</div>

<form method="GET" class="mb-3">
    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama...">
</form>

<table class="table table-bordered bg-white">
    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status Profil</th><th width="160">Aksi</th></tr></thead>
    <tbody>
    @forelse($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td><span class="badge bg-{{ $user->role === 'admin' ? 'dark' : 'primary' }}">{{ $user->role }}</span></td>
            <td>
                @if($user->role === 'admin')
                    -
                @elseif($user->profile)
                    <span class="badge bg-success">Anggota Terdaftar</span>
                @else
                    <span class="badge bg-secondary">Belum Lengkap</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted">Belum ada user.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $users->links() }}
@endsection
