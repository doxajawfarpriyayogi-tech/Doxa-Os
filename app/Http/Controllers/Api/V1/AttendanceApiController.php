<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\Attendance\HeartbeatPingDTO;
use App\Http\Controllers\Controller;
use App\Models\StaffAttendance;
use App\Models\User;
use App\Services\Staff\IdleTimeTrackerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AttendanceApiController extends Controller
{
    public function __construct(protected IdleTimeTrackerService $idleService) {}

    /**
     * Today's attendance for authenticated user.
     */
    public function today(Request $request): JsonResponse
    {
        $user = $request->user();
        $today = Carbon::today()->toDateString();

        $attendance = StaffAttendance::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        return response()->json([
            'status'     => 'success',
            'attendance' => $attendance,
        ]);
    }

    /**
     * Send heartbeat ping to track active / idle time.
     */
    public function heartbeat(Request $request): JsonResponse
    {
        $user = $request->user();
        $isActive = $request->boolean('is_active', true);
        $windowTitle = $request->input('window', 'Flutter App / Browser');

        $dto = new HeartbeatPingDTO(
            userId: $user->id,
            isActive: $isActive,
            windowTitle: $windowTitle,
            ipAddress: $request->ip()
        );

        $this->idleService->recordPing($dto);

        return response()->json([
            'status'    => 'acknowledged',
            'ping_time' => now()->toDateTimeString(),
        ]);
    }

    /**
     * Get Daily Staff Attendance list with KPIs and filters.
     */
    public function daily(Request $request): JsonResponse
    {
        $selectedDate = $request->get('date', Carbon::today()->toDateString());
        $department = $request->get('department');
        $status = $request->get('status');
        $filter = $request->get('filter'); // 'active', 'idle', 'punched_in'
        $search = $request->get('search');

        // Totals across all records for the selected date
        $baseDateQuery = StaffAttendance::whereDate('date', $selectedDate);
        $totalPunchedIn = (clone $baseDateQuery)->count();
        $totalActiveSecs = (clone $baseDateQuery)->sum('total_active_seconds');
        $totalIdleSecs = (clone $baseDateQuery)->sum('total_idle_seconds');

        $query = StaffAttendance::with(['user.staffProfile', 'user.teams'])
            ->whereDate('date', $selectedDate);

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

        $perPage = min((int)$request->get('per_page', 15), 100);
        $attendances = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'date'   => $selectedDate,
            'kpis'   => [
                'total_punched_in'     => $totalPunchedIn,
                'total_active_seconds' => $totalActiveSecs,
                'total_active_hours'   => round($totalActiveSecs / 3600, 1),
                'total_idle_seconds'   => $totalIdleSecs,
                'total_idle_hours'     => round($totalIdleSecs / 3600, 1),
            ],
            'data' => $attendances,
        ]);
    }

    /**
     * Get Monthly Attendance Matrix & Staff Analytics Report.
     */
    public function report(Request $request): JsonResponse
    {
        $selectedMonth = $request->get('month', Carbon::now()->format('Y-m'));
        $teamId = $request->get('team_id');
        $department = $request->get('department');
        $search = $request->get('search');

        $carbonMonth = Carbon::createFromFormat('Y-m', $selectedMonth);
        $daysInMonth = $carbonMonth->daysInMonth;
        $startDate = $carbonMonth->copy()->startOfMonth()->toDateString();
        $endDate = $carbonMonth->copy()->endOfMonth()->toDateString();

        $staffQuery = User::where('is_active', true)
            ->whereHas('staffProfile')
            ->with(['staffProfile', 'teams']);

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

        $attendances = StaffAttendance::whereBetween('date', [$startDate, $endDate])->get();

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
                    'status'     => $att->status,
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
            $userStats[] = [
                'user_id'          => $staff->id,
                'name'             => $staff->name,
                'email'            => $staff->email,
                'department'       => $staff->staffProfile->department ?? 'General',
                'designation'      => $staff->staffProfile->designation ?? 'Staff',
                'present_days'     => $present,
                'half_days'        => $half,
                'leave_days'       => $leave,
                'absent_days'      => $absent,
                'active_hours'     => round($activeSecs / 3600, 1),
                'attendance_rate'  => $attendanceRate,
                'days'             => $userDayMap,
            ];
        }

        $overallRate = $totalPossibleAttendance > 0 ? round(($totalPresentAggregate / $totalPossibleAttendance) * 100, 1) : 0;

        return response()->json([
            'status' => 'success',
            'month'  => $selectedMonth,
            'summary' => [
                'total_employees'          => $staffList->count(),
                'days_in_month'            => $daysInMonth,
                'overall_attendance_rate'  => $overallRate,
                'total_company_work_hours' => round($totalActiveCompanySecs / 3600, 1),
            ],
            'data' => $userStats,
        ]);
    }

    /**
     * Mark or update attendance for one or all employees.
     */
    public function mark(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date'    => 'required|date',
            'status'  => 'required|in:PRESENT,HALF_DAY,ABSENT,ON_LEAVE',
            'user_id' => 'required',
        ]);

        $date = $validated['date'];
        $status = $validated['status'];
        $userId = $validated['user_id'];
        $businessId = $request->user()->business_id ?? 1;

        $activeSecs = match ($status) {
            'PRESENT'  => 8 * 3600,
            'HALF_DAY' => 4 * 3600,
            default    => 0,
        };

        $loginTime = in_array($status, ['PRESENT', 'HALF_DAY'])
            ? Carbon::parse($date)->setTime(10, 0, 0)
            : null;

        $logoutTime = $status === 'PRESENT'
            ? Carbon::parse($date)->setTime(18, 0, 0)
            : ($status === 'HALF_DAY' ? Carbon::parse($date)->setTime(14, 0, 0) : null);

        if ($userId === 'all') {
            $users = User::where('is_active', true)->whereHas('staffProfile')->get();

            foreach ($users as $u) {
                StaffAttendance::updateOrCreate(
                    [
                        'user_id' => $u->id,
                        'date'    => $date,
                    ],
                    [
                        'business_id'          => $businessId,
                        'status'               => $status,
                        'login_time'           => $loginTime,
                        'logout_time'          => $logoutTime,
                        'total_active_seconds' => $activeSecs,
                        'total_idle_seconds'   => 0,
                        'is_logout_locked'     => false,
                    ]
                );
            }

            return response()->json([
                'status'  => 'success',
                'message' => "Attendance marked as {$status} for all {$users->count()} active staff members for {$date}.",
            ]);
        }

        $user = User::findOrFail($userId);
        $attendance = StaffAttendance::updateOrCreate(
            [
                'user_id' => $user->id,
                'date'    => $date,
            ],
            [
                'business_id'          => $businessId,
                'status'               => $status,
                'login_time'           => $loginTime,
                'logout_time'          => $logoutTime,
                'total_active_seconds' => $activeSecs,
                'total_idle_seconds'   => 0,
                'is_logout_locked'     => false,
            ]
        );

        return response()->json([
            'status'     => 'success',
            'message'    => "Attendance for {$user->name} marked as {$status} on {$date}.",
            'attendance' => $attendance->fresh(['user']),
        ]);
    }
}
