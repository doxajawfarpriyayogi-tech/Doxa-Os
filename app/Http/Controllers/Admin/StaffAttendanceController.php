<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StaffActivityLog;
use App\Models\StaffAttendance;
use App\Models\Team;
use App\Models\User;
use App\DTOs\Attendance\HeartbeatPingDTO;
use App\Repositories\StaffRepository;
use App\Services\Staff\IdleTimeTrackerService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class StaffAttendanceController extends Controller
{
    public function __construct(
        protected StaffRepository $staffRepository,
        protected IdleTimeTrackerService $idleService
    ) {}

    public function index(Request $request)
    {
        $selectedDate = $request->get('date', Carbon::today()->toDateString());
        $filter = $request->get('filter'); // 'punched_in', 'active', 'idle'
        $department = $request->get('department');
        $status = $request->get('status');
        $search = $request->get('search');

        // Totals across all records for the selected date
        $baseDateQuery = StaffAttendance::whereDate('date', $selectedDate);
        $totalPunchedIn = (clone $baseDateQuery)->count();
        $totalActiveSecs = (clone $baseDateQuery)->sum('total_active_seconds');
        $totalIdleSecs = (clone $baseDateQuery)->sum('total_idle_seconds');
        $activeHrs = round($totalActiveSecs / 3600, 1);
        $idleHrs = round($totalIdleSecs / 3600, 1);

        $query = StaffAttendance::with(['user.staffProfile', 'user.teams'])
            ->whereDate('date', $selectedDate);

        // Filter based on clicked KPI box
        if ($filter === 'active') {
            $query->where('total_active_seconds', '>', 0);
        } elseif ($filter === 'idle') {
            $query->where('total_idle_seconds', '>', 0);
        } elseif ($filter === 'punched_in') {
            $query->whereNotNull('login_time');
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($department) {
            $query->whereHas('user.staffProfile', function ($sp) use ($department) {
                $sp->where('department', $department);
            });
        }

        if ($search) {
            $trimmedSearch = trim($search);
            $query->whereHas('user', function ($u) use ($trimmedSearch) {
                $u->where('name', 'like', "%{$trimmedSearch}%")
                  ->orWhere('email', 'like', "%{$trimmedSearch}%")
                  ->orWhereHas('staffProfile', function ($sp) use ($trimmedSearch) {
                      $sp->where('employee_code', 'like', "%{$trimmedSearch}%")
                         ->orWhere('department', 'like', "%{$trimmedSearch}%")
                         ->orWhere('designation', 'like', "%{$trimmedSearch}%");
                  });
            });
        }

        $attendances = $query->paginate(15)->withQueryString();

        $dbTeams = Team::where('status', 'active')->pluck('name')->toArray();
        $profDepts = \App\Models\StaffProfile::whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->pluck('department')
            ->toArray();
        $departments = collect(array_values(array_unique(array_merge($dbTeams, $profDepts))))->sort()->values();

        $activeStaff = User::where('last_heartbeat_at', '>=', now()->subMinutes(3))->get();
        $recentPings = StaffActivityLog::with('user')->latest('ping_time')->take(20)->get();

        return view('admin.staff.attendance', compact(
            'attendances',
            'selectedDate',
            'activeStaff',
            'recentPings',
            'filter',
            'totalPunchedIn',
            'activeHrs',
            'idleHrs',
            'department',
            'departments',
            'status',
            'search'
        ));
    }

    public function activityLogs(StaffAttendance $attendance)
    {
        /** @var \App\Models\User|null $authUser */
        $authUser = Auth::user();
        if (!$authUser || !$authUser->isSuperAdmin()) {
            abort(403, 'Only Super Admin can view laptop activity logs.');
        }

        $attendance->load('user.staffProfile');
        $date = $attendance->date instanceof Carbon
            ? $attendance->date->toDateString()
            : Carbon::parse($attendance->date)->toDateString();

        $logs = StaffActivityLog::where('user_id', $attendance->user_id)
            ->whereDate('ping_time', $date)
            ->orderBy('ping_time')
            ->get();

        $summary = $logs
            ->groupBy(fn ($log) => trim((string) ($log->window_title ?: 'Unknown Window')))
            ->map(function ($group, $title) {
                $totalPings = $group->count();
                $activePings = $group->where('is_active', true)->count();
                $idlePings = $totalPings - $activePings;
                $first = $group->first()->ping_time;
                $last = $group->last()->ping_time;

                return [
                    'window_title'    => $title,
                    'total_pings'     => $totalPings,
                    'active_pings'    => $activePings,
                    'idle_pings'      => $idlePings,
                    'estimated_mins'  => round(($totalPings * 30) / 60, 1),
                    'first_seen'      => $first ? $first->format('h:i A') : '--',
                    'last_seen'       => $last ? $last->format('h:i A') : '--',
                ];
            })
            ->sortByDesc('total_pings')
            ->values();

        return response()->json([
            'staff_name'        => $attendance->user->name ?? 'Staff Member',
            'staff_email'       => $attendance->user->email ?? '',
            'department'        => $attendance->user->staffProfile->department ?? 'Operations',
            'date'              => $date,
            'laptop_on'         => $attendance->login_time ? $attendance->login_time->format('h:i:s A') : '--:--',
            'laptop_off'        => $attendance->logout_time ? $attendance->logout_time->format('h:i:s A') : '--:--',
            'device_status'     => $attendance->device_status ?? ($attendance->is_session_closed ? 'OFFLINE' : 'ONLINE'),
            'is_session_closed' => (bool) $attendance->is_session_closed,
            'last_source'       => $attendance->last_source ?? $attendance->login_device ?? 'N/A',
            'active_hours'      => round($attendance->total_active_seconds / 3600, 2) . ' hrs',
            'idle_hours'        => round($attendance->total_idle_seconds / 3600, 2) . ' hrs',
            'total_logs'        => $logs->count(),
            'summary'           => $summary,
            'logs'              => $logs->map(fn ($log) => [
                'time'         => $log->ping_time ? $log->ping_time->format('h:i:s A') : '--',
                'is_active'    => (bool) $log->is_active,
                'window_title' => $log->window_title ?: 'Unknown Window',
                'ip_address'   => $log->ip_address ?: '-',
            ])->values(),
        ]);
    }

    public function report(Request $request)
    {
        $selectedMonth = $request->get('month', Carbon::now()->format('Y-m'));
        $teamId = $request->get('team_id');
        $department = $request->get('department');
        $status = $request->get('status');
        $search = $request->get('search');

        $carbonMonth = Carbon::createFromFormat('Y-m', $selectedMonth);
        $daysInMonth = $carbonMonth->daysInMonth;
        $startDate = $carbonMonth->copy()->startOfMonth()->toDateString();
        $endDate = $carbonMonth->copy()->endOfMonth()->toDateString();

        $staffQuery = User::where('is_active', true)
            ->whereHas('staffProfile')
            ->with(['staffProfile', 'teams', 'attendances']);

        if ($teamId) {
            $staffQuery->whereHas('teams', function ($q) use ($teamId) {
                $q->where('teams.id', $teamId);
            });
        }

        if ($department) {
            $staffQuery->whereHas('staffProfile', function ($sp) use ($department) {
                $sp->where('department', $department);
            });
        }

        if ($status === 'PRESENT') {
            $staffQuery->whereHas('attendance', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate])->whereIn('status', ['PRESENT', 'HALF_DAY']);
            });
        } elseif ($status === 'HALF_DAY') {
            $staffQuery->whereHas('attendance', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate])->where('status', 'HALF_DAY');
            });
        } elseif ($status === 'ON_LEAVE') {
            $staffQuery->whereHas('attendance', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate])->where('status', 'ON_LEAVE');
            });
        } elseif ($status === 'ABSENT') {
            $staffQuery->whereDoesntHave('attendance', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('date', [$startDate, $endDate])->whereIn('status', ['PRESENT', 'HALF_DAY']);
            });
        }

        if ($search) {
            $trimmedSearch = trim($search);
            $staffQuery->where(function ($q) use ($trimmedSearch) {
                $q->where('name', 'like', "%{$trimmedSearch}%")
                  ->orWhere('email', 'like', "%{$trimmedSearch}%")
                  ->orWhereHas('staffProfile', function ($sp) use ($trimmedSearch) {
                      $sp->where('employee_code', 'like', "%{$trimmedSearch}%")
                         ->orWhere('department', 'like', "%{$trimmedSearch}%")
                         ->orWhere('designation', 'like', "%{$trimmedSearch}%");
                  });
            });
        }

        $staffList = $staffQuery->orderBy('name', 'asc')->get();

        // Get all attendance records in this month
        $attendances = StaffAttendance::whereBetween('date', [$startDate, $endDate])
            ->get();

        // Build attendance matrix map: [userId][dayNumber] => status
        $matrix = [];
        $userStats = [];
        $totalActiveCompanySecs = 0;
        $totalPresentAggregate = 0;
        $totalPossibleAttendance = 0;

        foreach ($staffList as $staff) {
            $userAttendances = $attendances->where('user_id', $staff->id);
            $userDayMap = [];
            $present = 0;
            $half = 0;
            $leave = 0;
            $activeSecs = 0;

            foreach ($userAttendances as $att) {
                $dayNum = (int) Carbon::parse($att->date)->format('j');
                $userDayMap[$dayNum] = [
                    'status' => $att->status,
                    'active_hrs' => round($att->total_active_seconds / 3600, 1),
                ];

                if ($att->status === 'PRESENT') $present++;
                elseif ($att->status === 'HALF_DAY') $half++;
                elseif ($att->status === 'ON_LEAVE') $leave++;

                $activeSecs += $att->total_active_seconds;
            }

            $totalActiveCompanySecs += $activeSecs;
            $effectivePresent = $present + ($half * 0.5);
            $absent = max(0, $daysInMonth - ($effectivePresent + $leave));
            $attendanceRate = $daysInMonth > 0 ? round(($effectivePresent / $daysInMonth) * 100, 1) : 0;

            $totalPresentAggregate += $effectivePresent;
            $totalPossibleAttendance += $daysInMonth;

            $matrix[$staff->id] = $userDayMap;
            $userStats[$staff->id] = [
                'present' => $present,
                'half' => $half,
                'leave' => $leave,
                'absent' => $absent,
                'active_hours' => round($activeSecs / 3600, 1),
                'rate' => $attendanceRate,
            ];
        }

        $overallRate = $totalPossibleAttendance > 0 ? round(($totalPresentAggregate / $totalPossibleAttendance) * 100, 1) : 0;
        $totalActiveCompanyHrs = round($totalActiveCompanySecs / 3600, 1);
        $teams = Team::where('status', 'active')->get();
        $dbTeams = Team::where('status', 'active')->pluck('name')->toArray();
        $profDepts = \App\Models\StaffProfile::whereNotNull('department')
            ->where('department', '!=', '')
            ->distinct()
            ->pluck('department')
            ->toArray();
        $departments = collect(array_values(array_unique(array_merge($dbTeams, $profDepts))))->sort()->values();

        // Month options for dropdown
        $monthOptions = [];
        for ($i = 0; $i < 12; $i++) {
            $m = Carbon::now()->subMonths($i);
            $monthOptions[$m->format('Y-m')] = $m->format('F Y');
        }

        return view('admin.staff.attendance-report', compact(
            'staffList',
            'matrix',
            'userStats',
            'selectedMonth',
            'daysInMonth',
            'carbonMonth',
            'overallRate',
            'totalActiveCompanyHrs',
            'teamId',
            'department',
            'departments',
            'status',
            'search',
            'teams',
            'monthOptions'
        ));
    }

    public function markAttendance(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'status' => 'required|in:PRESENT,HALF_DAY,ABSENT,ON_LEAVE',
            'user_id' => 'required',
        ]);

        $date = $request->input('date');
        $status = $request->input('status');
        $userId = $request->input('user_id');
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);

        $activeSecs = match ($status) {
            'PRESENT' => 8 * 3600,
            'HALF_DAY' => 4 * 3600,
            default => 0,
        };

        $loginTime = in_array($status, ['PRESENT', 'HALF_DAY'])
            ? Carbon::parse($date)->setTime(10, 0, 0)
            : null;

        $logoutTime = $status === 'PRESENT'
            ? Carbon::parse($date)->setTime(18, 0, 0)
            : ($status === 'HALF_DAY' ? Carbon::parse($date)->setTime(14, 0, 0) : null);

        if ($userId === 'all') {
            $users = User::where('is_active', true)
                ->whereHas('staffProfile')
                ->get();

            foreach ($users as $u) {
                StaffAttendance::updateOrCreate(
                    [
                        'user_id' => $u->id,
                        'date' => $date,
                    ],
                    [
                        'business_id' => $businessId,
                        'status' => $status,
                        'login_time' => $loginTime,
                        'logout_time' => $logoutTime,
                        'total_active_seconds' => $activeSecs,
                        'total_idle_seconds' => 0,
                        'is_logout_locked' => false,
                    ]
                );
            }
            $msg = "Attendance marked as {$status} for all " . $users->count() . " active staff for date: {$date}";
        } else {
            $user = User::findOrFail($userId);
            StaffAttendance::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'date' => $date,
                ],
                [
                    'business_id' => $businessId,
                    'status' => $status,
                    'login_time' => $loginTime,
                    'logout_time' => $logoutTime,
                    'total_active_seconds' => $activeSecs,
                    'total_idle_seconds' => 0,
                    'is_logout_locked' => false,
                ]
            );
            $msg = "Attendance for {$user->name} marked as {$status} on {$date}";
        }

        return redirect()->back()->with('success', $msg);
    }

    public function destroy(StaffAttendance $attendance)
    {
        $userName = $attendance->user->name ?? 'Staff';
        $date = $attendance->date ? (is_string($attendance->date) ? $attendance->date : $attendance->date->format('Y-m-d')) : 'Selected Date';
        $attendance->delete();

        return redirect()->back()->with('success', "Attendance record for {$userName} on {$date} deleted successfully.");
    }

    /**
     * Record Chrome Tab / Browser Window Close as Logout Time.
     */
    public function recordTabClose(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated'], 401);
        }

        $now = now();
        $today = Carbon::today()->toDateString();
        $businessId = (int) Session::get('active_business_id', $user->business_id ?? 1);

        // Update user last heartbeat
        $user->update(['last_heartbeat_at' => $now]);

        // Find or create today's attendance record
        $attendance = StaffAttendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($attendance) {
            $attendance->update([
                'logout_time' => $now,
            ]);
        } else {
            $attendance = StaffAttendance::create([
                'business_id' => $businessId,
                'user_id' => $user->id,
                'date' => $today,
                'login_time' => $now,
                'logout_time' => $now,
                'total_active_seconds' => 30,
                'total_idle_seconds' => 0,
                'status' => 'PRESENT',
                'login_ip' => $request->ip(),
                'login_device' => $request->userAgent(),
                'is_logout_locked' => false,
            ]);
        }

        StaffActivityLog::create([
            'user_id' => $user->id,
            'ping_time' => $now,
            'is_active' => false,
            'window_title' => 'Browser / Chrome Tab Closed',
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Chrome tab close recorded as logout time.',
            'logout_time' => $now->format('h:i A'),
            'timestamp' => $now->toDateTimeString(),
        ]);
    }

    /**
     * Web session periodic heartbeat (30s) delegated to IdleTimeTrackerService
     * to prevent double-counting when DoxaOS Windows Desktop Agent is also active.
     */
    public function heartbeat(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthenticated'], 401);
        }

        $now = now();
        $isActive = $request->boolean('is_active', true);
        $windowTitle = $request->input('window', 'DoxaOS Web');
        $businessId = (int) Session::get('active_business_id', $user->business_id ?? 1);

        $dto = new HeartbeatPingDTO(
            userId: $user->id,
            isActive: $isActive,
            windowTitle: $windowTitle,
            ipAddress: $request->ip()
        );

        $attendance = $this->idleService->recordPing($dto, 'web', $businessId);

        return response()->json([
            'status'        => 'acknowledged',
            'ping_time'     => $now->toDateTimeString(),
            'logout_time'   => ($attendance?->logout_time ?? $now)->format('h:i A'),
            'device_status' => $attendance?->device_status ?? ($isActive ? 'ONLINE' : 'IDLE'),
        ]);
    }
}
