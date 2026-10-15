<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class CampaignController extends Controller
{
    /**
     * Display a listing of marketing ad campaigns.
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->hasPermission('campaign.view'), 403, 'Zero-Trust RBAC: Access Denied to Campaigns.');

        $search = $request->query('search');
        $platform = $request->query('platform');
        $status = $request->query('status');

        $query = Campaign::with(['assignedUser', 'leads'])
            ->latest('id');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%")
                  ->orWhere('meta_campaign_id', 'like', "%{$search}%");
            });
        }

        if (!empty($platform)) {
            $query->where('platform', $platform);
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        $sort = $request->query('sort');
        if ($sort === 'budget') {
            $query->reorder('budget', 'desc');
        } elseif ($sort === 'leads') {
            $query->reorder('leads_count', 'desc');
        } elseif ($sort === 'reach') {
            $query->reorder('reach', 'desc');
        }

        $campaigns = $query->paginate(10)->withQueryString();

        // 5 KPI Metrics
        $totalCampaigns = Campaign::count();
        $activeCampaigns = Campaign::where('status', 'Active')->count();
        $totalBudget = Campaign::sum('budget');
        $totalCost = Campaign::sum('cost');
        $totalLeads = Campaign::sum('leads_count');
        $totalReach = Campaign::sum('reach');

        $platforms = ['facebook', 'instagram', 'google', 'manual'];
        $statuses = ['Draft', 'Active', 'Paused', 'Completed', 'Cancelled'];

        return view('admin.campaigns.index', compact(
            'campaigns',
            'totalCampaigns',
            'activeCampaigns',
            'totalBudget',
            'totalCost',
            'totalLeads',
            'totalReach',
            'search',
            'platform',
            'status',
            'sort',
            'platforms',
            'statuses'
        ));
    }

    /**
     * Show form to create a new campaign.
     */
    public function create(): View
    {
        abort_unless(auth()->user()->hasPermission('campaign.create'), 403, 'Zero-Trust RBAC: Access Denied to Create Campaign.');

        $marketingStaff = User::whereHas('teams', function ($q) {
            $q->where('slug', 'digital-marketing');
        })->orWhere('role', 'like', '%marketing%')->get();

        return view('admin.campaigns.create', compact('marketingStaff'));
    }

    /**
     * Store a newly created campaign.
     */
    public function store(Request $request)
    {
        abort_unless(auth()->user()->hasPermission('campaign.create'), 403, 'Zero-Trust RBAC: Access Denied to Create Campaign.');

        $validated = $request->validate([
            'name'            => 'required|string|max:191',
            'platform'        => 'required|in:facebook,instagram,google,manual',
            'status'          => 'required|in:Draft,Active,Paused,Completed,Cancelled',
            'type'            => 'nullable|string|max:100',
            'target_audience' => 'nullable|string|max:255',
            'budget'          => 'nullable|numeric|min:0',
            'cost'            => 'nullable|numeric|min:0',
            'start_date'      => 'nullable|date',
            'end_date'        => 'nullable|date|after_or_equal:start_date',
            'reach'           => 'nullable|integer|min:0',
            'impressions'     => 'nullable|integer|min:0',
            'clicks'          => 'nullable|integer|min:0',
            'conversions'     => 'nullable|integer|min:0',
            'assigned_to'     => 'nullable|exists:users,id',
        ]);

        $businessId = Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $validated['business_id'] = $businessId;

        $campaign = Campaign::create($validated);

        return redirect()->route('admin.campaigns.index')->with('success', "Campaign '{$campaign->name}' created successfully.");
    }

    /**
     * Show the form for editing the specified campaign.
     */
    public function edit(Campaign $campaign): View
    {
        abort_unless(auth()->user()->hasPermission('campaign.edit'), 403, 'Zero-Trust RBAC: Access Denied to Edit Campaign.');

        $marketingStaff = User::whereHas('teams', function ($q) {
            $q->where('slug', 'digital-marketing');
        })->orWhere('role', 'like', '%marketing%')->get();

        return view('admin.campaigns.edit', compact('campaign', 'marketingStaff'));
    }

    /**
     * Update the specified campaign.
     */
    public function update(Request $request, Campaign $campaign)
    {
        abort_unless(auth()->user()->hasPermission('campaign.edit'), 403, 'Zero-Trust RBAC: Access Denied to Edit Campaign.');

        $validated = $request->validate([
            'name'            => 'required|string|max:191',
            'platform'        => 'required|in:facebook,instagram,google,manual',
            'status'          => 'required|in:Draft,Active,Paused,Completed,Cancelled',
            'type'            => 'nullable|string|max:100',
            'target_audience' => 'nullable|string|max:255',
            'budget'          => 'nullable|numeric|min:0',
            'cost'            => 'nullable|numeric|min:0',
            'start_date'      => 'nullable|date',
            'end_date'        => 'nullable|date|after_or_equal:start_date',
            'reach'           => 'nullable|integer|min:0',
            'impressions'     => 'nullable|integer|min:0',
            'clicks'          => 'nullable|integer|min:0',
            'conversions'     => 'nullable|integer|min:0',
            'assigned_to'     => 'nullable|exists:users,id',
        ]);

        $campaign->update($validated);

        return redirect()->route('admin.campaigns.index')->with('success', "Campaign '{$campaign->name}' updated successfully.");
    }

    /**
     * View campaign performance analytics.
     */
    public function performance(Campaign $campaign)
    {
        abort_unless(auth()->user()->hasPermission('campaign.report') || auth()->user()->hasPermission('campaign.view'), 403, 'Zero-Trust RBAC: Access Denied.');

        $leadsCount = $campaign->leads()->count();
        $cost = (float) ($campaign->cost ?? 0);
        $budget = (float) ($campaign->budget ?? 0);
        $cpl = $leadsCount > 0 && $cost > 0 ? round($cost / $leadsCount, 2) : 0;
        $impressions = (int) ($campaign->impressions ?? 0);
        $clicks = (int) ($campaign->clicks ?? 0);
        $conversions = (int) ($campaign->conversions ?? 0);
        $ctr = $impressions > 0 && $clicks > 0 ? round(($clicks / $impressions) * 100, 2) : 0;
        $conversionRate = $clicks > 0 && $conversions > 0 ? round(($conversions / $clicks) * 100, 2) : 0;

        return response()->json([
            'campaign' => $campaign->name,
            'platform' => ucfirst($campaign->platform ?? 'Meta'),
            'status' => $campaign->status ?? 'Active',
            'budget' => $budget,
            'cost' => $cost,
            'reach' => (int) ($campaign->reach ?? 0),
            'impressions' => $impressions,
            'clicks' => $clicks,
            'leads' => $leadsCount,
            'conversions' => $conversions,
            'cpl' => $cpl,
            'ctr' => $ctr,
            'conversion_rate' => $conversionRate,
            'meta_campaign_id' => $campaign->meta_campaign_id,
        ]);
    }

    /**
     * Remove the specified campaign from storage.
     */
    public function destroy(Campaign $campaign)
    {
        abort_unless(auth()->user()->hasPermission('campaign.delete') || auth()->user()->hasPermission('campaign.edit') || auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Access Denied to Delete Campaign.');

        $name = $campaign->name;
        $campaign->delete();

        return redirect()->route('admin.campaigns.index')->with('success', "Campaign '{$name}' deleted successfully.");
    }
}

