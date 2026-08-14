<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Setiap hari jam 00:05, otomatis tandai peminjaman yang lewat batas waktu
// sebagai "terlambat" tanpa perlu admin klik apa pun.
Schedule::command('loans:mark-overdue')->dailyAt('00:05');

// Setiap hari jam 08:00, kirim reminder H-1 ke anggota & alert keterlambatan ke admin.
Schedule::command('loans:send-reminders')->dailyAt('08:00');
