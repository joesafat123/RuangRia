<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Daftar notifikasi milik user yang login (reminder H-1 / alert keterlambatan).
     * Membuka halaman ini otomatis menandai semua notifikasi sebagai terbaca.
     */
    public function index(Request $request)
    {
        $notifications = $request->user()->notifications()
            ->with('loan.unit')
            ->latest()
            ->paginate(15);

        $request->user()->notifications()->whereNull('read_at')->update(['read_at' => now()]);

        return view('notifications.index', compact('notifications'));
    }
}
