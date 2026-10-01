<?php

namespace App\Services;

use App\Models\AuditTrail;
use App\Models\Role;
use App\Models\Team;
use App\Models\TeamHeadAssignment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class RoleService
{
    /**
     * Create a new role with permissions and audit log.
     */
    public function createRole(array $data, array $permissionIds, int $actorId): Role
    {
        return DB::transaction(function () use ($data, $permissionIds, $actorId) {
            $slug = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);

            // Ensure unique slug
            $originalSlug = $slug;
            $counter = 1;
            while (Role::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }

            $role = Role::create([
                'team_id'        => $data['team_id'] ?? null,
                'name'           => $data['name'],
                'slug'           => $slug,
                'description'    => $data['description'] ?? null,
                'is_system_role' => false,
                'status'         => $data['status'] ?? 'active',
                'created_by'     => $actorId,
                'updated_by'     => $actorId,
            ]);

            if (!empty($permissionIds)) {
                $role->permissions()->sync($permissionIds);
            }

            $this->logAudit(
                actorId: $actorId,
                action: 'ROLE_CREATED',
                type: Role::class,
                id: $role->id,
                oldValues: null,
                newValues: [
                    'role'        => $role->toArray(),
                    'permissions' => $permissionIds,
                ]
            );

            return $role;
        });
    }

    /**
     * Update an existing role, its details and permissions.
     */
    public function updateRole(Role $role, array $data, ?array $permissionIds, int $actorId): Role
    {
        return DB::transaction(function () use ($role, $data, $permissionIds, $actorId) {
            $oldRoleData = $role->toArray();
            $oldPermissions = $role->permissions()->pluck('permissions.id')->toArray();

            $updateData = [
                'team_id'     => $data['team_id'] ?? $role->team_id,
                'name'        => $data['name'],
                'description' => $data['description'] ?? null,
                'status'      => $data['status'] ?? $role->status,
                'updated_by'  => $actorId,
            ];

            // Only allow slug updates for non-system roles
            if (!$role->is_system_role && !empty($data['slug'])) {
                $updateData['slug'] = Str::slug($data['slug']);
            }

            $role->update($updateData);

            if ($permissionIds !== null) {
                $role->permissions()->sync($permissionIds);
            }

            $this->logAudit(
                actorId: $actorId,
                action: 'ROLE_UPDATED',
                type: Role::class,
                id: $role->id,
                oldValues: [
                    'role'        => $oldRoleData,
                    'permissions' => $oldPermissions,
                ],
                newValues: [
                    'role'        => $role->fresh()->toArray(),
                    'permissions' => $permissionIds ?? $oldPermissions,
                ]
            );

            return $role;
        });
    }

    /**
     * Soft delete a role. Prevents deleting system roles.
     */
    public function deleteRole(Role $role, int $actorId): bool
    {
        if ($role->is_system_role || $role->slug === 'super-admin') {
            throw new RuntimeException("System Role '{$role->name}' cannot be deleted.");
        }

        return DB::transaction(function () use ($role, $actorId) {
            $oldRoleData = $role->toArray();
            $oldPermissions = $role->permissions()->pluck('permissions.id')->toArray();

            // Detach user associations
            $role->users()->detach();

            $deleted = $role->delete();

            $this->logAudit(
                actorId: $actorId,
                action: 'ROLE_DELETED',
                type: Role::class,
                id: $role->id,
                oldValues: [
                    'role'        => $oldRoleData,
                    'permissions' => $oldPermissions,
                ],
                newValues: null
            );

            return (bool) $deleted;
        });
    }

    /**
     * Sync permissions for a role.
     */
    public function syncPermissions(Role $role, array $permissionIds, int $actorId): void
    {
        DB::transaction(function () use ($role, $permissionIds, $actorId) {
            $oldPermissions = $role->permissions()->pluck('permissions.id')->toArray();

            $role->permissions()->sync($permissionIds);
            $role->update(['updated_by' => $actorId]);

            $this->logAudit(
                actorId: $actorId,
                action: 'ROLE_PERMISSIONS_SYNCED',
                type: Role::class,
                id: $role->id,
                oldValues: ['permission_ids' => $oldPermissions],
                newValues: ['permission_ids' => $permissionIds]
            );
        });
    }

    /**
     * Sync users assigned to a role.
     */
    public function syncUsers(Role $role, array $userIds, int $actorId): void
    {
        DB::transaction(function () use ($role, $userIds, $actorId) {
            $oldUsers = $role->users()->pluck('users.id')->toArray();

            $role->users()->sync($userIds);

            // Also attach users to role's team if set
            if ($role->team_id) {
                foreach ($userIds as $uId) {
                    $user = User::find($uId);
                    if ($user && !$user->teams()->where('team_id', $role->team_id)->exists()) {
                        $user->teams()->attach($role->team_id, [
                            'is_primary' => false,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            $this->logAudit(
                actorId: $actorId,
                action: 'ROLE_USERS_SYNCED',
                type: Role::class,
                id: $role->id,
                oldValues: ['user_ids' => $oldUsers],
                newValues: ['user_ids' => $userIds]
            );
        });
    }

    /**
     * Assign a single user to a role.
     */
    public function assignUser(Role $role, int $targetUserId, int $actorId): void
    {
        DB::transaction(function () use ($role, $targetUserId, $actorId) {
            if (!$role->users()->where('user_id', $targetUserId)->exists()) {
                $role->users()->attach($targetUserId, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Also attach user to role's team if set
                if ($role->team_id) {
                    $user = User::find($targetUserId);
                    if ($user && !$user->teams()->where('team_id', $role->team_id)->exists()) {
                        $user->teams()->attach($role->team_id, [
                            'is_primary' => false,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }

                $this->logAudit(
                    actorId: $actorId,
                    action: 'USER_ASSIGNED_TO_ROLE',
                    type: Role::class,
                    id: $role->id,
                    oldValues: null,
                    newValues: ['user_id' => $targetUserId, 'role_name' => $role->name]
                );
            }
        });
    }

    /**
     * Remove a user from a role.
     */
    public function removeUser(Role $role, int $targetUserId, int $actorId): void
    {
        DB::transaction(function () use ($role, $targetUserId, $actorId) {
            $role->users()->detach($targetUserId);

            $this->logAudit(
                actorId: $actorId,
                action: 'USER_REMOVED_FROM_ROLE',
                type: Role::class,
                id: $role->id,
                oldValues: ['user_id' => $targetUserId, 'role_name' => $role->name],
                newValues: null
            );
        });
    }

    /**
     * Assign or update a Team Head.
     */
    public function assignTeamHead(int $teamId, int $userId, int $assignedBy): TeamHeadAssignment
    {
        return DB::transaction(function () use ($teamId, $userId, $assignedBy) {
            $team = Team::findOrFail($teamId);
            $user = User::findOrFail($userId);

            // Deactivate existing active assignments for this team
            TeamHeadAssignment::where('team_id', $teamId)
                ->where('status', 'active')
                ->update(['status' => 'inactive']);

            // Create new active assignment
            $assignment = TeamHeadAssignment::create([
                'team_id'     => $teamId,
                'user_id'     => $userId,
                'assigned_by' => $assignedBy,
                'assigned_at' => now(),
                'status'      => 'active',
            ]);

            // Ensure user is attached to the team
            if (!$user->teams()->where('team_id', $teamId)->exists()) {
                $user->teams()->attach($teamId, [
                    'is_primary' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $this->logAudit(
                actorId: $assignedBy,
                action: 'TEAM_HEAD_ASSIGNED',
                type: TeamHeadAssignment::class,
                id: $assignment->id,
                oldValues: null,
                newValues: [
                    'team_id'   => $teamId,
                    'team_name' => $team->name,
                    'user_id'   => $userId,
                    'user_name' => $user->name,
                ]
            );

            return $assignment;
        });
    }

    /**
     * Record an audit trail entry.
     */
    protected function logAudit(int $actorId, string $action, string $type, int $id, ?array $oldValues, ?array $newValues): void
    {
        try {
            $actor = User::find($actorId);

            AuditTrail::create([
                'business_id'    => $actor->business_id ?? 1,
                'user_id'        => $actorId,
                'action'         => $action,
                'auditable_type' => $type,
                'auditable_id'   => $id,
                'old_values'     => $oldValues,
                'new_values'     => $newValues,
                'ip_address'     => request()->ip(),
                'user_agent'     => request()->userAgent(),
                'created_at'     => now(),
            ]);
        } catch (\Throwable $e) {
            // Fail safe - do not block the primary operation
        }
    }
}
