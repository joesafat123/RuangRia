<?php

namespace App\Console\Commands;

use App\Models\Loan;
use Illuminate\Console\Command;

class MarkOverdueLoans extends Command
{
    /**
     * php artisan loans:mark-overdue
     * Dijalankan otomatis setiap hari lewat scheduler (routes/console.php),
     * tapi bisa juga dijalankan manual untuk demo.
     */
    protected $signature = 'loans:mark-overdue';

    protected $description = 'Tandai peminjaman yang sudah lewat batas kembali (due_date) sebagai "terlambat" secara otomatis';

    public function handle(): int
    {
        $overdue = Loan::where('status', 'dipinjam')
            ->whereDate('due_date', '<', now()->toDateString())
            ->get();

        foreach ($overdue as $loan) {
            $loan->update(['status' => 'terlambat']);
            $this->line("Loan #{$loan->id} (unit {$loan->unit_id}) ditandai terlambat.");
        }

        $this->info("Selesai. {$overdue->count()} peminjaman ditandai terlambat.");

        return self::SUCCESS;
    }
}
