@extends('layouts.app')
@section('title', 'Peminjaman Saya')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Peminjaman Saya</h3>
    <a href="{{ route('loans.create') }}" class="btn btn-bd btn-sm">+ Sewa Unit Baru</a>
</div>

<p class="bd-muted">Maksimal 2 unit aktif. Pengembalian hanya bisa diproses oleh Admin — hubungi Admin jika ingin mengembalikan unit.</p>

<div class="table-responsive">
<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>Unit</th>
            <th>Tgl Pinjam</th>
            <th>Batas Kembali</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
            <th>Denda</th>
            <th>Bayar</th>
            <th>Nota</th>
        </tr>
    </thead>
    <tbody>
        @forelse($loans as $loan)
        <tr>
            <td>{{ $loan->unit->name }} <br><small class="bd-muted">{{ $loan->unit->code }}</small></td>
            <td>{{ $loan->loan_date->format('d-m-Y') }}</td>
            <td>{{ $loan->due_date->format('d-m-Y') }}</td>
            <td>{{ $loan->return_date?->format('d-m-Y') ?? '-' }}</td>
            <td>
                @if($loan->status === 'dikembalikan')
                    <span class="badge bg-success">Dikembalikan</span>
                @elseif($loan->isOverdue())
                    <span class="badge bg-danger">Terlambat</span>
                @else
                    <span class="badge bg-warning text-dark">Dipinjam</span>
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
            <td><a href="{{ route('loans.invoice', $loan) }}" class="btn btn-sm btn-outline-dark">🧾 Lihat</a></td>
        </tr>
        @empty
        <tr><td colspan="8" class="text-center bd-muted">Belum ada peminjaman.</td></tr>
        @endforelse
    </tbody>
</table>
</div>

{{ $loans->links() }}
@endsection
