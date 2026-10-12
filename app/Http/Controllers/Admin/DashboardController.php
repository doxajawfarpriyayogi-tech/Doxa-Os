<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditTrail;
use App\Models\Bug;
use App\Models\Lead;
use App\Models\MaintenanceAsset;
use App\Models\Project;
use App\Models\Reminder;
use App\Models\StaffAttendance;
use App\Models\Task;
use App\Models\TaskWorkLog;
use App\Models\User;
use App\Repositories\StaffRepository;
use App\Services\Reporting\DashboardAnalyticsService;
use App\Models\Campaign;
use App\Models\SocialPost;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardAnalyticsService $analyticsService,
        protected StaffRepository $staffRepository
    ) {}

    public function index()
    {
        $user = Auth::user();

        // =========================================================================
        // 1. DEDICATED INTERN DASHBOARD (Role: intern)
        // =========================================================================
        if ($user->role === 'intern') {
            $primaryTeam = $user->teams()->first();
            $teamHead = null;

            if ($primaryTeam) {
                $headAssignment = DB::table('team_head_assignments')
                    ->where('team_id', $primaryTeam->id)
                    ->first();
                if ($headAssignment) {
                    $teamHead = User::with('staffProfile')->find($headAssignment->user_id);
                }
            }

            $profile = $user->staffProfile;

            $myTrainings = DB::table('intern_trainings')
                ->leftJoin('users as trainers', 'intern_trainings.trainer_id', '=', 'trainers.id')
                ->where('intern_trainings.intern_id', $user->id)
                ->select('intern_trainings.*', 'trainers.name as trainer_name')
                ->orderBy('intern_trainings.created_at', 'desc')
                ->get();

            $myTasks = Task::where('assigned_to', $user->id)
                ->with('project')
                ->latest()
                ->get();

            $todayAttendance = StaffAttendance::where('user_id', $user->id)
                ->whereDate('date', now()->today())
                ->first();

            $teamMembers = $primaryTeam 
                ? $primaryTeam->users()->where('users.id', '!=', $user->id)->with('staffProfile')->take(6)->get()
                : collect();

            $myWorkLogs = TaskWorkLog::where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();

            $myReminders = Reminder::where('user_id', $user->id)->latest()->take(5)->get();

            $totalModules = $myTrainings->count();
            $completedModules = $myTrainings->where('status', 'Completed')->count();
            $avgProgress = $totalModules > 0 ? (int)$myTrainings->avg('progress_percent') : 0;
            $pendingTasks = $myTasks->whereIn('status', ['TODO', 'IN_PROGRESS'])->count();

            return view('admin.dashboard_intern', compact(
                'user',
                'primaryTeam',
                'teamHead',
                'profile',
                'myTrainings',
                'myTasks',
                'todayAttendance',
                'teamMembers',
                'myWorkLogs',
                'myReminders',
                'totalModules',
                'completedModules',
                'avgProgress',
                'pendingTasks'
            ));
        }

        // =========================================================================
        // 2. DEDICATED STAFF DASHBOARD (Non-Admin / Non-Head Staff Members)
        // =========================================================================
        $isStaff = !$user->isSuperAdmin() 
            && !$user->isAdmin() 
            && !str_ends_with((string)$user->role, '_head') 
            && !in_array($user->role, ['admin', 'super_admin']);

        if ($isStaff) {
            $primaryTeam = $user->teams()->first();
            $teamHead = null;

            if ($primaryTeam) {
                $headAssignment = DB::table('team_head_assignments')
                    ->where('team_id', $primaryTeam->id)
                    ->first();
                if ($headAssignment) {
                    $teamHead = User::with('staffProfile')->find($headAssignment->user_id);
                }
            }

            $profile = $user->staffProfile;

            $myTasks = Task::where('assigned_to', $user->id)
                ->with('project')
                ->latest()
                ->get();

            $todayAttendance = StaffAttendance::where('user_id', $user->id)
                ->whereDate('date', now()->today())
                ->first();

            $teamMembers = $primaryTeam 
                ? $primaryTeam->users()->where('users.id', '!=', $user->id)->with('staffProfile')->take(6)->get()
                : collect();

            $myWorkLogs = TaskWorkLog::where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();

            $myReminders = Reminder::where('user_id', $user->id)->latest()->take(5)->get();

            return view('admin.dashboard_staff', compact(
                'user',
                'primaryTeam',
                'teamHead',
                'profile',
                'myTasks',
                'todayAttendance',
                'teamMembers',
                'myWorkLogs',
                'myReminders'
            ));
        }

        // =========================================================================
        // 3. OWNER / EXECUTIVE 360° COMMAND CENTER (Super Admin, Admin, Dept Heads)
        // =========================================================================
        $businessId = Session::get('active_business_id', $user->business_id ?? 1);

        $metrics = $this->analyticsService->get360Metrics(is_numeric($businessId) ? (int)$businessId : 1);
        $attendanceMatrix = $this->staffRepository->getTodayAttendanceMatrix();

        $recentLeads = Lead::with('assignedUser')->latest()->take(5)->get();
        $activeProjects = Project::with('client')->whereIn('status', ['PLANNING', 'IN_PROGRESS'])->take(5)->get();
        $expiringAssets = MaintenanceAsset::with('client')
            ->whereIn('status', ['ACTIVE', 'EXPIRING_SOON'])
            ->orderBy('expiry_date', 'asc')
            ->take(5)
            ->get();

        $recentAudit = AuditTrail::with('user')->latest('created_at')->take(6)->get();

        $marketingMetrics = [
            'total_leads' => Lead::count(),
            'leads_today' => Lead::whereDate('created_at', now()->today())->count(),
            'hot_leads' => Lead::where('temperature', 'HOT')->count(),
            'warm_leads' => Lead::where('temperature', 'WARM')->count(),
            'cold_leads' => Lead::where('temperature', 'COLD')->count(),
            'meta_leads' => Lead::where(function ($q) {
                $q->where('source', 'LIKE', '%meta%')
                    ->orWhere('source', 'LIKE', '%facebook%')
                    ->orWhere('source', 'LIKE', '%instagram%');
            })->count(),
            'active_campaigns' => Campaign::where('status', 'ACTIVE')->count(),
            'pending_followups' => \App\Models\FollowUp::where('status', 'PENDING')->count(),
        ];

        $recentCampaigns = Campaign::with('creator')->latest()->take(5)->get();

        $techMetrics = [
            'active_projects'   => Project::whereIn('status', ['PLANNING', 'IN_PROGRESS'])->count(),
            'pending_approvals' => TaskWorkLog::where('status', 'SUBMITTED')->count(),
            'open_bugs'         => Bug::whereIn('status', ['OPEN', 'IN_PROGRESS'])->count(),
            'pending_tasks'     => Task::whereIn('status', ['TODO', 'IN_PROGRESS'])->count(),
            'online_devs'       => collect($attendanceMatrix)->filter(fn($r) => !empty($r['login_time']))->count(),
        ];

        $pendingApprovalsList = TaskWorkLog::with(['task.project', 'user'])
            ->where('status', 'SUBMITTED')
            ->latest('work_date')
            ->take(5)
            ->get();

        $recentBugs = Bug::with(['project', 'assignee'])
            ->whereIn('status', ['OPEN', 'IN_PROGRESS'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'metrics',
            'attendanceMatrix',
            'recentLeads',
            'activeProjects',
            'expiringAssets',
            'recentAudit',
            'marketingMetrics',
            'recentCampaigns',
            'techMetrics',
            'pendingApprovalsList',
            'recentBugs'
        ));
    }
}
