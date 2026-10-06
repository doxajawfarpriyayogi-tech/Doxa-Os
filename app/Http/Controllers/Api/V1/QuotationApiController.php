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

        // 1. Normalize quotation_date (default to today if missing)
        $quotationDate = $request->input('quotation_date') 
            ?? $request->input('date') 
            ?? now()->toDateString();

        // 2. Normalize valid_until (default to 30 days from quotation_date if missing)
        $validUntil = $request->input('valid_until') 
            ?? $request->input('expiry_date') 
            ?? $request->input('due_date') 
            ?? \Carbon\Carbon::parse($quotationDate)->addDays(30)->toDateString();

        // 3. Fallback tax_rate from root payload
        $defaultGstRate = (float)($request->input('tax_rate') ?? $request->input('gst_rate') ?? 18);

        // 4. Normalize items (fill missing gst_rate, quantity, unit_price)
        $items = $request->input('items', []);
        if (is_array($items)) {
            foreach ($items as $k => $item) {
                if (!isset($item['gst_rate']) && !isset($item['tax_rate'])) {
                    $items[$k]['gst_rate'] = $defaultGstRate;
                } elseif (isset($item['tax_rate']) && !isset($item['gst_rate'])) {
                    $items[$k]['gst_rate'] = (float)$item['tax_rate'];
                }
                if (!isset($item['quantity'])) {
                    $items[$k]['quantity'] = 1;
                }
                if (!isset($item['unit_price'])) {
                    $items[$k]['unit_price'] = (float)($item['price'] ?? $item['rate'] ?? $item['amount'] ?? 0);
                }
            }
        }

        $request->merge([
            'quotation_date' => $quotationDate,
            'valid_until'    => $validUntil,
            'items'          => $items,
        ]);

        $validated = $request->validate([
            'client_id'            => 'nullable|exists:clients,id',
            'lead_id'              => 'nullable|exists:leads,id',
            'quotation_date'       => 'required|date',
            'valid_until'          => 'required|date',
            'items'                => 'required|array|min:1',
            'items.*.description'  => 'required|string|max:255',
            'items.*.quantity'     => 'required|numeric|min:0.01',
            'items.*.unit_price'   => 'required|numeric|min:0',
            'items.*.gst_rate'     => 'nullable|numeric|in:0,5,12,18,28',
            'discount_amount'      => 'nullable|numeric|min:0',
            'scope_of_work'        => 'nullable',
            'tech_stack'           => 'nullable',
            'timeline_weeks'       => 'nullable|integer|min:1',
            'payment_terms'        => 'nullable|string',
            'deliverables'         => 'nullable|string',
            'subject'              => 'nullable|string',
            'notes'                => 'nullable|string',
            'terms_conditions'     => 'nullable|string',
        ]);

        // Normalize scope_of_work array for QuotationDTO
        $rawScope = $validated['scope_of_work'] ?? $request->input('subject');
        $scopeOfWork = null;
        if ($rawScope) {
            $scopeOfWork = is_array($rawScope) ? $rawScope : array_values(array_filter(array_map('trim', explode("\n", (string)$rawScope))));
            if (empty($scopeOfWork)) {
                $scopeOfWork = [(string)$rawScope];
            }
        }

        // Normalize tech_stack array for QuotationDTO
        $rawTech = $validated['tech_stack'] ?? null;
        $techStack = null;
        if ($rawTech) {
            $techStack = is_array($rawTech) ? $rawTech : array_values(array_filter(array_map('trim', explode(',', (string)$rawTech))));
        }

        $termsConditions = $validated['terms_conditions'] ?? $request->input('notes') ?? null;
        $businessId = $user->business_id ?? 1;

        $dto = new QuotationDTO(
            businessId: $businessId,
            clientId: !empty($validated['client_id']) ? (int)$validated['client_id'] : null,
            leadId: !empty($validated['lead_id']) ? (int)$validated['lead_id'] : null,
            quotationDate: $validated['quotation_date'],
            validUntil: $validated['valid_until'],
            items: $validated['items'],
            discountAmount: (float)($validated['discount_amount'] ?? 0),
            termsConditions: $termsConditions,
            scopeOfWork: $scopeOfWork,
            techStack: $techStack,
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
