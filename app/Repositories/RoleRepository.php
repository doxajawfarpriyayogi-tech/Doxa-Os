<?php

namespace App\Repositories;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Team;
use App\Models\TeamHeadAssignment;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class RoleRepository
{
    /**
     * Retrieve paginated roles with filters.
     */
    public function getRolesPaginated(?string $search = null, ?int $teamId = null, ?string $status = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = Role::with(['team', 'permissions'])
            ->withCount(['permissions', 'users']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($teamId)) {
            $query->where('team_id', $teamId);
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        return $query->orderByDesc('is_system_role')
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Find a role with related models.
     */
    public function findById(int $id): Role
    {
        return Role::with(['team', 'permissions', 'users.staffProfile'])->findOrFail($id);
    }

    /**
     * Find a role by slug.
     */
    public function findBySlug(string $slug): ?Role
    {
        return Role::with(['team', 'permissions'])->where('slug', $slug)->first();
    }

    /**
     * Retrieve permissions grouped by module.
     */
    public function getPermissionsGroupedByModule(): \Illuminate\Support\Collection
    {
        return Permission::orderBy('module')
            ->orderBy('name')
            ->get()
            ->groupBy('module');
    }

    /**
     * Retrieve all active teams.
     */
    public function getAllTeams(): Collection
    {
        return Team::where('status', 'active')
            ->orderBy('name')
            ->get();
    }

    /**
     * Retrieve all active staff users for assignment.
     */
    public function getAssignableUsers(): Collection
    {
        return User::with(['staffProfile', 'roles', 'teams'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Retrieve teams with their head assignments.
     */
    public function getTeamsWithHeads(): Collection
    {
        return Team::with(['activeHeadAssignment.user.staffProfile', 'headAssignments.user.staffProfile', 'headAssignments.assigner'])
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
    }
}
