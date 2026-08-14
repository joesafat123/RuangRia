<?php

namespace App\Console\Commands;

use App\Models\Loan;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendLoanReminders extends Command
{
    /**
     * php artisan loans:send-reminders
     * H-1 sebelum jatuh tempo -> ingatkan anggota.
     * Sudah terlambat -> alert ke admin.
     * Dikirim via WhatsApp jika gateway dikonfigurasi, kalau tidak otomatis
     * jatuh ke notifikasi internal (bisa dilihat lewat lonceng notifikasi).
     */
    protected $signature = 'loans:send-reminders';

    protected $description = 'Kirim reminder H-1 jatuh tempo ke anggota & alert keterlambatan ke admin';

    public function handle(): int
    {
        $dueTomorrow = Loan::with('user')
            ->where('status', 'dipinjam')
            ->whereDate('due_date', now()->addDay()->toDateString())
            ->get();

        foreach ($dueTomorrow as $loan) {
            NotificationService::send(
                $loan->user,
                'reminder_due',
                'Pengingat: Batas Sewa Besok',
                "Unit {$loan->unit->name} ({$loan->unit->code}) harus dikembalikan paling lambat besok ({$loan->due_date->format('d-m-Y')}). Hubungi Admin untuk proses pengembalian.",
                $loan->id
            );
            $this->line("Reminder terkirim ke {$loan->user->name} untuk loan #{$loan->id}");
        }

        $overdue = Loan::with(['user', 'unit'])->where('status', 'terlambat')->get();

        foreach ($overdue as $loan) {
            NotificationService::sendToAdmins(
                'overdue_alert',
                'Peminjaman Terlambat',
                "{$loan->user->name} belum mengembalikan unit {$loan->unit->name} ({$loan->unit->code}), sudah lewat batas sejak {$loan->due_date->format('d-m-Y')}.",
                $loan->id
            );
        }

        $this->info('Selesai. '.$dueTomorrow->count().' reminder H-1, '.$overdue->count().' alert keterlambatan.');

        return self::SUCCESS;
    }
}
