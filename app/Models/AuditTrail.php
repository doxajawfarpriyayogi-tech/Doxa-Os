<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditTrail extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'business_id',
        'user_id',
        'action',
        'auditable_type',
        'auditable_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * Get clean, human-readable action badge label and color
     */
    public function getFormattedActionAttribute(): array
    {
        $action = $this->action ?? 'SYSTEM_EVENT';

        $map = [
            'ROLE_CREATED' => ['label' => 'ROLE CREATED', 'class' => 'badge-pill-green'],
            'ROLE_DELETED' => ['label' => 'ROLE DELETED', 'class' => 'badge-pill-red'],
            'USER_ASSIGNED_TO_ROLE' => ['label' => 'USER ASSIGNED TO ROLE', 'class' => 'badge-pill-blue'],
            'USER_REMOVED_FROM_ROLE' => ['label' => 'USER REMOVED FROM ROLE', 'class' => 'badge-pill-red'],
            'TEAM_HEAD_ASSIGNED' => ['label' => 'TEAM HEAD ASSIGNED', 'class' => 'badge-pill-purple'],
            'STAFF_WORKLOG_SUBMITTED' => ['label' => 'WORKLOG SUBMITTED', 'class' => 'badge-pill-blue'],
            'USER_LOGGED_OUT' => ['label' => 'USER LOGGED OUT', 'class' => 'badge-pill-amber'],
            'WORKLOG_DECISION' => ['label' => 'WORKLOG REVIEWED', 'class' => 'badge-pill-purple'],
            'SWITCH_BUSINESS_ENTITY' => ['label' => 'SWITCH ENTITY', 'class' => 'badge-pill-purple'],
            'RENEWALS_SCAN_TRIGGERED' => ['label' => 'RENEWALS SCAN', 'class' => 'badge-pill-blue'],
            'BUG_REPORTED' => ['label' => 'BUG REPORTED', 'class' => 'badge-pill-red'],
            'SMART_CACHE_PURGED' => ['label' => 'CACHE PURGED', 'class' => 'badge-pill-amber'],
            'STAFF_ROLE_ASSIGNED' => ['label' => 'STAFF ROLE ASSIGNED', 'class' => 'badge-pill-blue'],
            'STAFF_ROLE_UPDATED' => ['label' => 'STAFF ROLE UPDATED', 'class' => 'badge-pill-blue'],
            'ROLE_STATUS_TOGGLED' => ['label' => 'ROLE STATUS TOGGLED', 'class' => 'badge-pill-slate'],
            'ROLE_PERMISSIONS_UPDATED' => ['label' => 'ROLE PERMISSIONS UPDATED', 'class' => 'badge-pill-purple'],
            'PROJECT_MILESTONE_CREATED' => ['label' => 'MILESTONE ADDED', 'class' => 'badge-pill-blue'],
            // HTTP Request raw action mappings
            'POST admin/staff/worklog' => ['label' => 'WORKLOG SUBMITTED', 'class' => 'badge-pill-blue'],
            'POST admin/logout' => ['label' => 'USER LOGGED OUT', 'class' => 'badge-pill-amber'],
            'POST admin/switch-business' => ['label' => 'SWITCH ENTITY', 'class' => 'badge-pill-purple'],
            'POST admin/renewals/scan' => ['label' => 'RENEWALS SCAN', 'class' => 'badge-pill-blue'],
            'POST admin/bugs' => ['label' => 'BUG REPORTED', 'class' => 'badge-pill-red'],
            'POST admin/smart-cache/clear' => ['label' => 'CACHE PURGED', 'class' => 'badge-pill-amber'],
            'POST admin/roles/staff' => ['label' => 'STAFF ROLE ASSIGNED', 'class' => 'badge-pill-blue'],
            'POST admin/roles/1/update' => ['label' => 'ROLE PERMISSIONS UPDATED', 'class' => 'badge-pill-purple'],
            'PUT admin/roles/staff/7' => ['label' => 'STAFF ROLE UPDATED', 'class' => 'badge-pill-blue'],
            'PATCH admin/roles/6/toggle-status' => ['label' => 'ROLE STATUS TOGGLED', 'class' => 'badge-pill-slate'],
            'POST admin/tasks/worklogs/1/decision' => ['label' => 'WORKLOG REVIEWED', 'class' => 'badge-pill-purple'],
        ];

        if (isset($map[$action])) {
            return $map[$action];
        }

        // Dynamic route patterns
        if (preg_match('#worklogs/\d+/decision#i', $action)) {
            return ['label' => 'WORKLOG REVIEWED', 'class' => 'badge-pill-purple'];
        }
        if (preg_match('#roles/\d+/toggle-status#i', $action)) {
            return ['label' => 'ROLE STATUS TOGGLED', 'class' => 'badge-pill-slate'];
        }
        if (preg_match('#roles/staff/\d+#i', $action)) {
            return ['label' => 'STAFF ROLE UPDATED', 'class' => 'badge-pill-blue'];
        }
        if (preg_match('#roles/\d+/update#i', $action)) {
            return ['label' => 'ROLE PERMISSIONS UPDATED', 'class' => 'badge-pill-purple'];
        }
        if (preg_match('#projects/\d+/milestones#i', $action)) {
            return ['label' => 'MILESTONE ADDED', 'class' => 'badge-pill-blue'];
        }

        // Eloquent Model Lifecycle Events
        if ($action === 'CREATED') {
            $model = class_basename($this->auditable_type ?? 'Record');
            return ['label' => strtoupper($model) . ' CREATED', 'class' => 'badge-pill-green'];
        }
        if ($action === 'UPDATED') {
            $model = class_basename($this->auditable_type ?? 'Record');
            return ['label' => strtoupper($model) . ' UPDATED', 'class' => 'badge-pill-blue'];
        }
        if ($action === 'DELETED') {
            $model = class_basename($this->auditable_type ?? 'Record');
            return ['label' => strtoupper($model) . ' DELETED', 'class' => 'badge-pill-red'];
        }

        // General HTTP fallback: "POST admin/xyz" -> "XYZ ACTION"
        if (preg_match('/^(POST|PUT|PATCH|DELETE)\s+admin\/(.*)$/i', $action, $m)) {
            $endpoint = strtoupper(str_replace(['/', '-'], ' ', preg_replace('/\/\d+/', '', $m[2])));
            return ['label' => trim($endpoint), 'class' => 'badge-pill-blue'];
        }

        return ['label' => strtoupper(str_replace('_', ' ', $action)), 'class' => 'badge-pill-slate'];
    }

    /**
     * Get clean, human-readable target model and ID
     */
    public function getFormattedTargetAttribute(): array
    {
        $type = $this->auditable_type;
        $id = $this->auditable_id;

        if ($type === 'HTTP_REQUEST' || empty($type)) {
            $action = $this->action;
            if (str_contains($action, 'staff/worklog') || str_contains($action, 'worklogs')) {
                return ['model' => 'StaffWorkLog', 'id' => $id > 0 ? "#{$id}" : ''];
            }
            if (str_contains($action, 'logout')) {
                return ['model' => 'UserSession', 'id' => ''];
            }
            if (str_contains($action, 'switch-business')) {
                return ['model' => 'BusinessEntity', 'id' => ''];
            }
            if (str_contains($action, 'renewals')) {
                return ['model' => 'MaintenanceAsset', 'id' => ''];
            }
            if (str_contains($action, 'bugs')) {
                return ['model' => 'BugTracker', 'id' => $id > 0 ? "#{$id}" : ''];
            }
            if (str_contains($action, 'smart-cache')) {
                return ['model' => 'SystemCache', 'id' => ''];
            }
            if (str_contains($action, 'roles')) {
                return ['model' => 'RolePermission', 'id' => $id > 0 ? "#{$id}" : ''];
            }
            if (str_contains($action, 'projects')) {
                return ['model' => 'ProjectMilestone', 'id' => $id > 0 ? "#{$id}" : ''];
            }
            return ['model' => 'WebRequest', 'id' => ''];
        }

        $baseModel = class_basename($type);
        return [
            'model' => $baseModel,
            'id' => $id > 0 ? "#{$id}" : ''
        ];
    }
}
