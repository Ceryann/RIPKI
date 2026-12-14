<?php

namespace App\Services;

use App\Models\AdminAuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AdminAuditLogger
{
    /**
     * Catat tindakan admin ke tabel admin_audit_logs.
     *
     * @param  array<string, mixed>  $metadata
     */
    public function log(
        User $admin,
        string $action,
        Model|string $target,
        ?string $reason = null,
        array $metadata = [],
        ?Request $request = null,
    ): AdminAuditLog {
        if ($target instanceof Model) {
            $targetType = class_basename($target);
            $key = $target->getKey();
            $targetId = is_numeric($key) ? (int) $key : null;
        } else {
            $targetType = $target;
            $targetId = null;
        }

        $activeRequest = $request ?? (app()->bound('request') ? request() : null);
        $ipAddress = $activeRequest instanceof Request ? $activeRequest->ip() : null;
        $cleanReason = $reason !== null && trim($reason) !== '' ? trim($reason) : null;

        return AdminAuditLog::create([
            'admin_id' => $admin->getKey(),
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'reason' => $cleanReason,
            'metadata' => $metadata !== [] ? $metadata : null,
            'ip_address' => $ipAddress,
            'created_at' => now(),
        ]);
    }
}
