<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'unit_id',
        'loan_date',
        'due_date',
        'return_date',
        'status',
        'fine_amount',
        'condition',
        'condition_notes',
        'condition_fine',
        'payment_status',
        'paid_at',
        'notes',
        'processed_by',
    ];

    protected $casts = [
        'loan_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'paid_at' => 'datetime',
    ];

    const MAX_LOAN_DAYS = 5;
    const MAX_ACTIVE_UNITS_PER_USER = 2;
    const FINE_PER_DAY = 20000; // Rupiah, denda per hari keterlambatan

    // Denda kondisi barang: persentase dari replacement_cost unit.
    const DAMAGE_FINE_PERCENT = 30; // rusak -> 30% nilai ganti
    const LOST_FINE_PERCENT = 100;  // hilang -> 100% nilai ganti

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function isOverdue(): bool
    {
        return $this->status !== 'dikembalikan' && now()->toDateString() > $this->due_date->toDateString();
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'sudah_bayar';
    }

    /**
     * Jumlah hari sewa yang dihitung untuk biaya:
     * pakai tanggal kembali kalau sudah dikembalikan, kalau belum pakai hari ini.
     * Minimal 1 hari.
     */
    public function rentalDays(): int
    {
        $end = $this->return_date ?? now();
        $days = $this->loan_date->diffInDays($end);

        return max(1, (int) floor($days) + 1);
    }

    public function subtotal(): int
    {
        return (int) round($this->unit->price_per_day * $this->rentalDays());
    }

    /**
     * Total biaya = sewa + denda keterlambatan + denda kondisi (rusak/hilang).
     */
    public function totalCost(): int
    {
        return $this->subtotal() + $this->fine_amount + $this->condition_fine;
    }

    public function conditionLabel(): string
    {
        return match ($this->condition) {
            'baik' => 'Baik',
            'rusak' => 'Rusak',
            'hilang' => 'Hilang',
            default => '-',
        };
    }
}
