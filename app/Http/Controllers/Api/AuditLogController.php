<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;

class AuditLogController extends Controller
{
    // GET /api/admin/audit-log  (newest first)
    public function index()
    {
        return AuditLog::with('user')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(100) // keeps the response small on slow connections
            ->get()
            ->map(fn (AuditLog $log) => [
                'id' => 'log-'.$log->id,
                'at' => $log->created_at->toIso8601ZuluString(),
                'actor' => $log->user?->name ?? 'Deleted user',
                'action' => $log->action,
                'target' => $log->details['target'] ?? null,
                'detail' => $log->details['detail'] ?? '',
            ]);
    }
}
