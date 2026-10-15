<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\Billing\InvoiceDTO;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\MaintenanceAsset;
use App\Services\Billing\InvoiceService;
use App\Services\Renewal\RenewalAlertService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class MaintenanceAssetController extends Controller
{
    public function __construct(
        protected RenewalAlertService $renewalService,
        protected InvoiceService $invoiceService
    ) {}

    public function index()
    {
        $assets = MaintenanceAsset::with(['client', 'alerts'])
            ->orderBy('expiry_date', 'asc')
            ->paginate(10);

        $clients = Client::where('is_active', true)->get();

        // Metric badges
        $now = now();
        $in30Days = now()->addDays(30);
        $expiring30Days = MaintenanceAsset::whereBetween('expiry_date', [$now, $in30Days])->count();
        $expiredCount = MaintenanceAsset::where('expiry_date', '<', $now)->count();

        return view('admin.renewals.index', compact('assets', 'clients', 'expiring30Days', 'expiredCount'));
    }

    public function store(Request $request)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'asset_type' => 'required|in:DOMAIN,HOSTING,SSL,AMC,SAAS_SUBSCRIPTION',
            'name' => 'required|string|max:191',
            'provider' => 'required|string|max:100',
            'purchase_date' => 'required|date',
            'expiry_date' => 'required|date|after:purchase_date',
            'cost_price' => 'nullable|numeric|min:0',
            'renewal_billing_amount' => 'required|numeric|min:0',
            'auto_renew' => 'nullable|boolean',
        ]);

        $validated['business_id'] = $businessId;
        $validated['cost_price'] = (float)($validated['cost_price'] ?? 0);
        $validated['auto_renew'] = $request->boolean('auto_renew');
        $validated['status'] = 'ACTIVE';

        MaintenanceAsset::create($validated);

        return back()->with('success', 'Asset / Subscription tracked successfully.');
    }

    public function generateInvoice(MaintenanceAsset $asset)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);

        $dto = new InvoiceDTO(
            businessId: $businessId,
            clientId: $asset->client_id,
            projectId: null,
            invoiceDate: date('Y-m-d'),
            dueDate: date('Y-m-d', strtotime('+7 days')),
            items: [
                [
                    'description' => "Renewal: {$asset->name} ({$asset->asset_type} - Provider: {$asset->provider})",
                    'hsn_sac_code' => '998311',
                    'quantity' => 1,
                    'unit_price' => $asset->renewal_billing_amount,
                    'discount_percent' => 0,
                    'gst_rate' => 18,
                ]
            ],
            notes: "Official renewal invoice for {$asset->name}. Please settle before " . ($asset->expiry_date ? $asset->expiry_date->format('d M Y') : 'the expiry date') . " to prevent downtime.",
            termsConditions: "Domain/Hosting renewals are non-refundable once activated.",
            createdBy: Auth::id()
        );

        $invoice = $this->invoiceService->createInvoice($dto);

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', "Renewal Tax Invoice #{$invoice->invoice_number} generated for {$asset->name}!");
    }

    public function runScan()
    {
        $count = $this->renewalService->scanUpcomingRenewals();
        return back()->with('success', "Renewal scan complete. Dispatched {$count} alert(s).");
    }

    public function report(Request $request)
    {
        $assetType = $request->get('asset_type');
        $status = $request->get('status');
        $search = $request->get('search');

        $query = MaintenanceAsset::with(['client', 'alerts']);

        if ($assetType) {
            $query->where('asset_type', $assetType);
        }

        if ($status === 'EXPIRING_SOON') {
            $now = now();
            $in30Days = now()->addDays(30);
            $query->whereBetween('expiry_date', [$now->toDateString(), $in30Days->toDateString()]);
        } elseif ($status === 'EXPIRED') {
            $query->where(function ($q) {
                $q->where('status', 'EXPIRED')->orWhere('expiry_date', '<', now()->toDateString());
            });
        } elseif ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $trimmedSearch = trim($search);
            $query->where(function ($q) use ($trimmedSearch) {
                $q->where('name', 'like', "%{$trimmedSearch}%")
                  ->orWhere('provider', 'like', "%{$trimmedSearch}%")
                  ->orWhereHas('client', function ($cq) use ($trimmedSearch) {
                      $cq->where('name', 'like', "%{$trimmedSearch}%")
                         ->orWhere('company_name', 'like', "%{$trimmedSearch}%");
                  });
            });
        }

        $assets = $query->orderBy('expiry_date', 'asc')->paginate(15)->withQueryString();

        // Financial KPIs
        $allAssets = MaintenanceAsset::all();
        $totalBillingVolume = $allAssets->sum('renewal_billing_amount');
        $totalCostOutflow = $allAssets->sum('cost_price');
        $netMargin = max(0, $totalBillingVolume - $totalCostOutflow);

        $now = now();
        $in30Days = now()->addDays(30);
        $expiring30Days = $allAssets->whereBetween('expiry_date', [$now->toDateString(), $in30Days->toDateString()])->count();
        $expiredCount = $allAssets->where('expiry_date', '<', $now->toDateString())->count();
        $activeCount = $allAssets->where('status', 'ACTIVE')->count();

        return view('admin.renewals.report', compact(
            'assets',
            'assetType',
            'status',
            'search',
            'totalBillingVolume',
            'totalCostOutflow',
            'netMargin',
            'expiring30Days',
            'expiredCount',
            'activeCount'
        ));
    }

    public function update(Request $request, MaintenanceAsset $asset)
    {
        abort_unless(auth()->user()->hasPermission('renewal.edit') || auth()->user()->hasPermission('renewal.view') || auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Access Denied.');

        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'asset_type' => 'required|in:DOMAIN,HOSTING,SSL,AMC,SAAS_SUBSCRIPTION,OTHER',
            'provider' => 'nullable|string|max:100',
            'cost_price' => 'nullable|numeric|min:0',
            'renewal_billing_amount' => 'required|numeric|min:0',
            'expiry_date' => 'required|date',
            'status' => 'required|in:ACTIVE,EXPIRING_SOON,EXPIRED,CANCELLED',
        ]);

        $asset->update($validated);

        return back()->with('success', "Asset '{$asset->name}' updated successfully.");
    }

    public function destroy(MaintenanceAsset $asset)
    {
        abort_unless(auth()->user()->hasPermission('renewal.delete') || auth()->user()->hasPermission('renewal.view') || auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Access Denied.');

        $name = $asset->name;
        $asset->delete();

        return back()->with('success', "Asset '{$name}' deleted successfully.");
    }
}

