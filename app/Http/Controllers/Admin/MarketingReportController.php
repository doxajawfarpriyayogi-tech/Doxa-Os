<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\SocialPost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MarketingReportController extends Controller
{
    /**
     * Display the comprehensive Digital Marketing reports dashboard.
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->isSuperAdmin() || (auth()->user()->isTeamHead() && auth()->user()->hasPermission('campaign.report')), 403, 'Zero-Trust RBAC: Marketing Reports are restricted to Digital Marketing Head.');

        $tab = $request->query('tab', 'leads');

        // 1. Lead Metrics
        $totalLeads = Lead::count();
        $newLeads = Lead::where('stage', 'NEW')->count();
        $hotLeads = Lead::where('temperature', 'HOT')->count();
        $warmLeads = Lead::where('temperature', 'WARM')->count();
        $coldLeads = Lead::where('temperature', 'COLD')->count();
        $convertedLeads = Lead::where('stage', 'CONVERTED_WON')->count();
        $lostLeads = Lead::where('stage', 'LOST')->count();

        // Source-wise leads
        $sourceStats = Lead::select('source', DB::raw('count(*) as count'))
            ->groupBy('source')
            ->orderByDesc('count')
            ->get();

        // Staff-wise leads
        $staffStats = User::whereHas('assignedLeads')
            ->withCount('assignedLeads')
            ->orderByDesc('assigned_leads_count')
            ->take(10)
            ->get();

        // 2. Campaign Metrics
        $campaigns = Campaign::withCount('leads')
            ->latest()
            ->get();

        // 3. Social Media Metrics
        $socialPosts = SocialPost::with('campaign')
            ->latest()
            ->take(15)
            ->get();

        return view('admin.reports.marketing', compact(
            'tab',
            'totalLeads',
            'newLeads',
            'hotLeads',
            'warmLeads',
            'coldLeads',
            'convertedLeads',
            'lostLeads',
            'sourceStats',
            'staffStats',
            'campaigns',
            'socialPosts'
        ));
    }

    /**
     * Export Marketing Reports as CSV.
     */
    public function export(Request $request)
    {
        abort_unless(auth()->user()->isSuperAdmin() || (auth()->user()->isTeamHead() && auth()->user()->hasPermission('report.export')), 403, 'Zero-Trust RBAC: Marketing Reports Export is restricted to Digital Marketing Head.');

        $type = $request->query('type', 'leads');
        $fileName = "marketing_{$type}_report_" . date('Y-m-d') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename={$fileName}",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($type) {
            $handle = fopen('php://output', 'w');

            if ($type === 'campaigns') {
                fputcsv($handle, ['ID', 'Campaign Name', 'Platform', 'Status', 'Budget', 'Cost', 'Reach', 'Impressions', 'Clicks', 'Leads', 'Conversions', 'CPL']);
                $campaigns = Campaign::withCount('leads')->get();
                foreach ($campaigns as $c) {
                    $cpl = $c->leads_count > 0 && $c->cost > 0 ? round($c->cost / $c->leads_count, 2) : 0;
                    fputcsv($handle, [$c->id, $c->name, $c->platform, $c->status, $c->budget, $c->cost, $c->reach, $c->impressions, $c->clicks, $c->leads_count, $c->conversions, $cpl]);
                }
            } elseif ($type === 'social') {
                fputcsv($handle, ['ID', 'Title', 'Platform', 'Status', 'Scheduled At', 'Published At', 'Reach', 'Likes', 'Comments', 'Shares']);
                $posts = SocialPost::all();
                foreach ($posts as $p) {
                    fputcsv($handle, [$p->id, $p->title, $p->platform, $p->status, $p->scheduled_at, $p->published_at, $p->reach, $p->likes, $p->comments, $p->shares]);
                }
            } else {
                // Leads CSV
                fputcsv($handle, ['ID', 'Name', 'Phone', 'Email', 'Source', 'Stage', 'Temperature', 'Assigned To', 'Created At']);
                $leads = Lead::with('assignedUser')->get();
                foreach ($leads as $l) {
                    fputcsv($handle, [
                        $l->id,
                        $l->name,
                        $l->phone,
                        $l->email,
                        $l->source,
                        $l->stage,
                        $l->temperature,
                        $l->assignedUser?->name ?? 'Unassigned',
                        $l->created_at?->format('Y-m-d H:i')
                    ]);
                }
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
