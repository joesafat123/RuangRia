@extends('layouts.app')
@section('title', 'Cari Unit Dekorasi')
@section('content')
<div class="bd-section-title">
    <span class="bd-emoji">🔎</span>
    <h3 class="mb-0">Cari Unit Dekorasi</h3>
</div>

<form method="GET" action="{{ route('units.index') }}" class="row g-2 mb-2">
    <div class="col-md-5">
        <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Coba: safari budget 200 ribu, atau lampu murah 50rb">
    </div>
    <div class="col-md-3">
        <select name="category" class="form-select">
            <option value="">Semua Kategori Barang</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="theme" class="form-select">
            <option value="">Semua Tema</option>
            @foreach(['balita' => 'Balita', 'anak' => 'Anak-Anak', 'remaja' => 'Remaja', 'dewasa' => 'Dewasa'] as $group => $label)
                @if($themesByAge->has($group))
                <optgroup label="{{ $label }}">
                    @foreach($themesByAge[$group] as $theme)
                        <option value="{{ $theme->id }}" @selected(request('theme') == $theme->id)>{{ $theme->name }}</option>
                    @endforeach
                </optgroup>
                @endif
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-bd w-100">🔎 Cari</button>
    </div>
</form>
<p class="bd-muted small mb-4">✨ Pencarian cerdas: coba ketik kalimat natural seperti <em>"safari budget 200 ribu"</em> atau <em>"lampu murah 50 ribu"</em> — sistem otomatis memahami budget, kategori, & tema dari kalimat Anda.</p>

@if($parsed && ($parsed['budget'] || count($parsed['category_ids']) || count($parsed['theme_ids'] ?? [])))
<div class="alert alert-info">
    🧠 Sistem memahami pencarian Anda sebagai:
    @if($parsed['budget'])
        <span class="badge bg-primary">Budget maks Rp {{ number_format($parsed['budget'], 0, ',', '.') }}</span>
    @endif
    @foreach($categories->whereIn('id', $parsed['category_ids']) as $cat)
        <span class="badge bg-primary">Kategori: {{ $cat->name }}</span>
    @endforeach
    @foreach($themesByAge->flatten()->whereIn('id', $parsed['theme_ids'] ?? []) as $t)
        <span class="badge bg-danger">Tema: {{ $t->name }}</span>
    @endforeach
    @if($parsed['keywords'])
        <span class="badge bg-primary">Kata kunci: "{{ $parsed['keywords'] }}"</span>
    @endif
</div>
@endif

<div class="row g-3">
    @forelse($units as $unit)
        <div class="col-md-4">
            <div class="card bd-unit-card bd-hoverable h-100">
                <div class="card-body">
                    <span class="badge bg-{{ $unit->statusBadgeColor() }}">{{ $unit->statusLabel() }}</span>
                    <h5 class="mt-2">{{ $unit->name }}</h5>
                    <p class="text-muted small mb-1">Kode: {{ $unit->code }}</p>
                    <p class="mb-1">Rp {{ number_format($unit->price_per_day, 0, ',', '.') }} / hari</p>
                    <div class="mb-2">
                        @foreach($unit->categories as $cat)
                            <span class="badge bg-light text-dark border">{{ $cat->name }}</span>
                        @endforeach
                        @foreach($unit->themes as $t)
                            <span class="badge bg-danger">{{ $t->name }}</span>
                        @endforeach
                    </div>
                    <a href="{{ route('units.show', $unit) }}" class="btn btn-outline-danger btn-sm">Lihat Detail</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Tidak ada unit yang ditemukan.</p>
    @endforelse
</div>

<div class="mt-4">{{ $units->links() }}</div>
@endsection
