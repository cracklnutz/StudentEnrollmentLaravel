<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = AuditLog::with('admin.user')
            ->when($request->search, function ($query, $search) {
                $query->where('action', 'like', "%{$search}%")
                      ->orWhere('details', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.audit-logs.index', compact('logs'));
    }
}
