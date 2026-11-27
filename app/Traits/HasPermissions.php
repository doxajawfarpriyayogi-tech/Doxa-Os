<?php

namespace App\Traits;

use App\Models\Role;
use Illuminate\Support\Facades\DB;

trait HasPermissions
{
    protected ?array $cachedPermissionsList = null;

    /**
     * Determine if user has the Super Admin role.
     */
    public function isSuperAdmin(): bool
    {
        if ($this->role === 'super_admin') {
            return true;
        }

        return $this->hasRole('super-admin') || $this->hasRole('Super Admin');
    }

    /**
     * Check if user has a specific role (by slug or name).
     */
    public function hasRole(string|Role $role): bool
    {
        $roleSlug = $role instanceof Role ? $role->slug : $role;

        // Match legacy role column
        if ($this->role === $roleSlug || str_replace('_', '-', (string) $this->role) === $roleSlug) {
            return true;
        }

        if ($this->relationLoaded('roles')) {
            return $this->roles->contains(function ($r) use ($roleSlug) {
                return $r->slug === $roleSlug || strtolower($r->name) === strtolower($roleSlug);
            });
        }

        return $this->roles()->where(function ($q) use ($roleSlug) {
            $q->where('slug', $roleSlug)->orWhere('name', $roleSlug);
        })->exists();
    }

    /**
     * Check if user has a specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        // Base universal permissions granted to all active staff, interns, and department heads
        if (in_array($permission, [
            'dashboard.view',
            'reminder.view',
            'reminder.create',
            'reminder.complete',
            'training.view',
        ], true)) {
            return true;
        }

        $permissions = $this->getCachedPermissions();
        if (in_array($permission, $permissions, true)) {
            return true;
        }

        if (in_array($permission, ['lead.create', 'lead.edit', 'campaign.delete', 'social-media.delete'], true) && (
            $this->hasRole('digital_marketing_head') || 
            $this->hasRole('digital-marketing-admin')
        )) {
            return true;
        }

        if ($permission === 'accounts.view' && (
            $this->hasRole('accounts_head') || 
            $this->hasRole('accounts_staff') || 
            $this->hasRole('accounts-admin') ||
            in_array('expense.view', $permissions, true) || 
            in_array('invoice.view', $permissions, true)
        )) {
            return true;
        }

        return false;
    }

    /**
     * Check if user has ANY of the given permissions.
     */
    public function hasAnyPermission(array $permissions): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        foreach ($permissions as $perm) {
            if ($this->hasPermission($perm)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if user has ALL of the given permissions.
     */
    public function hasAllPermissions(array $permissions): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        foreach ($permissions as $perm) {
            if (!$this->hasPermission($perm)) {
                return false;
            }
        }

        return true;
    }

    /**
     * In-memory cached permissions for this user instance.
     */
    public function getCachedPermissions(): array
    {
        if ($this->cachedPermissionsList !== null) {
            return $this->cachedPermissionsList;
        }

        if ($this->relationLoaded('roles')) {
            $perms = collect();
            foreach ($this->roles as $r) {
                if ($r->relationLoaded('permissions')) {
                    $perms = $perms->merge($r->permissions->pluck('slug'));
                }
            }
            if ($perms->isNotEmpty()) {
                $this->cachedPermissionsList = $perms->unique()->values()->toArray();
                return $this->cachedPermissionsList;
            }
        }

        $this->cachedPermissionsList = DB::table('permissions')
            ->join('role_permissions', 'permissions.id', '=', 'role_permissions.permission_id')
            ->join('user_roles', 'role_permissions.role_id', '=', 'user_roles.role_id')
            ->where('user_roles.user_id', $this->id)
            ->pluck('permissions.slug')
            ->unique()
            ->values()
            ->toArray();

        return $this->cachedPermissionsList;
    }

    /**
     * Clear in-memory cached permissions.
     */
    public function flushCachedPermissions(): void
    {
        $this->cachedPermissionsList = null;
    }

    /**
     * Legacy / backward compatibility methods.
     */
    public function isTeamHead(): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if ($this->teamHeadAssignments()->where('status', 'active')->exists()) {
            return true;
        }

        return in_array($this->role, [
            'super_admin',
            'admin',
            'digital_marketing_head',
            'telecalling_head',
            'backend_head',
            'frontend_head',
            'accounts_head',
            'testing_head',
            'sales_head',
            'support_head',
        ], true);
    }

