<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Carbon;

class AuditLogger
{
    /**
     * Catat satu event ke buku besar (ledger) yang saling berantai lewat hash.
     * hash = sha256(prev_hash + payload + event + timestamp)
     */
    public static function record(string $event, array $payload, ?int $loanId = null): AuditLog
    {
        $prevHash = AuditLog::query()->latest('id')->value('hash');
        $timestamp = Carbon::now();

        $hash = hash('sha256', $prevHash.json_encode($payload).$event.$timestamp);

        return AuditLog::create([
            'loan_id' => $loanId,
            'event' => $event,
            'payload' => $payload,
            'prev_hash' => $prevHash,
            'hash' => $hash,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
    }

    /**
     * Verifikasi seluruh rantai. Mengembalikan array of ['log' => AuditLog, 'valid' => bool].
     */
    public static function verifyChain()
    {
        $logs = AuditLog::orderBy('id')->get();
        $expectedPrev = null;
        $rows = [];

        foreach ($logs as $log) {
            $recomputed = hash('sha256', $log->prev_hash.json_encode($log->payload).$log->event.$log->created_at);
            $valid = $recomputed === $log->hash && $log->prev_hash === $expectedPrev;
            $rows[] = ['log' => $log, 'valid' => $valid];
            $expectedPrev = $log->hash;
        }

        return $rows;
    }
}
