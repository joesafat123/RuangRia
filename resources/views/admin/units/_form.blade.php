@php
    $selectedCategories = old('categories', $unit?->categories->pluck('id')->toArray() ?? []);
    $selectedThemes = old('themes', $unit?->themes->pluck('id')->toArray() ?? []);
    $ageLabels = ['balita' => 'Balita (1–4 Tahun)', 'anak' => 'Anak-Anak (5–12 Tahun)', 'remaja' => 'Remaja (13–17 Tahun)', 'dewasa' => 'Dewasa (18+ Tahun)'];
@endphp

<div class="mb-3">
    <label class="form-label">Kode Unit * <small class="text-muted">(harus unik)</small></label>
    <input type="text" name="code" value="{{ old('code', $unit->code ?? '') }}" class="form-control @error('code') is-invalid @enderror" required>
    @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Nama Unit *</label>
    <input type="text" name="name" value="{{ old('name', $unit->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control">{{ old('description', $unit->description ?? '') }}</textarea>
</div>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Harga Sewa / Hari (Rp) *</label>
        <input type="number" step="0.01" min="0" name="price_per_day" value="{{ old('price_per_day', $unit->price_per_day ?? '') }}" class="form-control @error('price_per_day') is-invalid @enderror" required>
        @error('price_per_day') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Estimasi Nilai Ganti (Rp) * <small class="text-muted">(dasar hitung denda rusak/hilang)</small></label>
        <input type="number" step="0.01" min="0" name="replacement_cost" value="{{ old('replacement_cost', $unit->replacement_cost ?? '') }}" class="form-control @error('replacement_cost') is-invalid @enderror" required>
        @error('replacement_cost') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Status *</label>
    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
        @foreach(['tersedia' => 'Tersedia', 'disewa' => 'Disewa', 'perbaikan' => 'Perbaikan', 'rusak' => 'Rusak', 'hilang' => 'Hilang'] as $value => $label)
            <option value="{{ $value }}" @selected(old('status', $unit->status ?? 'tersedia') == $value)>{{ $label }}</option>
        @endforeach
    </select>
    <div class="form-text bd-muted">Status "Rusak"/"Hilang" biasanya otomatis di-set saat admin memvalidasi pengembalian. Ubah manual di sini kalau unit sudah diperbaiki/diganti.</div>
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Kategori * <small class="text-muted">(bisa pilih lebih dari satu)</small></label>
    <div class="border rounded p-2">
        @foreach($categories as $category)
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $category->id }}" id="cat{{ $category->id }}"
                    @checked(in_array($category->id, $selectedCategories))>
                <label class="form-check-label" for="cat{{ $category->id }}">{{ $category->name }}</label>
            </div>
        @endforeach
    </div>
    @error('categories') <div class="text-danger small">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Tema Acara <small class="text-muted">(opsional, bisa pilih lebih dari satu)</small></label>
    <div class="accordion" id="themeAccordion">
        @foreach($themesByAge as $ageGroup => $themes)
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#age-{{ $ageGroup }}">
                    {{ $ageLabels[$ageGroup] ?? $ageGroup }}
                    <span class="badge bg-light text-dark border ms-2">{{ $themes->whereIn('id', $selectedThemes)->count() }} dipilih</span>
                </button>
            </h2>
            <div id="age-{{ $ageGroup }}" class="accordion-collapse collapse" data-bs-parent="#themeAccordion">
                <div class="accordion-body">
                    @foreach($themes->groupBy('group_label') as $groupLabel => $groupThemes)
                        <div class="fw-bold small bd-muted mt-2 mb-1">{{ $groupLabel ?? 'Lainnya' }}</div>
                        @foreach($groupThemes as $theme)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="themes[]" value="{{ $theme->id }}" id="theme{{ $theme->id }}"
                                @checked(in_array($theme->id, $selectedThemes))>
                            <label class="form-check-label" for="theme{{ $theme->id }}">{{ $theme->name }}</label>
                        </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
