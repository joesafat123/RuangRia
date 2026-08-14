@extends('layouts.app')
@section('title', 'Verifikasi Integritas Riwayat')
@section('content')
<div class="bd-section-title">
    <span class="bd-emoji">🔗</span>
    <h3 class="mb-0">Audit Log — Rantai Hash Riwayat Transaksi</h3>
</div>
<p class="bd-muted">Setiap transaksi peminjaman/pengembalian dicatat dengan hash yang berantai ke transaksi sebelumnya (mirip prinsip blockchain sederhana). Kalau ada baris riwayat yang diubah langsung lewat database, rantai hash di bawah otomatis akan ditandai <span class="text-danger fw-bold">tidak valid</span>.</p>

@if($chainValid)
    <div class="alert alert-success">✅ Seluruh rantai audit log terverifikasi VALID — tidak ada indikasi perubahan data yang tidak sah.</div>
@else
    <div class="alert alert-danger">⚠️ Rantai audit log TERDETEKSI TIDAK VALID — kemungkinan ada data riwayat yang diubah di luar sistem!</div>
@endif

<div class="table-responsive">
<table class="table table-bordered bg-white align-middle">
    <thead>
        <tr>
            <th>#</th>
            <th>Waktu</th>
            <th>Event</th>
            <th>Ringkasan</th>
            <th>Hash</th>
            <th>Prev Hash</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    @forelse($rows as $row)
        @php $log = $row['log']; @endphp
        <tr class="{{ $row['valid'] ? '' : 'table-danger' }}">
            <td>{{ $log->id }}</td>
            <td>{{ $log->created_at->format('d-m-Y H:i:s') }}</td>
            <td><span class="badge bg-{{ $log->event === 'loan_created' ? 'primary' : 'success' }}">{{ $log->event }}</span></td>
            <td class="small">
                {{ $log->payload['unit_code'] ?? '-' }} —
                @if($log->event === 'loan_created')
                    dipinjam oleh {{ $log->payload['user_name'] ?? '-' }}
                @else
                    dikembalikan, denda Rp {{ number_format($log->payload['fine_amount'] ?? 0, 0, ',', '.') }}
                @endif
            </td>
            <td class="small text-truncate" style="max-width:140px;" title="{{ $log->hash }}">{{ substr($log->hash, 0, 12) }}…</td>
            <td class="small text-truncate" style="max-width:140px;" title="{{ $log->prev_hash }}">{{ $log->prev_hash ? substr($log->prev_hash, 0, 12).'…' : '(genesis)' }}</td>
            <td>
                @if($row['valid'])
                    <span class="badge bg-success">Valid</span>
                @else
                    <span class="badge bg-danger">Tidak Valid</span>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted">Belum ada transaksi tercatat.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
