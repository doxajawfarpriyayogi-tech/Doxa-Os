<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\Billing\QuotationDTO;
use App\Http\Controllers\Controller;
use App\Models\Quotation;
use App\Services\Billing\InvoiceService;
use App\Services\Billing\QuotationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuotationApiController extends Controller
{
    public function __construct(
        protected QuotationService $quotationService,
        protected InvoiceService $invoiceService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = Quotation::with(['client', 'lead'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('quotation_number', 'like', "%{$s}%")
                  ->orWhereHas('client', fn($cq) => $cq->where('name', 'like', "%{$s}%"))
                  ->orWhereHas('lead', fn($lq) => $lq->where('name', 'like', "%{$s}%"));
            });
        }

        $quotations = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data'   => $quotations,
        ]);
    }

    public function show(Quotation $quotation): JsonResponse
    {
        $quotation->load(['business', 'client', 'lead', 'items', 'creator']);

        return response()->json([
            'status'    => 'success',
            'quotation' => $quotation,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'client_id'        => 'nullable|exists:clients,id',
            'lead_id'          => 'nullable|exists:leads,id',
            'quotation_date'   => 'required|date',
            'valid_until'      => 'required|date|after_or_equal:quotation_date',
            'items'            => 'required|array|min:1',
            'items.*.description'  => 'required|string|max:255',
            'items.*.quantity'     => 'required|numeric|min:0.01',
            'items.*.unit_price'   => 'required|numeric|min:0',
            'items.*.gst_rate'     => 'required|numeric|in:0,5,12,18,28',
            'discount_amount'  => 'nullable|numeric|min:0',
            'scope_of_work'    => 'nullable|string',
            'tech_stack'       => 'nullable|string',
            'timeline_weeks'   => 'nullable|integer|min:1',
            'payment_terms'    => 'nullable|string',
            'deliverables'     => 'nullable|string',
        ]);

        $businessId = $user->business_id ?? 1;

        $dto = new QuotationDTO(
            businessId: $businessId,
            clientId: $validated['client_id'] ?? null,
            leadId: $validated['lead_id'] ?? null,
            quotationDate: $validated['quotation_date'],
            validUntil: $validated['valid_until'],
            items: $validated['items'],
            discountAmount: (float)($validated['discount_amount'] ?? 0),
            termsConditions: $validated['terms_conditions'] ?? null,
            scopeOfWork: $validated['scope_of_work'] ?? null,
            techStack: $validated['tech_stack'] ?? null,
            timelineWeeks: !empty($validated['timeline_weeks']) ? (int)$validated['timeline_weeks'] : null,
            paymentTerms: $validated['payment_terms'] ?? null,
            deliverables: $validated['deliverables'] ?? null,
            createdBy: $user->id,
        );

        $quotation = $this->quotationService->createQuotation($dto);

        return response()->json([
            'status'    => 'success',
            'message'   => "Quotation #{$quotation->quotation_number} generated successfully.",
            'quotation' => $quotation->load(['items', 'client']),
        ], 201);
    }

    public function convertToInvoice(Quotation $quotation): JsonResponse
    {
        $invoice = $this->invoiceService->convertQuotationToInvoice($quotation);

        return response()->json([
            'status'  => 'success',
            'message' => "Quotation converted into Tax Invoice #{$invoice->invoice_number}!",
            'invoice' => $invoice,
        ]);
    }
}