    public function isAdmin(): bool
    {
        return $this->isTeamHead();
    }

    public function isAccountsStaff(): bool
    {
        return $this->hasPermission('invoice.view') || in_array($this->role, ['super_admin', 'accounts_head', 'accounts_staff', 'sub_admin_accounts', 'accountant'], true);
    }

    public function isDeveloper(): bool
    {
        return $this->hasPermission('project.view') || in_array($this->role, ['super_admin', 'backend_head', 'frontend_head', 'backend_staff', 'frontend_staff', 'developer'], true);
    }

    public function isTelecaller(): bool
    {
        return $this->hasPermission('telecalling.view') || in_array($this->role, ['super_admin', 'telecalling_head', 'telecalling_staff', 'sales_head', 'sales_staff', 'telecaller'], true);
    }

    public function canAccessModule(string $module): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        // 1. Dynamic RBAC check
        $perms = $this->getCachedPermissions();
        if (!empty($perms)) {
            foreach ($perms as $p) {
                if (str_starts_with($p, $module . '.') || $p === $module) {
                    return true;
                }
            }
        }

        // 2. Fallback legacy role matrix
        $allHeads = [
            'super_admin',
            'admin',
            'digital_marketing_head',
            'telecalling_head',
            'backend_head',
            'frontend_head',
            'accounts_head',
            'testing_head',
            'sales_head',
            'support_head',
        ];

        $matrix = [
            'dashboard' => array_merge($allHeads, [
                'digital_marketing_staff',
                'telecalling_staff',
                'backend_staff',
                'frontend_staff',
                'accounts_staff',
                'testing_staff',
                'sales_staff',
                'support_staff',
                'telecaller',
                'developer',
                'accountant',
                'intern',
            ]),
            'leads' => [
                'super_admin',
                'admin',
                'digital_marketing_head',
                'digital_marketing_staff',
                'telecalling_head',
                'telecalling_staff',
                'sales_head',
                'sales_staff',
                'telecaller',
                'digital_marketing',
            ],
            'telecalling' => [
                'super_admin',
                'admin',
                'telecalling_head',
                'telecalling_staff',
                'sales_head',
                'sales_staff',
                'telecaller',
            ],
            'quotations' => [
                'super_admin',
                'admin',
                'accounts_head',
                'accounts_staff',
                'sales_head',
                'sales_staff',
                'telecalling_head',
                'sub_admin_accounts',
                'accountant',
            ],
            'invoices' => [
                'super_admin',
                'admin',
                'accounts_head',
                'accounts_staff',
                'sub_admin_accounts',
                'accountant',
            ],
            'payments' => [
                'super_admin',
                'admin',
                'accounts_head',
                'accounts_staff',
                'sub_admin_accounts',
                'accountant',
            ],
            'expenses' => [
                'super_admin',
                'admin',
                'accounts_head',
                'accounts_staff',
                'sub_admin_accounts',
                'accountant',
            ],
            'projects' => [
                'super_admin',
                'admin',
                'backend_head',
                'frontend_head',
                'backend_staff',
                'frontend_staff',
                'developer',
            ],
            'bugs' => [
                'super_admin',
                'admin',
                'testing_head',
                'testing_staff',
            ],
            'tickets' => [
                'super_admin',
                'admin',
                'support_head',
                'support_staff',
                'backend_head',
                'frontend_head',
            ],
            'task_approvals' => $allHeads,
            'staff_reports' => $allHeads,
            'staff_attendance' => array_merge($allHeads, [
                'digital_marketing_staff',
                'telecalling_staff',
                'backend_staff',
                'frontend_staff',
                'accounts_staff',
                'testing_staff',
                'sales_staff',
                'support_staff',
                'telecaller',
                'developer',
                'accountant',
            ]),
            'renewals' => [
                'super_admin',
                'admin',
                'accounts_head',
                'support_head',
                'sub_admin_accounts',
            ],
            'partners' => [
                'super_admin',
                'admin',
                'sales_head',
            ],
            'audit_trails' => ['super_admin'],
            'businesses' => ['super_admin'],
        ];

        return in_array($this->role, $matrix[$module] ?? [], true);
    }
}
