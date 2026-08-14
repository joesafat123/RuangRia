@extends('layouts.app')
@section('title', 'Data Peminjaman')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Unit yang Sedang / Pernah Dipinjam</h3>
    <a href="{{ route('admin.loans.history') }}" class="btn btn-outline-dark btn-sm">🖨 Cetak Riwayat</a>
</div>

<form method="GET" class="mb-3 row g-2">
    <div class="col-md-3">
        <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="dipinjam" @selected(request('status')=='dipinjam')>Dipinjam</option>
            <option value="terlambat" @selected(request('status')=='terlambat')>Terlambat</option>
            <option value="dikembalikan" @selected(request('status')=='dikembalikan')>Dikembalikan</option>
        </select>
    </div>
</form>

<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead>
        <tr><th>Anggota</th><th>Unit</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Status</th><th>Kondisi</th><th>Denda</th><th>Bayar</th><th width="260">Aksi</th></tr>
    </thead>
    <tbody>
    @forelse($loans as $loan)
        <tr>
            <td>{{ $loan->user->name }}</td>
            <td>{{ $loan->unit->name }} <small class="text-muted">({{ $loan->unit->code }})</small></td>
            <td>{{ $loan->loan_date->format('d-m-Y') }}</td>
            <td>{{ $loan->due_date->format('d-m-Y') }}</td>
            <td>
                @if($loan->status === 'dikembalikan')
                    <span class="badge bg-success">Dikembalikan</span>
                @elseif($loan->isOverdue())
                    <span class="badge bg-danger">Terlambat</span>
                @else
                    <span class="badge bg-warning text-dark">Dipinjam</span>
                @endif
            </td>
            <td>
                @if($loan->condition === 'rusak')
                    <span class="badge bg-danger">Rusak</span>
                @elseif($loan->condition === 'hilang')
                    <span class="badge bg-dark">Hilang</span>
                @elseif($loan->condition === 'baik')
                    <span class="badge bg-success">Baik</span>
                @else
                    <span class="bd-muted">-</span>
                @endif
            </td>
            <td>{{ ($loan->fine_amount + $loan->condition_fine) > 0 ? 'Rp '.number_format($loan->fine_amount + $loan->condition_fine, 0, ',', '.') : '-' }}</td>
            <td>
                @if($loan->isPaid())
                    <span class="badge bg-success">Lunas</span>
                @else
                    <span class="badge bg-warning text-dark">Belum</span>
                @endif
            </td>
            <td>
                <div class="d-flex flex-wrap gap-1">
                    <a href="{{ route('admin.loans.invoice', $loan) }}" class="btn btn-sm btn-outline-dark">🧾 Nota</a>
                    @if($loan->status !== 'dikembalikan')
                        <a href="{{ route('admin.loans.returnForm', $loan) }}" class="btn btn-sm btn-success">✅ Validasi Kembali</a>
                    @endif
                    @if(! $loan->isPaid())
                        <form action="{{ route('admin.loans.markPaid', $loan) }}" method="POST" onsubmit="return confirm('Konfirmasi pembayaran sudah diterima?')">
                            @csrf
                            <button class="btn btn-sm btn-bd">💰 Konfirmasi Bayar</button>
                        </form>
                    @endif
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="9" class="text-center text-muted">Belum ada data peminjaman.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $loans->links() }}
@endsection
