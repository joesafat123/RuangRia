<div class="mb-3">
    <label class="form-label">Kelompok Usia *</label>
    <select name="age_group" class="form-select @error('age_group') is-invalid @enderror" required>
        <option value="">-- Pilih --</option>
        @foreach(['balita' => 'Balita (1–4 Tahun)', 'anak' => 'Anak-Anak (5–12 Tahun)', 'remaja' => 'Remaja (13–17 Tahun)', 'dewasa' => 'Dewasa (18+ Tahun)'] as $value => $label)
            <option value="{{ $value }}" @selected(old('age_group', $theme->age_group ?? '') == $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('age_group') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Sub-Kelompok <small class="text-muted">(opsional, mis. "Dunia Hewan & Alam")</small></label>
    <input type="text" name="group_label" value="{{ old('group_label', $theme->group_label ?? '') }}" class="form-control">
</div>
<div class="mb-3">
    <label class="form-label">Nama Tema *</label>
    <input type="text" name="name" value="{{ old('name', $theme->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control">{{ old('description', $theme->description ?? '') }}</textarea>
</div>
