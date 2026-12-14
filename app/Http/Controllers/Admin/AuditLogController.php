<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    /**
     * Daftar riwayat tindakan moderasi & operasional admin.
     */
    public function index(Request $request): View
    {
        $q = $request->query('q');
        $q = is_string($q) ? trim($q) : '';

        $action = $request->query('action');
        $action = is_string($action) && isset(AdminAuditLog::ACTION_LABELS[$action]) ? $action : '';

        $logs = AdminAuditLog::query()
            ->with('admin:id,name,email')
            ->when($action !== '', fn ($query) => $query->where('action', $action))
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q): void {
                $like = '%'.addcslashes($q, '%_\\').'%';
                $w->where('reason', 'like', $like)
                    ->orWhere('target_type', 'like', $like)
                    ->orWhere('action', 'like', $like)
                    ->orWhere('ip_address', 'like', $like)
                    ->orWhereHas('admin', fn ($admin) => $admin
                        ->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like));

                if (ctype_digit($q)) {
                    $w->orWhere('target_id', (int) $q);
                }
            }))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.audit-logs', [
            'logs' => $logs,
            'action' => $action,
            'q' => $q,
            'actions' => AdminAuditLog::ACTION_LABELS,
        ]);
    }
}
