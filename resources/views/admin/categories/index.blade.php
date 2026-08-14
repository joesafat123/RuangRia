@extends('layouts.app')
@section('title', 'Kelola Kategori')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Kategori</h3>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-danger btn-sm">+ Tambah Kategori</a>
</div>

<table class="table table-bordered bg-white">
    <thead><tr><th>Nama</th><th>Deskripsi</th><th>Jumlah Unit</th><th width="160">Aksi</th></tr></thead>
    <tbody>
    @forelse($categories as $category)
        <tr>
            <td>{{ $category->name }}</td>
            <td>{{ $category->description ?: '-' }}</td>
            <td>{{ $category->units_count }}</td>
            <td>
                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">Belum ada kategori.</td></tr>
    @endforelse
    </tbody>
</table>
{{ $categories->links() }}
@endsection
