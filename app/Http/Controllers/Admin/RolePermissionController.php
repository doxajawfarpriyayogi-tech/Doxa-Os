<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class RolePermissionController extends Controller
{
    /**
     * Exact 9 Leadership / Head Roles + 8 Department Staff Roles
     */
    public static function getRoleDefinitions(): array
    {
        return [
            'heads' => [
                'super_admin'            => 'Super Admin (Owner 360°)',
                'digital_marketing_head' => 'Digital Marketing Head',
                'telecalling_head'       => 'Telecalling Head',
                'backend_head'           => 'Backend Developer Head',
                'frontend_head'          => 'Frontend Developer Head',
                'accounts_head'          => 'Account Section Head',
                'testing_head'           => 'Testing / QA Head',
                'sales_head'             => 'Sales Head',
                'support_head'           => 'Support Head',
            ],
            'staff' => [
                'digital_marketing_staff' => 'Digital Marketing Staff',
                'telecalling_staff'       => 'Telecalling Staff',
                'backend_staff'           => 'Backend Developer Staff',
                'frontend_staff'          => 'Frontend Developer Staff',
                'accounts_staff'          => 'Account Section Staff',
                'testing_staff'           => 'Testing / QA Staff',
                'sales_staff'             => 'Sales Staff',
                'support_staff'           => 'Support Staff',
                'intern'                  => 'Intern',
            ],
        ];
    }

    public static function getAllValidRoles(): array
    {
        $defs = self::getRoleDefinitions();
        return array_merge(array_keys($defs['heads']), array_keys($defs['staff']));
    }

    public static function getScopedRolesForUser(User $user): array
    {
        if ($user->isSuperAdmin()) {
            return self::getRoleDefinitions();
        }

        $role = $user->role;
        if (in_array($role, ['backend_head', 'frontend_head', 'testing_head'])) {
            return [
                'heads' => [
                    'backend_head'  => 'Backend Developer Head',
                    'frontend_head' => 'Frontend Developer Head',
                    'testing_head'  => 'Testing / QA Head',
                ],
                'staff' => [
                    'backend_staff'  => 'Backend Developer Staff',
                    'frontend_staff' => 'Frontend Developer Staff',
                    'testing_staff'  => 'Testing / QA Staff',
                ]
            ];
        }

        if ($role === 'telecalling_head') {
            return [
                'heads' => [
                    'telecalling_head' => 'Telecalling Head',
                ],
                'staff' => [
                    'telecalling_staff' => 'Telecalling Staff',
                ]
            ];
        }

        if ($role === 'accounts_head') {
            return [
                'heads' => [
                    'accounts_head' => 'Account Section Head',
                ],
                'staff' => [
                    'accounts_staff' => 'Account Section Staff',
                ]
            ];
        }

        if ($role === 'digital_marketing_head') {
            return [
                'heads' => [
                    'digital_marketing_head' => 'Digital Marketing Head',
                ],
                'staff' => [
                    'digital_marketing_staff' => 'Digital Marketing Staff',
                ]
            ];
        }

        if ($role === 'sales_head') {
            return [
                'heads' => [
                    'sales_head' => 'Sales Head',
                ],
                'staff' => [
                    'sales_staff' => 'Sales Staff',
                ]
            ];
        }

        if ($role === 'support_head') {
            return [
                'heads' => [
                    'support_head' => 'Support Head',
                ],
                'staff' => [
                    'support_staff' => 'Support Staff',
                ]
            ];
        }

        return self::getRoleDefinitions();
    }

    public function index()
    {
        $user = Auth::user();
        $roleDefs = self::getScopedRolesForUser($user);

        if ($user->isSuperAdmin()) {
            $users = User::with('staffProfile')->latest('id')->paginate(10);
        } else {
            $allowedRoles = array_merge(array_keys($roleDefs['heads']), array_keys($roleDefs['staff']));
            $users = User::with('staffProfile')->whereIn('role', $allowedRoles)->latest('id')->paginate(10);
        }

        $departments = array_values(array_unique(array_merge(
            \App\Models\Team::where('status', 'active')->orderBy('name')->pluck('name')->toArray(),
            [
                'Digital Marketing',
                'Telecalling',
                'Backend Development',
                'Frontend Development',
                'Accounts & Finance',
                'QA & Testing',
                'Sales',
                'Customer Support',
            ]
        )));
        sort($departments);

        return view('admin.roles.index', compact('users', 'roleDefs', 'departments'));
    }

    public function storeStaff(Request $request)
    {
        $currentUser = Auth::user();
        $scopedDefs = self::getScopedRolesForUser($currentUser);
        $allowedRoles = array_merge(array_keys($scopedDefs['heads']), array_keys($scopedDefs['staff']));
        $validRolesStr = implode(',', $allowedRoles);

        $validated = $request->validate([
            'name'          => 'required|string|max:191',
            'email'         => 'required|email|max:191|unique:users,email',
            'phone'         => 'required|string|max:30|unique:users,phone',
            'password'      => 'required|string|min:6',
            'role'          => "required|in:{$validRolesStr}",
            'department'    => 'nullable|string|max:100',
            'designation'   => 'nullable|string|max:100',
            'employee_code' => 'nullable|string|max:50|unique:staff_profiles,employee_code',
            'joining_date'  => 'nullable|date',
        ]);

        $businessId = Session::get('active_business_id', Auth::user()->business_id ?? 1);

        $user = User::create([
            'business_id' => $businessId,
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'phone'       => $validated['phone'],
            'password'    => Hash::make($validated['password']),
            'role'        => $validated['role'],
            'is_active'   => true,
        ]);

        $empCode = $validated['employee_code'] ?? ('EMP-' . rand(1000, 9999));
        while (StaffProfile::where('employee_code', $empCode)->exists()) {
            $empCode = 'EMP-' . rand(1000, 9999);
        }

        StaffProfile::create([
            'user_id'       => $user->id,
            'employee_code' => $empCode,
            'department'    => $validated['department'] ?? 'General',
            'designation'   => $validated['designation'] ?? ucwords(str_replace('_', ' ', $validated['role'])),
            'joining_date'  => $validated['joining_date'] ?? now()->toDateString(),
            'base_salary'   => 0.00,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'role' => $user->role,
                    'role_label' => ucwords(str_replace('_', ' ', $user->role)),
                ],
                'message' => "Staff member '{$user->name}' created successfully!"
            ]);
        }

        return back()->with('success', "Account for '{$user->name}' created successfully with role '{$validated['role']}'.");
    }

    public function updateRole(Request $request, User $user)
    {
        $validRoles = implode(',', self::getAllValidRoles());

        $validated = $request->validate([
            'role'        => "required|in:{$validRoles}",
            'department'  => 'nullable|string|max:100',
            'designation' => 'nullable|string|max:100',
        ]);

        $user->update(['role' => $validated['role']]);

        if ($user->staffProfile) {
            $user->staffProfile->update(array_filter([
                'department'  => $validated['department'] ?? null,
                'designation' => $validated['designation'] ?? null,
            ]));
        }

        return back()->with('success', "Role & Department updated for {$user->name}.");
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', "You cannot deactivate your own Super Admin account.");
        }

        $user->update(['is_active' => !$user->is_active]);
        $statusStr = $user->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Account for {$user->name} has been {$statusStr}.");
    }

    public function updateStaff(Request $request, User $user)
    {
        $validRoles = implode(',', self::getAllValidRoles());

        $validated = $request->validate([
            'name'          => 'required|string|max:191',
            'email'         => "required|email|max:191|unique:users,email,{$user->id}",
            'phone'         => "required|string|max:30|unique:users,phone,{$user->id}",
            'password'      => 'nullable|string|min:6',
            'role'          => "required|in:{$validRoles}",
            'department'    => 'nullable|string|max:100',
            'designation'   => 'nullable|string|max:100',
            'employee_code' => "nullable|string|max:50|unique:staff_profiles,employee_code," . ($user->staffProfile->id ?? 'NULL'),
            'joining_date'  => 'nullable|date',
        ]);

        $userData = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role'  => $validated['role'],
        ];

        if (!empty($validated['password'])) {
            $userData['password'] = Hash::make($validated['password']);
        }

        $user->update($userData);

        if ($user->staffProfile) {
            $user->staffProfile->update(array_filter([
                'department'    => $validated['department'] ?? null,
                'designation'   => $validated['designation'] ?? null,
                'employee_code' => $validated['employee_code'] ?? null,
                'joining_date'  => $validated['joining_date'] ?? null,
            ]));
        } else {
            StaffProfile::create([
                'user_id'       => $user->id,
                'employee_code' => $validated['employee_code'] ?? ('EMP-' . rand(1000, 9999)),
                'department'    => $validated['department'] ?? 'General',
                'designation'   => $validated['designation'] ?? ucwords(str_replace('_', ' ', $validated['role'])),
                'joining_date'  => $validated['joining_date'] ?? now()->toDateString(),
                'base_salary'   => 0.00,
            ]);
        }

        return back()->with('success', "Member '{$user->name}' updated successfully.");
    }

    public function destroyStaff(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', "You cannot delete your own logged-in account.");
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', "Member '{$name}' has been permanently removed.");
    }
}
