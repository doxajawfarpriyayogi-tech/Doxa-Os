<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditTrail;
use App\Models\Lead;
use App\Models\MaintenanceAsset;
use App\Models\Project;
use App\Models\StaffAttendance;
use App\Repositories\StaffRepository;
use App\Services\Reporting\DashboardAnalyticsService;
use App\Models\Campaign;
use App\Models\SocialPost;
use Illuminate\Support\Facades\Auth;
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

        return view('admin.dashboard', compact(
            'metrics',
            'attendanceMatrix',
            'recentLeads',
            'activeProjects',
            'expiringAssets',
            'recentAudit',
            'marketingMetrics',
            'recentCampaigns'
        ));
    }
}
