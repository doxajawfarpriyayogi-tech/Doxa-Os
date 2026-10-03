<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\Billing\InvoiceDTO;
use App\Http\Controllers\Controller;
use App\Models\MaintenanceAsset;
use App\Services\Billing\InvoiceService;
use App\Services\Renewal\RenewalAlertService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RenewalApiController extends Controller
{
    public function __construct(
        protected RenewalAlertService $renewalService,
        protected InvoiceService $invoiceService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $assets = MaintenanceAsset::with(['client', 'alerts'])
            ->orderBy('expiry_date', 'asc')
            ->paginate($request->get('per_page', 15));

        $now = now();
        $expiring30Days = MaintenanceAsset::whereBetween('expiry_date', [$now, now()->addDays(30)])->count();
        $expiredCount = MaintenanceAsset::where('expiry_date', '<', $now)->count();

        return response()->json([
            'status'           => 'success',
            'data'             => $assets,
            'expiring_30_days' => $expiring30Days,
            'expired_count'    => $expiredCount,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $businessId = $user->business_id ?? 1;

        $validated = $request->validate([
            'client_id'              => 'required|exists:clients,id',
            'asset_type'             => 'required|in:DOMAIN,HOSTING,SSL,AMC,SAAS_SUBSCRIPTION',
            'name'                   => 'required|string|max:191',
            'provider'               => 'required|string|max:100',
            'purchase_date'          => 'required|date',
            'expiry_date'            => 'required|date|after:purchase_date',
            'cost_price'             => 'nullable|numeric|min:0',
            'renewal_billing_amount' => 'required|numeric|min:0',
            'auto_renew'             => 'nullable|boolean',
        ]);

        $validated['business_id'] = $businessId;
        $validated['cost_price'] = (float)($validated['cost_price'] ?? 0);
        $validated['auto_renew'] = !empty($validated['auto_renew']);
        $validated['status'] = 'ACTIVE';

        $asset = MaintenanceAsset::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Asset / Renewal subscription tracked successfully.',
            'asset'   => $asset->load('client'),
        ], 201);
    }

    public function runScan(): JsonResponse
    {
        $count = $this->renewalService->scanUpcomingRenewals();

        return response()->json([
            'status'         => 'success',
            'alerts_created' => $count,
            'message'        => "Renewal scan completed. Dispatched {$count} alert(s).",
        ]);
    }

    public function generateInvoice(Request $request, MaintenanceAsset $asset): JsonResponse
    {
        $businessId = $request->user()->business_id ?? 1;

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
            notes: "Official renewal invoice for {$asset->name}.",
            termsConditions: "Domain/Hosting renewals are non-refundable once activated.",
            createdBy: $request->user()->id
        );

        $invoice = $this->invoiceService->createInvoice($dto);

        return response()->json([
            'status'  => 'success',
            'message' => "Renewal Tax Invoice #{$invoice->invoice_number} generated for {$asset->name}.",
            'invoice' => $invoice,
        ], 201);
    }
}
