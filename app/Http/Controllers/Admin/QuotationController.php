<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\Billing\QuotationDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\StoreQuotationRequest;
use App\Models\Client;
use App\Models\Lead;
use App\Models\Business;
use App\Models\Quotation;
use App\Models\QuotationItem;
use Illuminate\Support\Facades\DB;
use App\Models\ServiceMaster;
use App\Repositories\BillingRepository;
use App\Services\Billing\DynamicPdfService;
use App\Services\Billing\InvoiceService;
use App\Services\Billing\QuotationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class QuotationController extends Controller
{
    public function __construct(
        protected QuotationService $quotationService,
        protected InvoiceService $invoiceService,
        protected BillingRepository $billingRepository,
        protected DynamicPdfService $pdfService
    ) {}

    public function index(Request $request)
    {
        $quotations = $this->billingRepository->getPaginatedQuotations($request->all());
        return view('admin.quotations.index', compact('quotations'));
    }

    public function create(Request $request)
    {
        $clients = Client::all();
        $leads = Lead::whereIn('stage', ['CONTACTED', 'REQUIREMENT_COLLECTED', 'QUOTATION_SENT'])->get();
        $services = ServiceMaster::where('is_active', true)->get();
        $selectedLeadId = $request->get('lead_id');

        return view('admin.quotations.create', compact('clients', 'leads', 'services', 'selectedLeadId'));
    }

    public function store(StoreQuotationRequest $request)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $validated = $request->validated();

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
            createdBy: Auth::id(),
        );

        $quotation = $this->quotationService->createQuotation($dto);

        return redirect()->route('admin.quotations.show', $quotation)
            ->with('success', "Proposal / Quotation #{$quotation->quotation_number} generated successfully.");
    }

    public function show(Quotation $quotation)
    {
        $quotation->load(['business', 'client', 'lead', 'items', 'creator']);
        return view('admin.quotations.view', compact('quotation'));
    }

    public function pdf(Quotation $quotation)
    {
        $quotation->load(['business', 'client', 'lead', 'items', 'creator']);
        return view('admin.quotations.pdf', compact('quotation'));
    }

    public function convertToInvoice(Quotation $quotation)
    {
        $invoice = $this->invoiceService->convertQuotationToInvoice($quotation);
        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', "Quotation converted into Tax Invoice #{$invoice->invoice_number}!");
    }

    public function edit(Quotation $quotation)
    {
        $quotation->load(['business', 'client', 'lead', 'items']);
        $clients = Client::where('is_active', true)->get();
        $leads = Lead::latest()->get();
        $services = ServiceMaster::where('is_active', true)->get();
        $selectedLeadId = $quotation->lead_id;

        return view('admin.quotations.edit', compact('quotation', 'clients', 'leads', 'services', 'selectedLeadId'));
    }

    public function update(Request $request, Quotation $quotation)
    {
        $validated = $request->validate([
            'client_id' => 'nullable|exists:clients,id',
            'lead_id' => 'nullable|exists:leads,id',
            'quotation_date' => 'nullable|date',
            'valid_until' => 'nullable|date',
            'status' => 'nullable|in:DRAFT,SENT,ACCEPTED,REJECTED,CONVERTED',
            'discount_amount' => 'nullable|numeric|min:0',
            'timeline_weeks' => 'nullable|integer',
            'tech_stack' => 'nullable|array',
            'scope_of_work' => 'nullable|array',
            'payment_terms' => 'nullable|string',
            'terms_conditions' => 'nullable|string',
            'deliverables' => 'nullable|string',
            'items' => 'nullable|array|min:1',
            'items.*.description' => 'required_with:items|string',
            'items.*.quantity' => 'required_with:items|numeric|min:0.01',
            'items.*.unit_price' => 'required_with:items|numeric|min:0',
            'items.*.gst_rate' => 'nullable|numeric',
            'items.*.hsn_sac_code' => 'nullable|string',
            'items.*.discount_percent' => 'nullable|numeric',
        ]);

        DB::transaction(function () use ($quotation, $validated) {
            $business = $quotation->business ?? Business::find($quotation->business_id ?? 1);
            $clientId = $validated['client_id'] ?? $quotation->client_id;
            $client = $clientId ? Client::find($clientId) : null;
            $isInterState = $client && $client->state_code && $business && $client->state_code !== $business->state_code;
            $isGst = $business && $business->gst_mode === 'GST_REGISTERED';

            if (!empty($validated['items'])) {
                $subtotal = 0.0;
                $cgstTotal = 0.0;
                $sgstTotal = 0.0;
                $igstTotal = 0.0;
                $taxableTotal = 0.0;
                $discountAmount = (float)($validated['discount_amount'] ?? $quotation->discount_amount ?? 0);

                // Delete old items and insert updated ones
                $quotation->items()->delete();

                foreach ($validated['items'] as $item) {
                    $qty = (float)$item['quantity'];
                    $rate = (float)$item['unit_price'];
                    $disc = (float)($item['discount_percent'] ?? 0);
                    $gstRate = $isGst ? (float)($item['gst_rate'] ?? 18) : 0;

                    $gross = $qty * $rate;
                    $taxable = $gross - ($gross * ($disc / 100));
                    $taxableTotal += $taxable;
                    $subtotal += $gross;

                    if ($isGst) {
                        if ($isInterState) {
                            $igstTotal += ($taxable * ($gstRate / 100));
                        } else {
                            $half = $gstRate / 2;
                            $cgstTotal += ($taxable * ($half / 100));
                            $sgstTotal += ($taxable * ($half / 100));
                        }
                    }

                    $tax = $isGst ? ($taxable * ($gstRate / 100)) : 0;
                    QuotationItem::create([
                        'quotation_id' => $quotation->id,
                        'description' => $item['description'],
                        'hsn_sac_code' => $item['hsn_sac_code'] ?? '998311',
                        'quantity' => $qty,
                        'unit_price' => $rate,
                        'discount_percent' => $disc,
                        'taxable_value' => $taxable,
                        'gst_rate' => $gstRate,
                        'total' => $taxable + $tax,
                    ]);
                }

                $taxableTotal -= $discountAmount;
                $totalAmount = max(0, $taxableTotal + $cgstTotal + $sgstTotal + $igstTotal);

                $quotation->update([
                    'client_id' => $clientId,
                    'lead_id' => $validated['lead_id'] ?? $quotation->lead_id,
                    'quotation_date' => $validated['quotation_date'] ?? $quotation->quotation_date,
                    'valid_until' => $validated['valid_until'] ?? $quotation->valid_until,
                    'status' => $validated['status'] ?? $quotation->status,
                    'subtotal' => $subtotal,
                    'discount_amount' => $discountAmount,
                    'taxable_amount' => $taxableTotal,
                    'cgst_amount' => $cgstTotal,
                    'sgst_amount' => $sgstTotal,
                    'igst_amount' => $igstTotal,
                    'total_amount' => $totalAmount,
                    'timeline_weeks' => $validated['timeline_weeks'] ?? $quotation->timeline_weeks,
                    'tech_stack' => $validated['tech_stack'] ?? $quotation->tech_stack,
                    'scope_of_work' => $validated['scope_of_work'] ?? $quotation->scope_of_work,
                    'payment_terms' => $validated['payment_terms'] ?? $quotation->payment_terms,
                    'terms_conditions' => $validated['terms_conditions'] ?? $quotation->terms_conditions,
                    'deliverables' => $validated['deliverables'] ?? $quotation->deliverables,
                ]);
            } else {
                $quotation->update(array_filter($validated, fn($val) => $val !== null));
            }
        });

        return redirect()->route('admin.quotations.show', $quotation)
            ->with('success', "Quotation #{$quotation->quotation_number} updated successfully.");
    }

    public function destroy(Quotation $quotation)
    {
        $quotationNumber = $quotation->quotation_number;
        $quotation->delete();

        return redirect()->route('admin.quotations.index')
            ->with('success', "Quotation #{$quotationNumber} deleted successfully.");
    }
}
