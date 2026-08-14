@extends('layouts.app')
@section('title', 'Sewa Unit')
@section('content')
<div class="bd-section-title">
    <span class="bd-emoji">📝</span>
    <h3 class="mb-0">Sewa Unit Dekorasi</h3>
</div>

@if($selectedUnit)
    {{-- Mode: unit sudah dipilih dari halaman detail -> tampilkan ringkasan konfirmasi --}}
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div>
                    <h4 class="mb-1">{{ $selectedUnit->name }}</h4>
                    <p class="bd-muted mb-0">Kode Unit: {{ $selectedUnit->code }}</p>
                </div>
                <span class="badge bg-{{ $selectedUnit->statusBadgeColor() }} fs-6">{{ $selectedUnit->statusLabel() }}</span>
            </div>

            <div class="mb-3">
                @foreach($selectedUnit->categories as $cat)
                    <span class="badge bg-light text-dark border">{{ $cat->name }}</span>
                @endforeach
                @foreach($selectedUnit->themes as $t)
                    <span class="badge bg-danger">{{ $t->name }}</span>
                @endforeach
            </div>

            <hr>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="bd-muted small">Harga Sewa</div>
                    <div class="fw-bold fs-5">Rp {{ number_format($selectedUnit->price_per_day, 0, ',', '.') }} <span class="fs-6 fw-normal bd-muted">/ hari</span></div>
                </div>
                <div class="col-md-4">
                    <div class="bd-muted small">Durasi Sewa</div>
                    <div class="fw-bold">{{ \App\Models\Loan::MAX_LOAN_DAYS }} hari (maksimal)</div>
                    <div class="small bd-muted">{{ $loanDate->format('d-m-Y') }} s/d {{ $dueDate->format('d-m-Y') }}</div>
                </div>
                <div class="col-md-4">
                    <div class="bd-muted small">Estimasi Total</div>
                    <div class="fw-bold fs-5">Rp {{ number_format($selectedUnit->price_per_day * \App\Models\Loan::MAX_LOAN_DAYS, 0, ',', '.') }}</div>
                    <div class="small bd-muted">{{ \App\Models\Loan::MAX_LOAN_DAYS }} hari × Rp {{ number_format($selectedUnit->price_per_day, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="alert alert-warning mt-4 mb-0">
                ⚠️ <strong>Denda keterlambatan:</strong> Rp {{ number_format(\App\Models\Loan::FINE_PER_DAY, 0, ',', '.') }} / hari jika unit dikembalikan lewat dari batas waktu ({{ $dueDate->format('d-m-Y') }}). Pengembalian hanya bisa diproses oleh Admin.
            </div>

            <form method="POST" action="{{ route('loans.store') }}" class="mt-4">
                @csrf
                <input type="hidden" name="unit_id" value="{{ $selectedUnit->id }}">
                <button type="submit" class="btn btn-bd">✅ Konfirmasi & Ajukan Peminjaman</button>
                <a href="{{ route('units.show', $selectedUnit) }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>

    <p class="bd-muted small mt-3">Bukan unit yang Anda maksud? <a href="{{ route('loans.create') }}">Pilih unit lain</a>.</p>
@else
    {{-- Mode fallback: belum ada unit dipilih -> tampilkan daftar pilihan --}}
    <p class="bd-muted">Masa sewa maksimal {{ \App\Models\Loan::MAX_LOAN_DAYS }} hari sejak tanggal pinjam. Keterlambatan pengembalian dikenakan denda Rp {{ number_format(\App\Models\Loan::FINE_PER_DAY, 0, ',', '.') }}/hari.</p>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('loans.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Pilih Unit *</label>
                    <select name="unit_id" class="form-select @error('unit_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Unit Tersedia --</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" @selected(old('unit_id') == $unit->id)>
                                {{ $unit->name }} ({{ $unit->code }}) - Rp {{ number_format($unit->price_per_day, 0, ',', '.') }}/hari
                            </option>
                        @endforeach
                    </select>
                    @error('unit_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    @if($units->isEmpty())
                        <div class="form-text text-danger">Tidak ada unit yang tersedia saat ini.</div>
                    @endif
                </div>
                <button type="submit" class="btn btn-bd" @disabled($units->isEmpty())>Ajukan Peminjaman</button>
            </form>
        </div>
    </div>
    <p class="bd-muted small mt-3">💡 Tips: pilih unit dari halaman <a href="{{ route('units.index') }}">Cari Unit</a> supaya bisa lihat detail & ringkasan biaya sebelum menyewa.</p>
@endif
@endsection
