<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLogger
{
    /**
     * Record an audit log entry for sensitive actions.
     */
    public static function log(
        string $action,
        ?Model $target = null,
        array $properties = [],
        ?User $user = null
    ): AuditLog {
        $actorId = $user ? $user->id : Auth::id();

        return AuditLog::create([
            'user_id' => $actorId,
            'action' => $action,
            'target_type' => $target ? get_class($target) : null,
            'target_id' => $target ? $target->getKey() : null,
            'properties' => ! empty($properties) ? $properties : null,
            'ip' => Request::ip() ?: '127.0.0.1',
            'user_agent' => substr((string) Request::userAgent(), 0, 255),
            'created_at' => now(),
        ]);
    }
}
