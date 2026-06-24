<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuditService
{
    /**
     * Log user actions.
     */
    public static function log($action, $model = null, $id = null, array $changes = null)
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'target_type' => $model ? get_class($model) : null,
            'target_id' => $id ?: ($model ? $model->id : null),
            'changes' => $changes ? json_encode($changes) : null,
            'ip_address' => request()->ip(),
        ]);
    }
}
