<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Lead;
use App\Models\User;
use App\Services\Lead\MetaLeadImportService;
use App\Services\Lead\MetaLeadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MetaIntegrationController extends Controller
{
    public function __construct(
        protected MetaLeadService $metaService,
        protected MetaLeadImportService $importService
    ) {}

    /**
     * Display the Meta Lead Ads Auto-Import Control Center.
     */
    public function index(Request $request)
    {
        abort_unless(
            auth()->user()->isSuperAdmin() || 
            auth()->user()->hasPermission('campaign.create') || 
            auth()->user()->hasPermission('marketing.edit'), 
            403, 
            'Zero-Trust RBAC: Access Denied to Meta Ads Gateway.'
        );

        $verifyToken = config('services.meta.verify_token', env('META_WEBHOOK_VERIFY_TOKEN', 'doxa_meta_verify_token_2026'));
        $pageAccessToken = config('services.meta.page_access_token', env('META_PAGE_ACCESS_TOKEN', ''));
        $appSecret = config('services.meta.app_secret', env('META_APP_SECRET', ''));
        $graphVersion = config('services.meta.graph_version', env('META_GRAPH_VERSION', 'v19.0'));

        $webhookUrl = url('api/webhook/meta-leads');

        // Meta Statistics
        $totalMetaLeads = Lead::where('source', 'META_ADS')->orWhereNotNull('meta_leadgen_id')->count();
        $todayMetaLeads = Lead::where(function ($q) {
            $q->where('source', 'META_ADS')->orWhereNotNull('meta_leadgen_id');
        })->whereDate('created_at', today())->count();

        $assignedMetaLeads = Lead::where(function ($q) {
            $q->where('source', 'META_ADS')->orWhereNotNull('meta_leadgen_id');
        })->whereNotNull('assigned_to')->count();

        $campaignsCount = Campaign::count();
        $campaigns = Campaign::orderBy('name')->get();

        // Staff members for optional manual assignment
        $staffMembers = User::withoutGlobalScopes()
            ->where('is_active', true)
            ->whereIn('role', [
                'telecalling_staff',
                'telecalling_head',
                'sales_staff',
                'sales_head',
                'telecaller',
                'digital_marketing_head',
                'digital_marketing_staff',
                'admin',
                'super_admin'
            ])
            ->orderBy('name')
            ->get();

        // Filter & Search Recent Ingested Meta Leads
        $search = $request->query('search');
        $campaignFilter = $request->query('campaign_id');
        $staffFilter = $request->query('staff_id');

        $query = Lead::where(function ($q) {
            $q->where('source', 'META_ADS')->orWhereNotNull('meta_leadgen_id');
        });

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('meta_leadgen_id', 'like', "%{$search}%");
            });
        }

        if (!empty($campaignFilter)) {
            $query->where('campaign_id', $campaignFilter);
        }

        $filter = $request->query('filter');
        if ($filter === 'today') {
            $query->whereDate('created_at', today());
        } elseif ($filter === 'assigned') {
            $query->whereNotNull('assigned_to');
        }

        $recentLeads = $query
            ->with(['assignedUser', 'campaign'])
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.meta.index', compact(
            'verifyToken',
            'pageAccessToken',
            'appSecret',
            'graphVersion',
            'webhookUrl',
            'totalMetaLeads',
            'todayMetaLeads',
            'assignedMetaLeads',
            'campaignsCount',
            'campaigns',
            'staffMembers',
            'recentLeads',
            'search',
            'campaignFilter',
            'staffFilter',
            'filter'
        ));
    }

    /**
     * Import Meta Lead Ad enquiries from uploaded CSV file or pasted text.
     */
    public function importLeads(Request $request)
    {
        $request->validate([
            'csv_file'          => 'nullable|file|mimes:csv,txt|max:10240',
            'csv_text'          => 'nullable|string',
            'campaign_id'       => 'nullable|string',
            'new_campaign_name' => 'nullable|string|max:191',
            'assigned_to'       => 'nullable|string|max:50',
            'duplicate_action'  => 'nullable|string|in:skip,create,update',
            'temperature'       => 'nullable|string|in:COLD,WARM,HOT',
        ]);

        if (!$request->hasFile('csv_file') && empty(trim((string)$request->input('csv_text')))) {
            return back()->with('error', '⚠️ Please upload a CSV file or paste lead CSV data to import.');
        }

        $source = $request->hasFile('csv_file') 
            ? $request->file('csv_file') 
            : $request->input('csv_text');

        // Resolve campaign selection
        $campaignId = null;
        $campaignName = null;
        $selectedCampaign = $request->input('campaign_id');

        if ($selectedCampaign === '__new__' && !empty($request->input('new_campaign_name'))) {
            $campaignName = trim($request->input('new_campaign_name'));
        } elseif (is_numeric($selectedCampaign) && (int)$selectedCampaign > 0) {
            $campaignId = (int)$selectedCampaign;
        } elseif (!empty($request->input('new_campaign_name'))) {
            $campaignName = trim($request->input('new_campaign_name'));
        }

        $options = [
            'campaign_id'      => $campaignId,
            'campaign_name'    => $campaignName,
            'assigned_to'      => $request->input('assigned_to', 'round_robin'),
            'duplicate_action' => $request->input('duplicate_action', 'skip'),
            'temperature'      => $request->input('temperature', 'HOT'),
        ];

        $result = $this->importService->importCsv($source, $options);

        if (!$result['success']) {
            return back()->with('error', '❌ Import failed: ' . ($result['message'] ?? 'Unknown error.'));
        }

        $msg = "🎉 Meta Ads Leads Imported! Successfully added {$result['imported']} lead(s)";
        if ($result['skipped'] > 0) {
            $msg .= " ({$result['skipped']} duplicate(s) handled)";
        }
        if ($result['errors_count'] > 0) {
            $msg .= " with {$result['errors_count']} row error(s)";
        }
        $msg .= ". Leads are ready in the CRM with instant telecaller allocation.";

        return back()->with('success', $msg);
    }

    /**
     * Download Meta Lead Ads Sample CSV Template.
     */
    public function downloadSampleCsv()
    {
        $csvContent = $this->importService->generateSampleCsv();

        return response($csvContent, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="meta_lead_ads_sample_template.csv"',
        ]);
    }

    /**
     * Direct Fetch / Sync from Meta Graph API using Form ID.
     */
    public function syncFromMetaApi(Request $request)
    {
        $validated = $request->validate([
            'meta_form_id' => 'required|string|max:100',
            'lead_limit'   => 'nullable|integer|min:1|max:200',
        ]);

        $limit = (int) ($validated['lead_limit'] ?? 50);
        $result = $this->importService->syncFromGraphApi($validated['meta_form_id'], null, $limit);

        if (!$result['success']) {
            return back()->with('error', '❌ ' . $result['message']);
        }

        return back()->with('success', '🎉 ' . $result['message']);
    }

    /**
     * Update Meta API credentials in .env.
     */
    public function updateCredentials(Request $request)
    {
        $validated = $request->validate([
            'verify_token'      => 'required|string|max:191',
            'page_access_token' => 'nullable|string',
            'app_secret'        => 'nullable|string',
            'graph_version'     => 'required|string|max:20',
        ]);

        $this->updateEnvVariables([
            'META_WEBHOOK_VERIFY_TOKEN' => $validated['verify_token'],
            'META_PAGE_ACCESS_TOKEN'    => $validated['page_access_token'] ?? '',
            'META_APP_SECRET'           => $validated['app_secret'] ?? '',
            'META_GRAPH_VERSION'        => $validated['graph_version'],
        ]);

        return back()->with('success', '✅ Meta Lead Ads API credentials saved and synchronized successfully!');
    }

    /**
     * 1-Click Test Simulation from UI.
     */
    public function testSimulation(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:191',
            'phone'            => 'required|string|max:30',
            'email'            => 'nullable|email|max:191',
            'city'             => 'nullable|string|max:100',
            'company_name'     => 'nullable|string|max:191',
            'campaign_name'    => 'nullable|string|max:191',
            'service_required' => 'nullable|string|max:255',
            'budget'           => 'nullable|string|max:100',
        ]);

        $lead = $this->metaService->simulateTestLead($validated);

        $assignedName = $lead->assignedUser ? "{$lead->assignedUser->name} ({$lead->assignedUser->role})" : 'Unassigned';

        return back()->with('success', "🎉 Meta Lead #{$lead->id} ({$lead->name}) AUTO-IMPORTED successfully! Automatically assigned to {$assignedName} via Round-Robin.");
    }

    /**
     * Helper to write keys to .env file.
     */
    protected function updateEnvVariables(array $data)
    {
        $envPath = base_path('.env');
        if (!File::exists($envPath)) {
            return;
        }

        $envContent = File::get($envPath);

        foreach ($data as $key => $value) {
            $formattedValue = (str_contains($value, ' ') || str_contains($value, '#')) ? "\"{$value}\"" : $value;
            $pattern = "/^{$key}=.*/m";

            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, "{$key}={$formattedValue}", $envContent);
            } else {
                $envContent .= "\n{$key}={$formattedValue}";
            }
        }

        File::put($envPath, $envContent);
    }
}
