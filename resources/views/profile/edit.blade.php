@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')
<h3>Profil Saya</h3>
<p class="text-muted">Satu akun hanya memiliki satu profil. Lengkapi data ini agar Anda terdaftar sebagai anggota dan dapat meminjam unit.</p>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">No. HP *</label>
                <input type="text" name="phone" value="{{ old('phone', $profile->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror" required>
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat *</label>
                <textarea name="address" class="form-control @error('address') is-invalid @enderror" required>{{ old('address', $profile->address ?? '') }}</textarea>
                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">NIK / No. KTP *</label>
                <input type="text" name="identity_number" value="{{ old('identity_number', $profile->identity_number ?? '') }}" class="form-control @error('identity_number') is-invalid @enderror" required>
                @error('identity_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Lahir *</label>
                <input type="date" name="birth_date" value="{{ old('birth_date', isset($profile) ? $profile->birth_date->format('Y-m-d') : '') }}" class="form-control @error('birth_date') is-invalid @enderror" required>
                @error('birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis Kelamin *</label>
                <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                    <option value="">-- Pilih --</option>
                    <option value="L" @selected(old('gender', $profile->gender ?? '') == 'L')>Laki-laki</option>
                    <option value="P" @selected(old('gender', $profile->gender ?? '') == 'P')>Perempuan</option>
                </select>
                @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-danger">Simpan Profil</button>
        </form>
    </div>
</div>
@endsection
