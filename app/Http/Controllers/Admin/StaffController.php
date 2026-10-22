<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\StaffProfile;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class StaffController extends Controller
{
    /**
     * Display a listing of staff and intern directory.
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->hasPermission('staff.view'), 403, 'Zero-Trust RBAC: Access Denied to Staff Directory.');

        $search = $request->query('search');
        $department = $request->query('department');
        $teamId = $request->filled('team_id') ? (int) $request->query('team_id') : null;
        $type = $request->query('type'); // 'intern' or null

        $query = User::with(['staffProfile', 'roles', 'teams'])
            ->latest('id');

        $authUser = auth()->user();
        $isSuperAdmin = $authUser->isSuperAdmin();

        $headTeam = null;

        // Strict Department / Team Isolation: Non-Super Admins can ONLY see their own team's staff & interns
        if (!$isSuperAdmin) {
            $headAssignment = \App\Models\TeamHeadAssignment::where('user_id', $authUser->id)
                ->where('status', 'active')
                ->first();
            $headTeam = $headAssignment ? $headAssignment->team : $authUser->teams->first();
            $myTeamId = $headTeam ? $headTeam->id : null;

            if ($myTeamId) {
                $query->where(function ($q) use ($myTeamId, $authUser) {
                    $q->whereHas('teams', fn($tq) => $tq->where('teams.id', $myTeamId));

                    if ($authUser->role === 'backend_head') {
                        $q->orWhere('role', 'like', '%backend%')
                          ->orWhereHas('staffProfile', fn($sq) => $sq->where('department', 'like', '%Backend%'));
                    } elseif ($authUser->role === 'digital_marketing_head') {
                        $q->orWhere('role', 'like', '%digital_marketing%')
                          ->orWhereHas('staffProfile', fn($sq) => $sq->where('department', 'like', '%Marketing%'));
                    } elseif ($authUser->role === 'telecalling_head') {
                        $q->orWhere('role', 'like', '%telecalling%')
                          ->orWhereHas('staffProfile', fn($sq) => $sq->where('department', 'like', '%Telecalling%'));
                    } elseif ($authUser->role === 'accounts_head') {
                        $q->orWhere('role', 'like', '%accounts%')
                          ->orWhereHas('staffProfile', fn($sq) => $sq->where('department', 'like', '%Accounts%'));
                    } elseif ($authUser->role === 'sales_head') {
                        $q->orWhere('role', 'like', '%sales%')
                          ->orWhereHas('staffProfile', fn($sq) => $sq->where('department', 'like', '%Sales%'));
                    } elseif ($authUser->role === 'testing_head') {
                        $q->orWhere('role', 'like', '%testing%')
                          ->orWhereHas('staffProfile', fn($sq) => $sq->where('department', 'like', '%QA%')->orWhere('department', 'like', '%Testing%'));
                    } elseif ($authUser->role === 'support_head') {
                        $q->orWhere('role', 'like', '%support%')
                          ->orWhereHas('staffProfile', fn($sq) => $sq->where('department', 'like', '%Support%'));
                    }
                });

                // Enforce strict negative isolation from other departments
                if ($authUser->role === 'backend_head') {
                    $query->where('role', 'not like', '%digital_marketing%')
                          ->where('role', 'not like', '%telecalling%')
                          ->where('role', 'not like', '%accounts%')
                          ->where('role', 'not like', '%sales%')
                          ->where('role', 'not like', '%testing%')
                          ->whereDoesntHave('staffProfile', fn($sq) => $sq->whereIn('department', ['Digital Marketing', 'Telecalling', 'Accounts & Finance', 'Sales', 'QA & Testing', 'Customer Support']));
                } elseif ($authUser->role === 'digital_marketing_head') {
                    $query->where('role', 'not like', '%backend%')
                          ->where('role', 'not like', '%telecalling%')
                          ->where('role', 'not like', '%accounts%')
                          ->where('role', 'not like', '%sales%')
                          ->where('role', 'not like', '%testing%')
                          ->whereDoesntHave('staffProfile', fn($sq) => $sq->whereIn('department', ['Backend Development', 'Telecalling', 'Accounts & Finance', 'Sales', 'QA & Testing', 'Customer Support']));
                } elseif ($authUser->role === 'telecalling_head') {
                    $query->where('role', 'not like', '%backend%')
                          ->where('role', 'not like', '%digital_marketing%')
                          ->where('role', 'not like', '%accounts%')
                          ->where('role', 'not like', '%sales%')
                          ->where('role', 'not like', '%testing%');
                } elseif ($authUser->role === 'support_head') {
                    $query->where('role', 'not like', '%backend%')
                          ->where('role', 'not like', '%digital_marketing%')
                          ->where('role', 'not like', '%accounts%')
                          ->where('role', 'not like', '%sales%')
                          ->where('role', 'not like', '%testing%')
                          ->where('role', 'not like', '%telecalling%');
                }
            } else {
                $userDept = $authUser->staffProfile?->department;
                if ($userDept) {
                    $query->whereHas('staffProfile', fn($sq) => $sq->where('department', $userDept));
                }
            }
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhereHas('staffProfile', function ($sq) use ($search) {
                      $sq->where('employee_code', 'like', "%{$search}%")
                         ->orWhere('designation', 'like', "%{$search}%")
                         ->orWhere('department', 'like', "%{$search}%");
                  });
            });
        }

        if (!empty($department)) {
            $query->whereHas('staffProfile', fn($q) => $q->where('department', $department));
        }

        if (!empty($teamId)) {
            $query->whereHas('teams', fn($q) => $q->where('teams.id', $teamId));
        }

        if ($type === 'intern') {
            $query->where(function ($q) {
                $q->where('role', 'like', '%intern%')
                  ->orWhereHas('staffProfile', function ($sq) {
                      $sq->where('designation', 'like', '%intern%')
                         ->orWhere('department', 'like', '%intern%');
                  });
            });
        } else {
            $query->where(function ($q) {
                $q->where('role', 'not like', '%intern%')
                  ->whereDoesntHave('staffProfile', function ($sq) {
                      $sq->where('designation', 'like', '%intern%')
                         ->orWhere('department', 'like', '%intern%');
                  });
            });
        }

        $users = $query->paginate(10)->withQueryString();

        if (!$isSuperAdmin) {
            $departments = $headTeam 
                ? \App\Models\StaffProfile::whereHas('user.teams', fn($t) => $t->where('teams.id', $headTeam->id))->whereNotNull('department')->where('department', '!=', '')->distinct()->pluck('department')->toArray()
                : [];
            if (empty($departments) && $authUser->staffProfile?->department) {
                $departments = [$authUser->staffProfile->department];
            }
            if (empty($departments)) {
                $departments = [$headTeam?->name ?? 'General'];
            }
            $teams = $headTeam ? collect([$headTeam]) : collect();
            $roles = $headTeam ? Role::where('team_id', $headTeam->id)->orWhere('slug', 'like', "%{$headTeam->slug}%")->get() : collect();
        } else {
            $departments = [
                'Digital Marketing',
                'Telecalling',
                'Backend Development',
                'Frontend Development',
                'Accounts & Finance',
                'QA & Testing',
                'Sales',
                'Customer Support',
                'Internship / Trainee',
            ];
            $teams = Team::where('status', 'active')->orderBy('name')->get();
            $roles = Role::where('status', 'active')->orderBy('name')->get();
        }

        return view('admin.staff.index', compact('users', 'departments', 'teams', 'roles', 'search', 'department', 'teamId', 'type', 'headTeam'));
    }

    /**
     * Store a new staff member.
     */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->hasPermission('staff.create') || auth()->user()->hasPermission('staff.assign') || auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Access Denied to Create Staff.');

        $validated = $request->validate([
            'name'          => 'required|string|max:191',
            'email'         => 'required|email|max:191|unique:users,email',
            'phone'         => 'required|string|max:30|unique:users,phone',
            'password'      => 'required|string|min:6',
            'role_id'       => 'nullable|exists:roles,id',
            'team_id'       => 'nullable|exists:teams,id',
            'department'    => 'nullable|string|max:100',
            'designation'   => 'nullable|string|max:100',
            'employee_code' => 'nullable|string|max:50|unique:staff_profiles,employee_code',
            'joining_date'  => 'nullable|date',
        ]);

        // Non-Super Admins can only create staff within their own assigned team & department
        $managedTeam = null;
        if (!auth()->user()->isSuperAdmin()) {
            $authUser = auth()->user();
            $headAssignment = \App\Models\TeamHeadAssignment::where('user_id', $authUser->id)->where('status', 'active')->first();
            $managedTeam = $headAssignment ? $headAssignment->team : $authUser->teams->first();
            
            $teamId = $managedTeam ? $managedTeam->id : 5;
            $teamRole = Role::where('team_id', $teamId)->first();

            $validated['team_id'] = $teamId;
            $validated['role_id'] = $validated['role_id'] ?? ($teamRole ? $teamRole->id : 5);
            $validated['department'] = $validated['department'] ?? ($authUser->staffProfile?->department ?? ($managedTeam ? $managedTeam->name : 'Development'));
        }

        $businessId = Session::get('active_business_id', Auth::user()->business_id ?? 1);

        $isIntern = $request->input('type') === 'intern' || $request->query('type') === 'intern' || str_contains(strtolower($request->input('designation', '')), 'intern');

        $roleModel = !empty($validated['role_id']) ? Role::find($validated['role_id']) : null;
        $legacyRole = $isIntern ? 'intern' : ($roleModel ? str_replace('-', '_', $roleModel->slug) : 'telecalling_staff');

        $user = User::create([
            'business_id' => $businessId,
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'phone'       => $validated['phone'],
            'password'    => Hash::make($validated['password']),
            'role'        => $legacyRole,
            'is_active'   => true,
        ]);

        // Attach RBAC Role
        if ($roleModel) {
            $user->roles()->attach($roleModel->id);
        }

        // Attach Team
        if (!empty($validated['team_id'])) {
            $user->teams()->attach($validated['team_id'], ['is_primary' => true]);
        }

        $empPrefix = $isIntern ? 'INT-' : 'EMP-';
        $empCode = $validated['employee_code'] ?? ($empPrefix . rand(1000, 9999));
        while (StaffProfile::where('employee_code', $empCode)->exists()) {
            $empCode = $empPrefix . rand(1000, 9999);
        }

        $defaultDesignation = $isIntern 
            ? (!empty($managedTeam) ? "{$managedTeam->name} Intern" : 'Trainee Intern') 
            : ($roleModel ? $roleModel->name : (!empty($managedTeam) ? "{$managedTeam->name} Specialist" : 'Staff Specialist'));

        StaffProfile::create([
            'user_id'       => $user->id,
            'employee_code' => $empCode,
            'department'    => $validated['department'] ?? (!empty($managedTeam) ? $managedTeam->name : 'General'),
            'designation'   => !empty($validated['designation']) ? $validated['designation'] : $defaultDesignation,
            'joining_date'  => $validated['joining_date'] ?? now()->toDateString(),
            'base_salary'   => 0.00,
        ]);

        return back()->with('success', "Staff member '{$user->name}' created and profile saved successfully.");
    }

    /**
     * Update an existing staff member.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('staff.edit') || auth()->user()->hasPermission('staff.assign'), 403, 'Zero-Trust RBAC: Access Denied to Edit Staff.');

        $validated = $request->validate([
            'name'          => 'required|string|max:191',
            'email'         => 'required|email|max:191|unique:users,email,' . $user->id,
            'phone'         => 'required|string|max:30|unique:users,phone,' . $user->id,
            'password'      => 'nullable|string|min:6',
            'role_id'       => 'nullable|exists:roles,id',
            'team_id'       => 'nullable|exists:teams,id',
            'department'    => 'nullable|string|max:100',
            'designation'   => 'nullable|string|max:100',
            'employee_code' => 'nullable|string|max:50',
            'is_active'     => 'nullable|boolean',
        ]);

        $userData = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ];

        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        if (isset($validated['is_active'])) {
            $userData['is_active'] = (bool)$validated['is_active'];
        }

        $roleModel = !empty($validated['role_id']) ? Role::find($validated['role_id']) : null;
        if ($roleModel) {
            $user->roles()->sync([$roleModel->id]);
            $userData['role'] = str_replace('-', '_', $roleModel->slug);
        }

        $user->update($userData);

        if (!empty($validated['team_id'])) {
            $user->teams()->sync([$validated['team_id'] => ['is_primary' => true]]);
        }

        $profile = StaffProfile::firstOrNew(['user_id' => $user->id]);
        if (!empty($validated['employee_code'])) {
            $profile->employee_code = $validated['employee_code'];
        }
        $profile->department = $validated['department'] ?? ($profile->department ?? 'General');
        $profile->designation = $validated['designation'] ?? ($profile->designation ?? ($roleModel ? $roleModel->name : 'Staff Member'));
        $profile->save();

        return back()->with('success', "Member '{$user->name}' details updated successfully.");
    }

    /**
     * Toggle active status of a staff member.
     */
    public function toggleStatus(User $user)
    {
        if (auth()->check()) {
            abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('staff.edit') || auth()->user()->hasPermission('staff.assign'), 403, 'Zero-Trust RBAC: Access Denied to Toggle Staff Status.');
        }

        if (Auth::id() && $user->id === Auth::id()) {
            if (request()->expectsJson() || request()->ajax()) {
                return response()->json(['success' => false, 'message' => "You cannot deactivate your own logged-in account."], 422);
            }
            return back()->with('error', "You cannot deactivate your own logged-in account.");
        }

        $user->update(['is_active' => !$user->is_active]);
        $statusStr = $user->is_active ? 'activated' : 'deactivated';

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => (bool)$user->is_active,
                'status_label' => $user->is_active ? 'Active' : 'Inactive',
                'message' => "Account for {$user->name} has been {$statusStr}."
            ]);
        }

        return back()->with('success', "Account for {$user->name} has been {$statusStr}.");
    }

    /**
     * Delete a staff user.
     */
    public function destroy(User $user): RedirectResponse
    {
        abort_unless(auth()->user()->hasPermission('staff.delete'), 403, 'Zero-Trust RBAC: Access Denied.');

        if ($user->id === Auth::id()) {
            return back()->with('error', "You cannot delete your own logged-in account.");
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', "Staff member '{$name}' has been removed.");
    }
}
