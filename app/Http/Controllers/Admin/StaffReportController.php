<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaskWorkLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class StaffReportController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = auth()->user();
        $isSuperAdminOrAdmin = $currentUser->isSuperAdmin() || in_array($currentUser->role, ['super_admin', 'admin'], true);
        $isTeamHead = $currentUser->isTeamHead();
        $isManager = $isSuperAdminOrAdmin || $isTeamHead;

        $date = $request->get('date', Carbon::today()->toDateString());
        $roleFilter = $request->get('role'); // 'head', 'staff', 'intern'
        $userId = $request->get('user_id');
        $search = $request->get('search');

        $query = TaskWorkLog::with(['user.staffProfile', 'task.project', 'media', 'approval.reviewer'])
            ->whereDate('work_date', $date);

        // 1. Regular Staff & Interns: ONLY their own daily reports
        if (!$isManager) {
            $query->where('user_id', $currentUser->id);
            $userId = $currentUser->id;
            $roleFilter = null;
            $allStaff = collect([$currentUser]);
        } 
        // 2. Team Heads: Strictly scoped to their own team's staff, interns & themselves
        elseif (!$isSuperAdminOrAdmin && $isTeamHead) {
            $teamSubordinates = $currentUser->getAssignableStaffAndInterns();
            $allStaff = $teamSubordinates->push($currentUser)->unique('id')->sortBy('name')->values();
            $allowedUserIds = $allStaff->pluck('id')->toArray();

            if ($userId && in_array((int)$userId, $allowedUserIds, true)) {
                $query->where('user_id', (int)$userId);
            } else {
                $query->whereIn('user_id', $allowedUserIds);
                if ($userId) {
                    $userId = null; // reset if invalid for this team
                }
            }

            if ($roleFilter === 'head') {
                $query->whereHas('user', function ($u) {
                    $u->where('role', 'like', '%_head%');
                });
            } elseif ($roleFilter === 'staff') {
                $query->whereHas('user', function ($u) {
                    $u->where('role', 'like', '%_staff%')->orWhereIn('role', ['developer', 'telecaller', 'staff']);
                });
            } elseif ($roleFilter === 'intern') {
                $query->whereHas('user', function ($u) {
                    $u->where('role', 'intern');
                });
            }
        } 
        // 3. Super Admin & Executive Admin: Full company-wide visibility
        else {
            if ($userId) {
                $query->where('user_id', (int)$userId);
            }

            if ($roleFilter === 'head') {
                $query->whereHas('user', function ($u) {
                    $u->where('role', 'like', '%_head%');
                });
            } elseif ($roleFilter === 'staff') {
                $query->whereHas('user', function ($u) {
                    $u->where('role', 'like', '%_staff%')->orWhereIn('role', ['developer', 'telecaller', 'staff']);
                });
            } elseif ($roleFilter === 'intern') {
                $query->whereHas('user', function ($u) {
                    $u->where('role', 'intern');
                });
            }

            $allStaff = User::where('is_active', true)
                ->where(function ($q) {
                    $q->where('role', 'like', '%_head%')
                      ->orWhere('role', 'like', '%_staff%')
                      ->orWhere('role', 'intern')
                      ->orWhereIn('role', ['admin', 'super_admin', 'developer', 'telecaller', 'staff'])
                      ->orWhereHas('staffProfile');
                })
                ->orderBy('name')
                ->get();
        }

        if ($search) {
            $trimmed = trim($search);
            $query->where(function ($q) use ($trimmed) {
                $q->whereHas('user', function ($u) use ($trimmed) {
                    $u->where('name', 'like', "%{$trimmed}%")
                      ->orWhere('email', 'like', "%{$trimmed}%");
                })->orWhereHas('task', function ($t) use ($trimmed) {
                    $t->where('title', 'like', "%{$trimmed}%");
                });
            });
        }

        // Calculate counts before status filter so KPI cards always reflect full stats
        $totalCount = (clone $query)->count();
        $approvedCount = (clone $query)->where('status', 'APPROVED')->count();
        $pendingCount = (clone $query)->where('status', '!=', 'APPROVED')->count();

        // 4. Clickable KPI Status Filter ('approved', 'pending')
        $statusFilter = $request->get('status');
        if ($statusFilter === 'approved') {
            $query->where('status', 'APPROVED');
        } elseif ($statusFilter === 'pending') {
            $query->where('status', '!=', 'APPROVED');
        }

        $staffReports = $query->latest('submitted_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.staff.reports', compact(
            'staffReports',
            'date',
            'allStaff',
            'roleFilter',
            'userId',
            'search',
            'statusFilter',
            'totalCount',
            'approvedCount',
            'pendingCount',
            'isManager'
        ));
    }
}
