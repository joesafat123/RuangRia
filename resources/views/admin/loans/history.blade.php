<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Peminjaman - RUANGRIA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-32.png') }}">
    <style>
        body { padding: 24px; }
        .bd-print-header {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-bottom: .25rem;
        }
        .bd-print-header .bd-logo-badge { margin: 0; width: 48px; height: 48px; font-size: 1.3rem; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; padding: 0; }
            .card, .table { box-shadow: none !important; }
        }
    </style>
</head>
<body>
    <div class="no-print d-flex gap-2 mb-4">
        <button class="btn btn-bd" onclick="window.print()">🖨 Cetak</button>
        <a href="{{ route('admin.loans.index') }}" class="btn btn-outline-secondary">&larr; Kembali</a>
    </div>

    <div class="bd-print-header">
        <div class="bd-logo-badge"><img src="{{ asset('images/logo-icon-128.png') }}" alt="RUANGRIA"></div>
        <div>
            <h3 class="mb-0 fw-display">RUANGRIA</h3>
            <p class="bd-muted mb-0">Riwayat Peminjaman Unit Dekorasi Ulang Tahun</p>
        </div>
    </div>
    <p class="bd-muted small mb-4">Dicetak: {{ now()->format('d-m-Y H:i') }}</p>

    <div class="table-responsive">
    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>Anggota</th>
                <th>Unit</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Kondisi</th>
                <th>Denda</th>
                <th>Bayar</th>
                <th>Diproses Oleh</th>
            </tr>
        </thead>
        <tbody>
        @forelse($loans as $i => $loan)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $loan->user->name }}</td>
                <td>{{ $loan->unit->name }} <span class="bd-muted">({{ $loan->unit->code }})</span></td>
                <td>{{ $loan->loan_date->format('d-m-Y') }}</td>
                <td>{{ $loan->due_date->format('d-m-Y') }}</td>
                <td>{{ $loan->return_date?->format('d-m-Y') ?? '-' }}</td>
                <td>
                    @if($loan->status === 'dikembalikan')
                        <span class="badge bg-success">Dikembalikan</span>
                    @elseif($loan->status === 'terlambat')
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
                        -
                    @endif
                </td>
                <td>{{ ($loan->fine_amount + $loan->condition_fine) > 0 ? 'Rp '.number_format($loan->fine_amount + $loan->condition_fine, 0, ',', '.') : '-' }}</td>
                <td>{{ $loan->isPaid() ? 'Lunas' : 'Belum' }}</td>
                <td>{{ $loan->processedBy?->name ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="11" class="text-center bd-muted">Belum ada riwayat peminjaman.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</body>
</html>
