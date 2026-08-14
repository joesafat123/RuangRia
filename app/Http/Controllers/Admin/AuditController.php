<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;

class AuditController extends Controller
{
    /**
     * Tampilkan seluruh rantai audit log + hasil verifikasi integritasnya.
     */
    public function index()
    {
        $rows = AuditLogger::verifyChain();
        $chainValid = collect($rows)->every(fn ($row) => $row['valid']);

        return view('admin.audit.index', compact('rows', 'chainValid'));
    }
}
