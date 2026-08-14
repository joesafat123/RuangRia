@extends('layouts.app')
@section('title', 'Kelola Unit')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Unit</h3>
    <a href="{{ route('admin.units.create') }}" class="btn btn-danger btn-sm">+ Tambah Unit</a>
</div>

<form method="GET" class="mb-3">
    <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama unit...">
</form>

<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Harga/Hari</th><th>Status</th><th width="160">Aksi</th></tr></thead>
    <tbody>
    @forelse($units as $unit)
        <tr>
            <td>{{ $unit->code }}</td>
            <td>{{ $unit->name }}</td>
            <td>
                @foreach($unit->categories as $cat)
                    <span class="badge bg-light text-dark border">{{ $cat->name }}</span>
                @endforeach
            </td>
            <td>Rp {{ number_format($unit->price_per_day, 0, ',', '.') }}</td>
            <td><span class="badge bg-{{ $unit->statusBadgeColor() }}">{{ $unit->statusLabel() }}</span></td>
            <td>
                <a href="{{ route('admin.units.edit', $unit) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('admin.units.destroy', $unit) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus unit ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted">Belum ada unit.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $units->links() }}
@endsection
