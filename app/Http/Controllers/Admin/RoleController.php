<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoleRequest;
use App\Http\Requests\Admin\UpdateRoleRequest;
use App\Models\Role;
use App\Repositories\RoleRepository;
use App\Services\RoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(
        protected RoleRepository $roleRepository,
        protected RoleService $roleService
    ) {}

    /**
     * Display a paginated listing of roles with search and filters.
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->hasPermission('role.view'), 403, 'Zero-Trust RBAC: Access Denied to Role Management.');

        $search = $request->query('search');
        $teamId = $request->filled('team_id') ? (int) $request->query('team_id') : null;
        $status = $request->query('status');

        $roles = $this->roleRepository->getRolesPaginated($search, $teamId, $status, 15);
        $teams = $this->roleRepository->getAllTeams();

        return view('admin.roles.index', compact('roles', 'teams', 'search', 'teamId', 'status'));
    }

    /**
     * Show the form for creating a new role.
     */
    public function create(): View
    {
        abort_unless(auth()->user()->hasPermission('role.create'), 403, 'Zero-Trust RBAC: Access Denied to Create Role.');

        $teams = $this->roleRepository->getAllTeams();
        $permissionsByModule = $this->roleRepository->getPermissionsGroupedByModule();
        $canAssignPermissions = auth()->user()->hasPermission('role.assign-permission');

        return view('admin.roles.create', compact('teams', 'permissionsByModule', 'canAssignPermissions'));
    }

    /**
     * Store a newly created role in database.
     */
    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $canAssignPermissions = auth()->user()->hasPermission('role.assign-permission');
        $permissionIds = $canAssignPermissions ? $request->input('permissions', []) : [];

        $role = $this->roleService->createRole(
            $request->validated(),
            $permissionIds,
            auth()->id()
        );

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Role '{$role->name}' created successfully with " . count($permissionIds) . " permissions.");
    }

    /**
     * Display the specified role details and permission matrix.
     */
    public function show(Role $role): View
    {
        abort_unless(auth()->user()->hasPermission('role.view'), 403, 'Zero-Trust RBAC: Access Denied.');

        $role->load(['team', 'permissions', 'users.staffProfile']);
        $permissionsByModule = $role->permissions->groupBy('module');

        return view('admin.roles.show', compact('role', 'permissionsByModule'));
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role): View
    {
        abort_unless(auth()->user()->hasPermission('role.edit'), 403, 'Zero-Trust RBAC: Access Denied to Edit Role.');

        $teams = $this->roleRepository->getAllTeams();
        $permissionsByModule = $this->roleRepository->getPermissionsGroupedByModule();
        $rolePermissionIds = $role->permissions()->pluck('permissions.id')->toArray();
        $canAssignPermissions = auth()->user()->hasPermission('role.assign-permission');

        return view('admin.roles.edit', compact('role', 'teams', 'permissionsByModule', 'rolePermissionIds', 'canAssignPermissions'));
    }

    /**
     * Update the specified role in database.
     */
    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $canAssignPermissions = auth()->user()->hasPermission('role.assign-permission');
        $permissionIds = $canAssignPermissions ? $request->input('permissions', []) : null;

        $this->roleService->updateRole(
            $role,
            $request->validated(),
            $permissionIds,
            auth()->id()
        );

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Role '{$role->name}' updated successfully.");
    }

    /**
     * Remove the specified role.
     */
    public function destroy(Role $role): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('role.delete'), 403, 'Zero-Trust RBAC: Access Denied to Delete Role.');

        if ($role->slug === 'super-admin') {
            return back()->with('error', "The master 'Super Admin' role is root-protected and cannot be deleted.");
        }

        try {
            $name = $role->name;
            $this->roleService->deleteRole($role, auth()->id());
            return redirect()
                ->route('admin.roles.index')
                ->with('success', "Role '{$name}' deleted successfully.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Manage permissions specifically for a role.
     */
    public function permissions(Role $role): View
    {
        abort_unless(auth()->user()->hasPermission('role.assign-permission'), 403, 'Zero-Trust RBAC: Access Denied to Manage Permissions.');

        $permissionsByModule = $this->roleRepository->getPermissionsGroupedByModule();
        $rolePermissionIds = $role->permissions()->pluck('permissions.id')->toArray();

        return view('admin.roles.edit', [
            'role'                 => $role,
            'teams'                => $this->roleRepository->getAllTeams(),
            'permissionsByModule' => $permissionsByModule,
            'rolePermissionIds'    => $rolePermissionIds,
            'canAssignPermissions' => true,
        ]);
    }

    /**
     * Update permissions specifically for a role.
     */
    public function updatePermissions(Request $request, Role $role): RedirectResponse
    {
        abort_unless(auth()->user()->hasPermission('role.assign-permission'), 403, 'Zero-Trust RBAC: Access Denied.');

        $validated = $request->validate([
            'permissions'   => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $permissionIds = $validated['permissions'] ?? [];
        $this->roleService->syncPermissions($role, $permissionIds, auth()->id());

        return back()->with('success', "Permissions for '{$role->name}' synchronized successfully (" . count($permissionIds) . " active).");
    }

    /**
     * Show the staff assignment page for a role.
     */
    public function users(Role $role): View
    {
        abort_unless(auth()->user()->hasPermission('staff.assign') || auth()->user()->hasPermission('role.edit'), 403, 'Zero-Trust RBAC: Access Denied.');

        $role->load(['users.staffProfile', 'team']);
        $allStaff = $this->roleRepository->getAssignableUsers();
        $teams = $this->roleRepository->getAllTeams();
        $allRoles = Role::orderBy('name')->get();

        return view('admin.roles.assign-users', compact('role', 'allStaff', 'teams', 'allRoles'));
    }

    /**
     * Assign or remove staff members from a role.
     */
    public function updateUsers(Request $request, Role $role): RedirectResponse
    {
        abort_unless(auth()->user()->hasPermission('staff.assign') || auth()->user()->hasPermission('role.edit'), 403, 'Zero-Trust RBAC: Access Denied.');

        $action = $request->input('action', 'sync');

        if ($action === 'assign') {
            $request->validate(['user_id' => 'required|exists:users,id']);
            $this->roleService->assignUser($role, (int) $request->input('user_id'), auth()->id());
            return back()->with('success', "Staff assigned to '{$role->name}'.");
        }

        if ($action === 'remove') {
            $request->validate(['user_id' => 'required|exists:users,id']);
            $this->roleService->removeUser($role, (int) $request->input('user_id'), auth()->id());
            return back()->with('success', "Staff removed from '{$role->name}'.");
        }

        // Bulk sync
        $validated = $request->validate([
            'user_ids'   => 'nullable|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $this->roleService->syncUsers($role, $validated['user_ids'] ?? [], auth()->id());
        return back()->with('success', "Assigned staff for '{$role->name}' updated successfully.");
    }

    /**
     * Super Admin: Team Heads Management.
     */
    public function teamHeads(): View
    {
        abort_unless(auth()->user()->hasPermission('team.assign-head') || auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Access Denied.');

        $teams = $this->roleRepository->getTeamsWithHeads();
        $allStaff = $this->roleRepository->getAssignableUsers();

        return view('admin.team-heads.index', compact('teams', 'allStaff'));
    }

    /**
     * Assign a user as the Head of a specific team.
     */
    public function assignTeamHead(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->hasPermission('team.assign-head') || auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Access Denied.');

        $validated = $request->validate([
            'team_id' => 'required|exists:teams,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $assignment = $this->roleService->assignTeamHead(
            (int) $validated['team_id'],
            (int) $validated['user_id'],
            auth()->id()
        );

        return back()->with('success', "Team Head assigned successfully for {$assignment->team->name}.");
    }

    /**
     * Toggle active/inactive status of a role.
     */
    public function toggleStatus(Role $role)
    {
        abort_unless(auth()->user()->hasPermission('role.edit') || auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Access Denied.');

        if ($role->is_system_role) {
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['success' => false, 'message' => "System Role '{$role->name}' is protected and status cannot be modified."], 422);
            }
            return back()->with('error', "System Role '{$role->name}' is protected and status cannot be modified.");
        }

        $newStatus = ($role->status === 'active') ? 'inactive' : 'active';
        $role->update(['status' => $newStatus]);

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'status_label' => ucfirst($newStatus),
                'message' => "Role '{$role->name}' is now {$newStatus}."
            ]);
        }

        return back()->with('success', "Role '{$role->name}' status updated to {$newStatus}.");
    }
}
