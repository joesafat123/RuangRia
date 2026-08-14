@extends('layouts.app')
@section('title', 'Kelola Tema Acara')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>🎭 Kelola Tema Acara</h3>
    <a href="{{ route('admin.themes.create') }}" class="btn btn-bd btn-sm">+ Tambah Tema</a>
</div>
<p class="bd-muted">Tema dikelompokkan berdasarkan rentang usia perayaan — berbeda dari "Kategori" yang mengelompokkan jenis barang dekorasi.</p>

@foreach(['balita' => 'Balita (1–4 Tahun)', 'anak' => 'Anak-Anak (5–12 Tahun)', 'remaja' => 'Remaja (13–17 Tahun)', 'dewasa' => 'Dewasa (18+ Tahun)'] as $group => $label)
<h5 class="mt-4">{{ $label }}</h5>
<table class="table table-bordered bg-white">
    <thead><tr><th>Sub-Kelompok</th><th>Nama Tema</th><th>Jumlah Unit</th><th width="160">Aksi</th></tr></thead>
    <tbody>
    @forelse($themes->get($group, collect()) as $theme)
        <tr>
            <td>{{ $theme->group_label ?? '-' }}</td>
            <td>{{ $theme->name }}</td>
            <td>{{ $theme->units_count }}</td>
            <td>
                <a href="{{ route('admin.themes.edit', $theme) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <form action="{{ route('admin.themes.destroy', $theme) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tema ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted">Belum ada tema di kelompok ini.</td></tr>
    @endforelse
    </tbody>
</table>
@endforeach
@endsection
