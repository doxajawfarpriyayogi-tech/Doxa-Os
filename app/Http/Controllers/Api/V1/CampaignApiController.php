<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CampaignApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Campaign::with(['assignedUser', 'leads'])->latest('id');

        if ($request->filled('platform')) {
            $query->where('platform', $request->platform);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('meta_campaign_id', 'like', "%{$s}%");
            });
        }

        $campaigns = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data'   => $campaigns,
            'summary' => [
                'total_campaigns' => Campaign::count(),
                'active_campaigns' => Campaign::where('status', 'Active')->count(),
                'total_budget' => (float)Campaign::sum('budget'),
                'total_leads' => (int)Campaign::sum('leads_count'),
                'total_reach' => (int)Campaign::sum('reach'),
            ],
        ]);
    }

    public function show(Campaign $campaign): JsonResponse
    {
        $campaign->load(['assignedUser', 'leads']);

        return response()->json([
            'status'   => 'success',
            'campaign' => $campaign,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $businessId = $user->business_id ?? 1;

        $platform = strtolower(trim((string)$request->input('platform', 'facebook')));
        if ($platform === 'meta') {
            $platform = 'facebook';
        }
        if (!in_array($platform, ['facebook', 'instagram', 'google', 'manual'])) {
            $platform = 'facebook';
        }

        $status = ucfirst(strtolower(trim((string)($request->input('status') ?? 'Active'))));
        if (!in_array($status, ['Draft', 'Active', 'Paused', 'Completed', 'Cancelled'])) {
            $status = 'Active';
        }

        $type = $request->input('type') ?? $request->input('objective');

        $request->merge([
            'platform' => $platform,
            'status'   => $status,
            'type'     => $type,
        ]);

        $validated = $request->validate([
            'name'             => 'required|string|max:191',
            'platform'         => 'required|in:facebook,instagram,google,manual',
            'type'             => 'nullable|string|max:100',
            'meta_campaign_id' => 'nullable|string|max:100',
            'budget'           => 'required|numeric|min:0',
            'start_date'       => 'nullable|date',
            'end_date'         => 'nullable|date|after_or_equal:start_date',
            'status'           => 'required|in:Draft,Active,Paused,Completed,Cancelled',
            'assigned_to'      => 'nullable|exists:users,id',
        ]);

        $validated['business_id'] = $businessId;
        $campaign = Campaign::create($validated);

        return response()->json([
            'status'   => 'success',
            'message'  => "Campaign '{$campaign->name}' created successfully.",
            'campaign' => $campaign,
        ], 201);
    }

    public function performance(Campaign $campaign): JsonResponse
    {
        $campaign->load('leads');
        $cpl = $campaign->leads_count > 0 ? round(($campaign->cost ?? $campaign->budget) / $campaign->leads_count, 2) : 0;
        $ctr = $campaign->impressions > 0 ? round(($campaign->clicks / $campaign->impressions) * 100, 2) : 0;

        return response()->json([
            'status' => 'success',
            'performance' => [
                'campaign_id' => $campaign->id,
                'name' => $campaign->name,
                'platform' => $campaign->platform,
                'reach' => $campaign->reach,
                'impressions' => $campaign->impressions,
                'clicks' => $campaign->clicks,
                'leads_count' => $campaign->leads_count,
                'budget' => $campaign->budget,
                'cost' => $campaign->cost,
                'cost_per_lead' => $cpl,
                'click_through_rate_pct' => $ctr,
            ],
        ]);
    }
}
