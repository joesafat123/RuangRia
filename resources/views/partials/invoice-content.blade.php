<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota #{{ str_pad($loan->id, 5, '0', STR_PAD_LEFT) }} - RUANGRIA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-32.png') }}">
    <style>
        body { padding: 24px; }
        .bd-print-header { display: flex; align-items: center; gap: .75rem; margin-bottom: .25rem; }
        .bd-print-header .bd-logo-badge { margin: 0; width: 48px; height: 48px; }
        .bd-invoice-card { max-width: 640px; margin: 0 auto; }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; padding: 0; }
            .card, .table { box-shadow: none !important; }
        }
    </style>
</head>
<body>
    <div class="no-print d-flex gap-2 mb-4 justify-content-center">
        <button class="btn btn-bd" onclick="window.print()">🖨 Cetak Nota</button>
        <a href="{{ $backUrl }}" class="btn btn-outline-secondary">&larr; Kembali</a>
    </div>

    <div class="bd-invoice-card">
        <div class="bd-print-header justify-content-center">
            <div class="bd-logo-badge"><img src="{{ asset('images/logo-icon-128.png') }}" alt="RUANGRIA"></div>
            <div>
                <h3 class="mb-0 fw-display">RUANGRIA</h3>
                <p class="bd-muted mb-0 small">Penyewaan Properti Dekorasi Ulang Tahun</p>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="mb-0">Nota Sewa #{{ str_pad($loan->id, 5, '0', STR_PAD_LEFT) }}</h5>
                        <span class="bd-muted small">Dicetak: {{ now()->format('d-m-Y H:i') }}</span>
                    </div>
                    @if($loan->isPaid())
                        <span class="badge bg-success fs-6">Sudah Dibayar</span>
                    @else
                        <span class="badge bg-warning text-dark fs-6">Belum Dibayar</span>
                    @endif
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-6">
                        <div class="bd-muted small">Penyewa</div>
                        <div class="fw-bold">{{ $loan->user->name }}</div>
                    </div>
                    <div class="col-6">
                        <div class="bd-muted small">Unit</div>
                        <div class="fw-bold">{{ $loan->unit->name }} ({{ $loan->unit->code }})</div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <div class="bd-muted small">Tanggal Pinjam</div>
                        <div>{{ $loan->loan_date->format('d-m-Y') }}</div>
                    </div>
                    <div class="col-6">
                        <div class="bd-muted small">{{ $loan->return_date ? 'Tanggal Kembali' : 'Batas Kembali' }}</div>
                        <div>{{ ($loan->return_date ?? $loan->due_date)->format('d-m-Y') }}</div>
                    </div>
                </div>

                @if($loan->condition)
                <div class="mb-3">
                    <div class="bd-muted small">Kondisi Barang Saat Kembali</div>
                    <div>
                        @if($loan->condition === 'baik')
                            <span class="badge bg-success">Baik</span>
                        @elseif($loan->condition === 'rusak')
                            <span class="badge bg-danger">Rusak</span>
                        @else
                            <span class="badge bg-dark">Hilang</span>
                        @endif
                        @if($loan->condition_notes)
                            <span class="small bd-muted ms-2">{{ $loan->condition_notes }}</span>
                        @endif
                    </div>
                </div>
                @endif

                <table class="table table-sm mt-3">
                    <tbody>
                        <tr>
                            <td>Sewa unit ({{ $loan->rentalDays() }} hari × Rp {{ number_format($loan->unit->price_per_day, 0, ',', '.') }})</td>
                            <td class="text-end">Rp {{ number_format($loan->subtotal(), 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Denda keterlambatan</td>
                            <td class="text-end">{{ $loan->fine_amount > 0 ? 'Rp '.number_format($loan->fine_amount, 0, ',', '.') : '-' }}</td>
                        </tr>
                        <tr>
                            <td>Denda kondisi barang ({{ $loan->conditionLabel() }})</td>
                            <td class="text-end">{{ $loan->condition_fine > 0 ? 'Rp '.number_format($loan->condition_fine, 0, ',', '.') : '-' }}</td>
                        </tr>
                        <tr class="fw-bold border-top">
                            <td>Total</td>
                            <td class="text-end fs-5">Rp {{ number_format($loan->totalCost(), 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>

                @if($loan->isPaid() && $loan->paid_at)
                    <p class="bd-muted small mb-0">Dibayar pada: {{ $loan->paid_at->format('d-m-Y H:i') }}</p>
                @else
                    <p class="bd-muted small mb-0">Pembayaran dilakukan langsung ke Admin (tunai/transfer) di luar sistem ini.</p>
                @endif

                @isset($showAdminActions)
                    <div class="no-print mt-4 d-flex gap-2">
                        @if($loan->isPaid())
                            <form action="{{ route('admin.loans.markUnpaid', $loan) }}" method="POST">
                                @csrf
                                <button class="btn btn-outline-secondary btn-sm">Tandai Belum Dibayar</button>
                            </form>
                        @else
                            <form action="{{ route('admin.loans.markPaid', $loan) }}" method="POST">
                                @csrf
                                <button class="btn btn-bd btn-sm">✅ Tandai Sudah Dibayar</button>
                            </form>
                        @endif
                    </div>
                @endisset
            </div>
        </div>
    </div>
</body>
</html>
