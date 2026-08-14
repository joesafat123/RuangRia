<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Unit;
use App\Services\AuditLogger;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    /**
     * User (anggota) hanya bisa melihat daftar unit yang dipinjam olehnya sendiri.
     */
    public function index(Request $request)
    {
        $loans = $request->user()->loans()
            ->with('unit')
            ->latest('loan_date')
            ->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function create(Request $request)
    {
        if (! $request->user()->profile()->exists()) {
            return redirect()->route('profile.edit')
                ->with('error', 'Lengkapi profil Anda terlebih dahulu agar terdaftar sebagai anggota.');
        }

        // Kalau datang dari halaman detail unit (tombol "Sewa Unit Ini"),
        // langsung tampilkan ringkasan unit tsb tanpa perlu pilih ulang.
        $selectedUnit = null;
        if ($unitId = $request->query('unit')) {
            $selectedUnit = Unit::where('status', 'tersedia')->find($unitId);
        }

        $units = $selectedUnit ? collect() : Unit::where('status', 'tersedia')->orderBy('name')->get();

        $loanDate = now();
        $dueDate = now()->addDays(Loan::MAX_LOAN_DAYS);

        return view('loans.create', compact('units', 'selectedUnit', 'loanDate', 'dueDate'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if (! $user->profile()->exists()) {
            return redirect()->route('profile.edit')
                ->with('error', 'Lengkapi profil Anda terlebih dahulu agar terdaftar sebagai anggota.');
        }

        $validated = $request->validate([
            'unit_id' => 'required|exists:units,id',
        ]);

        $activeLoans = $user->loans()->whereIn('status', ['dipinjam', 'terlambat'])->count();

        if ($activeLoans >= Loan::MAX_ACTIVE_UNITS_PER_USER) {
            return back()->with('error', 'Anda sudah meminjam maksimal '.Loan::MAX_ACTIVE_UNITS_PER_USER.' unit. Kembalikan salah satu unit terlebih dahulu.');
        }

        $unit = Unit::findOrFail($validated['unit_id']);

        if (! $unit->isAvailable()) {
            return back()->with('error', 'Unit yang dipilih sedang tidak tersedia.');
        }

        $loanDate = now()->toDateString();
        $dueDate = now()->addDays(Loan::MAX_LOAN_DAYS)->toDateString();

        $loan = Loan::create([
            'user_id' => $user->id,
            'unit_id' => $unit->id,
            'loan_date' => $loanDate,
            'due_date' => $dueDate,
            'status' => 'dipinjam',
        ]);

        $unit->update(['status' => 'disewa']);

        AuditLogger::record('loan_created', [
            'loan_id' => $loan->id,
            'user_id' => $user->id,
            'user_name' => $user->name,
            'unit_id' => $unit->id,
            'unit_code' => $unit->code,
            'loan_date' => $loanDate,
            'due_date' => $dueDate,
        ], $loan->id);

        return redirect()->route('loans.index')->with('status', 'Peminjaman berhasil dibuat. Batas pengembalian: '.$dueDate);
    }

    /**
     * Anggota hanya boleh melihat nota miliknya sendiri.
     */
    public function invoice(Request $request, Loan $loan)
    {
        abort_unless($loan->user_id === $request->user()->id, 403);

        $loan->load('unit', 'user', 'processedBy');

        return view('loans.invoice', compact('loan'));
    }
}
