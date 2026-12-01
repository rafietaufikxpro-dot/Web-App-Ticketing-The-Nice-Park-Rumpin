<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Tampilkan riwayat log aktivitas karyawan & administrator (Eager Loading).
     */
    public function index(Request $request): View
    {
        $actionFilter = (string) $request->query('action', '');

        $logs = ActivityLog::with('user')
            ->when($actionFilter !== '', fn ($q) => $q->where('action', 'like', $actionFilter.'%'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.activity-logs.index', compact('logs', 'actionFilter'));
    }
}
