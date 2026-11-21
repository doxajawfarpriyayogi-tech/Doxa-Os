<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditTrail;
use App\Models\Bug;
use App\Models\CallLog;
use App\Models\Campaign;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\MaintenanceAsset;
use App\Models\Project;
use App\Models\Reminder;
use App\Models\SocialPost;
use App\Models\StaffAttendance;
use App\Models\Task;
use App\Models\TaskWorkLog;
use App\Models\User;
use App\Repositories\StaffRepository;
use App\Services\Reporting\DashboardAnalyticsService;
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
            $teamHead = $user->getReportingHead();
            $primaryTeam = $user->teams()->first();
            if (!$primaryTeam && $user->staffProfile?->department) {
                $deptPrefix = explode(' ', trim($user->staffProfile->department))[0];
                $primaryTeam = Team::where('name', 'like', "%{$deptPrefix}%")->first();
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

            $userDept = $user->staffProfile?->department;
            $teamMembers = $primaryTeam 
                ? $primaryTeam->users()
                    ->where('users.id', '!=', $user->id)
                    ->leftJoin('staff_profiles', 'users.id', '=', 'staff_profiles.user_id')
                    ->select('users.*')
                    ->when($userDept, function ($q) use ($userDept) {
                        $q->orderByRaw("CASE WHEN staff_profiles.department = ? THEN 0 ELSE 1 END", [$userDept]);
                    })
                    ->with('staffProfile')
                    ->take(6)
                    ->get()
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
            $teamHead = $user->getReportingHead();
            $primaryTeam = $user->teams()->first();
            if (!$primaryTeam && $user->staffProfile?->department) {
                $deptPrefix = explode(' ', trim($user->staffProfile->department))[0];
                $primaryTeam = Team::where('name', 'like', "%{$deptPrefix}%")->first();
            }

            $profile = $user->staffProfile;

            $myTasks = Task::where('assigned_to', $user->id)
                ->with('project')
                ->latest()
                ->get();

            $todayAttendance = StaffAttendance::where('user_id', $user->id)
                ->whereDate('date', now()->today())
                ->first();

            $userDept = $user->staffProfile?->department;
            $teamMembers = $primaryTeam 
                ? $primaryTeam->users()
                    ->where('users.id', '!=', $user->id)
                    ->leftJoin('staff_profiles', 'users.id', '=', 'staff_profiles.user_id')
                    ->select('users.*')
                    ->when($userDept, function ($q) use ($userDept) {
                        $q->orderByRaw("CASE WHEN staff_profiles.department = ? THEN 0 ELSE 1 END", [$userDept]);
                    })
                    ->with('staffProfile')
                    ->take(6)
                    ->get()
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
            'total_reach' => (int) Campaign::sum('reach'),
            'total_clicks' => (int) Campaign::sum('clicks'),
            'total_conversions' => (int) Campaign::sum('conversions'),
            'social_posts_count' => SocialPost::count(),
            'scheduled_posts_count' => SocialPost::where('status', 'SCHEDULED')->count(),
        ];

        $recentCampaigns = Campaign::with('creator')->latest()->take(5)->get();
        $recentSocialPosts = SocialPost::with('campaign')->latest()->take(5)->get();

        $techMetrics = [
            'active_projects'   => Project::whereIn('status', ['PLANNING', 'IN_PROGRESS'])->count(),
            'pending_approvals' => TaskWorkLog::where('status', 'SUBMITTED')->count(),
            'open_bugs'         => Bug::whereIn('status', ['OPEN', 'IN_PROGRESS', 'reported', 'in_progress', 'open'])->count(),
            'pending_tasks'     => Task::whereIn('status', ['TODO', 'IN_PROGRESS'])->count(),
            'online_devs'       => collect($attendanceMatrix)->filter(fn($r) => !empty($r['login_time']))->count(),
        ];

        $pendingApprovalsList = TaskWorkLog::with(['task.project', 'user'])
            ->where('status', 'SUBMITTED')
            ->latest('work_date')
            ->take(5)
            ->get();

        $recentBugs = Bug::with(['project', 'assignee'])
            ->whereIn('status', ['OPEN', 'IN_PROGRESS', 'reported', 'in_progress', 'open'])
            ->latest()
            ->take(5)
            ->get();

        $taskStats = [
            'total'       => Task::count(),
            'in_progress' => Task::where('status', 'IN_PROGRESS')->count(),
            'todo'        => Task::where('status', 'TODO')->count(),
        ];

        $recentReminders = Reminder::latest()->take(4)->get();

        $telecallingMetrics = [
            'total_leads'       => Lead::count(),
            'leads_today'       => Lead::whereDate('created_at', now()->today())->count(),
            'calls_today'       => CallLog::whereDate('created_at', now()->today())->count(),
            'connected_today'   => CallLog::whereDate('created_at', now()->today())->where('outcome', 'CONNECTED')->count(),
            'pending_followups' => FollowUp::where('status', 'PENDING')->count(),
            'followups_today'   => FollowUp::whereDate('scheduled_at', now()->today())->count(),
            'hot_leads'         => Lead::where('temperature', 'HOT')->count(),
            'converted_leads'   => Lead::where(function($q) {
                $q->whereNotNull('converted_client_id')->orWhere('stage', 'CONVERTED');
            })->count(),
        ];

        $recentCallLogs = CallLog::with(['lead', 'user'])
            ->latest()
            ->take(6)
            ->get();

        $pendingFollowupsList = FollowUp::with(['lead', 'user'])
            ->where('status', 'PENDING')
            ->orderBy('scheduled_at', 'asc')
            ->take(6)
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
            'recentSocialPosts',
            'techMetrics',
            'pendingApprovalsList',
            'recentBugs',
            'taskStats',
            'recentReminders',
            'telecallingMetrics',
            'recentCallLogs',
            'pendingFollowupsList'
        ));
    }
}
