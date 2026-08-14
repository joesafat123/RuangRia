@extends('layouts.app')
@section('title', 'Rekomendasi Paket')
@section('content')
<div class="bd-section-title">
    <span class="bd-emoji">✨</span>
    <h3 class="mb-0">Rekomendasi Paket Dekorasi</h3>
</div>
<p class="bd-muted">Masukkan jumlah tamu, budget, dan (opsional) tema acara — sistem akan menyusun kombinasi unit dekorasi terbaik secara otomatis.</p>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('recommend.index') }}" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Jumlah Tamu</label>
                <input type="number" name="guests" min="1" value="{{ request('guests') }}" class="form-control" placeholder="mis. 25">
            </div>
            <div class="col-md-3">
                <label class="form-label">Budget (Rp) *</label>
                <input type="number" name="budget" min="10000" value="{{ request('budget') }}" class="form-control @error('budget') is-invalid @enderror" placeholder="mis. 300000" required>
                @error('budget') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Tema Acara <small class="text-muted">(opsional)</small></label>
                <select name="theme_id" class="form-select">
                    <option value="">-- Tanpa tema spesifik --</option>
                    @foreach(['balita' => 'Balita', 'anak' => 'Anak-Anak', 'remaja' => 'Remaja', 'dewasa' => 'Dewasa'] as $group => $label)
                        @if($themesByAge->has($group))
                        <optgroup label="{{ $label }}">
                            @foreach($themesByAge[$group] as $theme)
                                <option value="{{ $theme->id }}" @selected(request('theme_id') == $theme->id)>{{ $theme->name }}</option>
                            @endforeach
                        </optgroup>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kategori Barang <small class="text-muted">(opsional)</small></label>
                <select name="categories[]" class="form-select" multiple size="1">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(in_array($category->id, (array) request('categories', [])))>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <button class="btn btn-bd">✨ Susun Rekomendasi</button>
            </div>
        </form>
    </div>
</div>

@if($result)
    <div class="bd-section-title">
        <span class="bd-emoji">🎁</span>
        <h4 class="mb-0">Paket Rekomendasi Anda @if($result['theme'])— {{ $result['theme']->name }}@endif</h4>
    </div>

    @if($result['tip'])
        <div class="alert alert-warning">💡 {{ $result['tip'] }}</div>
    @endif

    @if($result['units']->isEmpty())
        <div class="alert alert-danger">Maaf, tidak ada unit tersedia yang muat dengan budget Anda. Coba naikkan budget.</div>
    @else
    <div class="row g-3">
        @foreach($result['units'] as $unit)
        <div class="col-md-4">
            <div class="card bd-unit-card bd-hoverable h-100">
                <div class="card-body">
                    <h5>{{ $unit->name }}</h5>
                    <p class="bd-muted small mb-1">Kode: {{ $unit->code }}</p>
                    <p class="bd-unit-price mb-2">Rp {{ number_format($unit->price_per_day, 0, ',', '.') }} / hari</p>
                    @foreach($unit->categories as $cat)
                        <span class="badge bg-light text-dark border">{{ $cat->name }}</span>
                    @endforeach
                    @foreach($unit->themes as $t)
                        <span class="badge bg-primary">{{ $t->name }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <div class="d-flex justify-content-between"><span>Budget Anda</span><strong>Rp {{ number_format($result['budget'], 0, ',', '.') }}</strong></div>
            <div class="d-flex justify-content-between"><span>Total Paket ({{ $result['units']->count() }} unit)</span><strong>Rp {{ number_format($result['total'], 0, ',', '.') }}</strong></div>
            <div class="d-flex justify-content-between text-success"><span>Sisa Budget</span><strong>Rp {{ number_format($result['remaining'], 0, ',', '.') }}</strong></div>
        </div>
    </div>
    @endif
@endif
@endsection
