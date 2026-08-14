@extends('layouts.app')
@section('title', 'Validasi Pengembalian')
@section('content')
<div class="bd-section-title">
    <span class="bd-emoji">✅</span>
    <h3 class="mb-0">Validasi Pengembalian Unit</h3>
</div>

<div class="card mb-3">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="bd-muted small">Anggota</div>
                <div class="fw-bold">{{ $loan->user->name }}</div>
            </div>
            <div class="col-md-6">
                <div class="bd-muted small">Unit</div>
                <div class="fw-bold">{{ $loan->unit->name }} ({{ $loan->unit->code }})</div>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-6">
                <div class="bd-muted small">Tgl Pinjam</div>
                <div>{{ $loan->loan_date->format('d-m-Y') }}</div>
            </div>
            <div class="col-md-6">
                <div class="bd-muted small">Batas Kembali</div>
                <div>{{ $loan->due_date->format('d-m-Y') }}</div>
            </div>
        </div>

        @if($lateDays > 0)
            <div class="alert alert-warning mt-3 mb-0">
                ⚠️ Sudah terlambat <strong>{{ $lateDays }} hari</strong> dari batas kembali.
                Denda keterlambatan otomatis: <strong>Rp {{ number_format($lateFinePreview, 0, ',', '.') }}</strong>
            </div>
        @else
            <div class="alert alert-success mt-3 mb-0">✅ Masih dalam batas waktu, tidak ada denda keterlambatan.</div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.loans.return', $loan) }}">
            @csrf
            <label class="form-label fw-bold">Kondisi Barang Saat Dikembalikan *</label>
            <p class="bd-muted small">Wajib divalidasi sebelum pengembalian diproses. Kondisi Rusak/Hilang otomatis menambah denda dan membuat unit tidak tersedia lagi sampai dipulihkan manual oleh admin.</p>

            <div class="row g-2 mb-3">
                <div class="col-md-4">
                    <div class="form-check border rounded p-3 h-100">
                        <input class="form-check-input" type="radio" name="condition" id="cond-baik" value="baik" checked required>
                        <label class="form-check-label fw-bold" for="cond-baik">✅ Baik</label>
                        <p class="bd-muted small mb-0">Tidak ada denda tambahan. Unit kembali tersedia untuk disewa.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check border rounded p-3 h-100">
                        <input class="form-check-input" type="radio" name="condition" id="cond-rusak" value="rusak" required>
                        <label class="form-check-label fw-bold" for="cond-rusak">⚠️ Rusak</label>
                        <p class="bd-muted small mb-0">Denda {{ \App\Models\Loan::DAMAGE_FINE_PERCENT }}% nilai ganti (Rp {{ number_format($loan->unit->replacement_cost * \App\Models\Loan::DAMAGE_FINE_PERCENT / 100, 0, ',', '.') }}). Unit ditandai Rusak, tidak bisa disewa sampai diperbaiki.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-check border rounded p-3 h-100">
                        <input class="form-check-input" type="radio" name="condition" id="cond-hilang" value="hilang" required>
                        <label class="form-check-label fw-bold" for="cond-hilang">❌ Hilang</label>
                        <p class="bd-muted small mb-0">Denda {{ \App\Models\Loan::LOST_FINE_PERCENT }}% nilai ganti (Rp {{ number_format($loan->unit->replacement_cost, 0, ',', '.') }}). Unit ditandai Hilang, otomatis keluar dari stok yang tersedia.</p>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Catatan Kondisi <small class="text-muted">(opsional)</small></label>
                <textarea name="condition_notes" class="form-control" placeholder="mis. balon kempes 2 buah, backdrop sobek di sudut kiri, dll">{{ old('condition_notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-bd" onclick="return confirm('Proses pengembalian dengan kondisi yang dipilih? Aksi ini tidak bisa dibatalkan.')">✅ Proses & Konfirmasi Pengembalian</button>
            <a href="{{ route('admin.loans.index') }}" class="btn btn-outline-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
