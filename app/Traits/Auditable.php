<?php

namespace App\Traits;

use App\Models\AuditTrail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function (Model $model) {
            self::logAuditEvent($model, 'CREATED', null, $model->getAttributes());
        });

        static::updated(function (Model $model) {
            $old = $model->getOriginal();
            $new = $model->getChanges();
            self::logAuditEvent($model, 'UPDATED', $old, $new);
        });

        static::deleted(function (Model $model) {
            self::logAuditEvent($model, 'DELETED', $model->getOriginal(), null);
        });
    }

    protected static function logAuditEvent(Model $model, string $action, ?array $old, ?array $new): void
    {
        try {
            AuditTrail::create([
                'business_id' => $model->business_id ?? (Auth::check() ? Auth::user()->business_id : null),
                'user_id' => Auth::id(),
                'action' => $action,
                'auditable_type' => get_class($model),
                'auditable_id' => $model->getKey() ?? 0,
                'old_values' => $old,
                'new_values' => $new,
                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Silently continue if audit log table not yet migrated during setup
        }
    }
}
