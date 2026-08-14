<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        $stats = [
            'total_units' => Unit::count(),
            'total_members' => User::where('role', 'user')->count(),
            'active_loans' => Loan::whereIn('status', ['dipinjam', 'terlambat'])->count(),
            'overdue_loans' => Loan::where('status', 'terlambat')->count(),
            'damaged_lost_units' => Unit::whereIn('status', ['rusak', 'hilang'])->count(),
            'unpaid_loans' => Loan::where('payment_status', 'belum_bayar')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function user(Request $request)
    {
        $activeLoansCount = $request->user()->loans()
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->count();

        $hasProfile = $request->user()->profile()->exists();

        return view('dashboard', compact('activeLoansCount', 'hasProfile'));
    }
}
