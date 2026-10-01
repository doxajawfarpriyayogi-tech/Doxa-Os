<?php

namespace App\Http\Middleware;

use App\Models\AuditTrail;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuditTrailMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Audit sensitive POST, PUT, DELETE requests
        if (Auth::check() && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            try {
                $user = Auth::user();
                $path = $request->path();

                if (!str_contains($path, 'heartbeat') && !str_contains($path, 'activity-ping')) {
                    $resolved = $this->resolveAuditInfo($request->method(), $path);

                    AuditTrail::create([
                        'business_id' => $user->business_id ?? 1,
                        'user_id' => $user->id,
                        'action' => $resolved['action'],
                        'auditable_type' => $resolved['target_type'],
                        'auditable_id' => $resolved['target_id'],
                        'old_values' => null,
                        'new_values' => $request->except(['password', 'password_confirmation', '_token']),
                        'ip_address' => $request->ip(),
                        'user_agent' => $request->userAgent(),
                        'created_at' => now(),
                    ]);
                }
            } catch (\Throwable $e) {
                // Non-blocking
            }
        }

        return $response;
    }

    private function resolveAuditInfo(string $method, string $path): array
    {
        if (str_contains($path, 'staff/worklog')) {
            return ['action' => 'STAFF_WORKLOG_SUBMITTED', 'target_type' => 'StaffWorkLog', 'target_id' => 0];
        }
        if (str_contains($path, 'logout')) {
            return ['action' => 'USER_LOGGED_OUT', 'target_type' => 'UserSession', 'target_id' => 0];
        }
        if (str_contains($path, 'worklogs') && str_contains($path, 'decision')) {
            preg_match('/worklogs\/(\d+)\/decision/', $path, $m);
            return ['action' => 'WORKLOG_DECISION', 'target_type' => 'WorkLogApproval', 'target_id' => (int)($m[1] ?? 0)];
        }
        if (str_contains($path, 'switch-business')) {
            return ['action' => 'SWITCH_BUSINESS_ENTITY', 'target_type' => 'BusinessEntity', 'target_id' => 0];
        }
        if (str_contains($path, 'renewals/scan')) {
            return ['action' => 'RENEWALS_SCAN_TRIGGERED', 'target_type' => 'MaintenanceAsset', 'target_id' => 0];
        }
        if (str_contains($path, 'bugs')) {
            return ['action' => 'BUG_REPORTED', 'target_type' => 'BugTracker', 'target_id' => 0];
        }
        if (str_contains($path, 'smart-cache/clear')) {
            return ['action' => 'SMART_CACHE_PURGED', 'target_type' => 'SystemCache', 'target_id' => 0];
        }
        if (str_contains($path, 'roles/staff')) {
            return ['action' => 'STAFF_ROLE_ASSIGNED', 'target_type' => 'RolePermission', 'target_id' => 0];
        }

        $clean = trim(str_replace('admin/', '', $path), '/');
        $clean = strtoupper(str_replace(['/', '-'], '_', preg_replace('/\/\d+/', '', $clean)));
        return [
            'action' => "{$clean}_{$method}",
            'target_type' => 'WebRequest',
            'target_id' => 0,
        ];
    }
}
