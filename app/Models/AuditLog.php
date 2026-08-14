<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'loan_id',
        'event',
        'payload',
        'prev_hash',
        'hash',
    ];

    protected $casts = [
        'payload' => 'array',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * Hitung ulang hash dari isi baris ini (dipakai untuk verifikasi integritas).
     */
    public function computeHash(): string
    {
        return hash('sha256', $this->prev_hash.json_encode($this->payload).$this->event.$this->created_at);
    }
}
