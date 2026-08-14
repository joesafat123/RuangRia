<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use App\Services\AuditLogger;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /**
     * Admin dapat melihat SEMUA unit yang sedang dipinjam (dan riwayatnya).
     */
    public function index(Request $request)
    {
        $query = Loan::with(['user', 'unit'])->latest('loan_date');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $loans = $query->paginate(10)->withQueryString();

        return view('admin.loans.index', compact('loans', 'status'));
    }

    /**
     * Form validasi pengembalian: admin menilai kondisi barang (Baik/Rusak/Hilang)
     * sebelum benar-benar memproses pengembalian.
     */
    public function showReturnForm(Loan $loan)
    {
        if ($loan->status === 'dikembalikan') {
            return redirect()->route('admin.loans.index')->with('error', 'Unit ini sudah dikembalikan sebelumnya.');
        }

        $loan->load('unit', 'user');

        $lateDays = now()->gt($loan->due_date) ? (int) floor($loan->due_date->diffInDays(now())) : 0;
        $lateFinePreview = $lateDays * Loan::FINE_PER_DAY;

        return view('admin.loans.validate-return', compact('loan', 'lateDays', 'lateFinePreview'));
    }

    /**
     * Hanya Admin yang boleh memproses pengembalian unit.
     * Kondisi barang WAJIB divalidasi:
     * - baik      -> unit kembali tersedia, tidak ada denda tambahan
     * - rusak     -> denda kerusakan (30% nilai ganti), unit ditandai rusak (tidak tersedia)
     * - hilang    -> denda kehilangan (100% nilai ganti), unit ditandai hilang (tidak tersedia)
     * Keterlambatan tetap dihitung terpisah seperti biasa.
     */
    public function processReturn(Request $request, Loan $loan)
    {
        if ($loan->status === 'dikembalikan') {
            return back()->with('error', 'Unit ini sudah dikembalikan sebelumnya.');
        }

        $validated = $request->validate([
            'condition' => 'required|in:baik,rusak,hilang',
            'condition_notes' => 'nullable|string|max:1000',
        ]);

        $returnDate = now();
        $lateDays = $returnDate->gt($loan->due_date) ? (int) floor($loan->due_date->diffInDays($returnDate)) : 0;
        $lateFine = $lateDays > 0 ? $lateDays * Loan::FINE_PER_DAY : 0;

        $conditionFine = match ($validated['condition']) {
            'rusak' => (int) round($loan->unit->replacement_cost * Loan::DAMAGE_FINE_PERCENT / 100),
            'hilang' => (int) round($loan->unit->replacement_cost * Loan::LOST_FINE_PERCENT / 100),
            default => 0,
        };

        $newUnitStatus = match ($validated['condition']) {
            'rusak' => 'rusak',
            'hilang' => 'hilang',
            default => 'tersedia',
        };

        $loan->update([
            'return_date' => $returnDate->toDateString(),
            'status' => 'dikembalikan',
            'fine_amount' => $lateFine,
            'condition' => $validated['condition'],
            'condition_notes' => $validated['condition_notes'] ?? null,
            'condition_fine' => $conditionFine,
            'processed_by' => $request->user()->id,
        ]);

        $loan->unit->update(['status' => $newUnitStatus]);

        AuditLogger::record('loan_returned', [
            'loan_id' => $loan->id,
            'user_id' => $loan->user_id,
            'unit_id' => $loan->unit_id,
            'unit_code' => $loan->unit->code,
            'return_date' => $loan->return_date,
            'condition' => $validated['condition'],
            'late_fine' => $lateFine,
            'condition_fine' => $conditionFine,
            'processed_by' => $request->user()->id,
            'processed_by_name' => $request->user()->name,
        ], $loan->id);

        if ($conditionFine > 0) {
            NotificationService::send(
                $loan->user,
                'condition_fine',
                'Denda Kondisi Barang',
                "Unit {$loan->unit->name} ({$loan->unit->code}) yang Anda kembalikan tercatat dalam kondisi ".($validated['condition'] === 'rusak' ? 'rusak' : 'hilang').". Dikenakan denda tambahan Rp".number_format($conditionFine, 0, ',', '.').".",
                $loan->id
            );
        }

        $totalFine = $lateFine + $conditionFine;
        $message = match (true) {
            $conditionFine > 0 && $lateFine > 0 => "Unit dikembalikan. Terlambat {$lateDays} hari + kondisi {$validated['condition']}. Total denda: Rp".number_format($totalFine, 0, ',', '.'),
            $conditionFine > 0 => 'Unit dikembalikan dengan kondisi '.$validated['condition'].'. Denda: Rp'.number_format($conditionFine, 0, ',', '.'),
            $lateFine > 0 => "Unit dikembalikan tepat kondisi, tapi terlambat {$lateDays} hari. Denda: Rp".number_format($lateFine, 0, ',', '.'),
            default => 'Unit berhasil dikembalikan dalam kondisi baik dan tepat waktu.',
        };

        return redirect()->route('admin.loans.index')->with('status', $message);
    }

    /**
     * Riwayat peminjaman lengkap, siap dicetak (print) oleh admin.
     */
    public function history(Request $request)
    {
        $query = Loan::with(['user', 'unit', 'processedBy'])->latest('loan_date');

        if ($userId = $request->query('user_id')) {
            $query->where('user_id', $userId);
        }

        $loans = $query->get();

        return view('admin.loans.history', compact('loans'));
    }

    /**
     * Nota/invoice rincian biaya sewa (harga/hari x jumlah hari + denda).
     * Pembayaran sesungguhnya terjadi offline; admin hanya mencatat statusnya di sini.
     */
    public function invoice(Loan $loan)
    {
        $loan->load('unit', 'user', 'processedBy');

        return view('admin.loans.invoice', compact('loan'));
    }

    public function markPaid(Loan $loan)
    {
        $loan->update([
            'payment_status' => 'sudah_bayar',
            'paid_at' => now(),
        ]);

        return back()->with('status', 'Pembayaran dikonfirmasi. Status anggota otomatis berubah menjadi Lunas.');
    }

    public function markUnpaid(Loan $loan)
    {
        $loan->update([
            'payment_status' => 'belum_bayar',
            'paid_at' => null,
        ]);

        return back()->with('status', 'Status pembayaran diubah menjadi belum dibayar.');
    }
}
