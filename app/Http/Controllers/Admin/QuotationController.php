<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\Billing\QuotationDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\StoreQuotationRequest;
use App\Models\Client;
use App\Models\Lead;
use App\Models\Quotation;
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
        return redirect()->route('admin.quotations.show', $quotation);
    }

    public function update(Request $request, Quotation $quotation)
    {
        $validated = $request->validate([
            'status' => 'nullable|in:DRAFT,SENT,ACCEPTED,REJECTED,CONVERTED',
            'valid_until' => 'nullable|date',
            'terms_conditions' => 'nullable|string',
            'payment_terms' => 'nullable|string',
            'timeline_weeks' => 'nullable|integer',
        ]);

        $quotation->update(array_filter($validated, fn($val) => $val !== null));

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
