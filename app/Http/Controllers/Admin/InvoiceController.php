<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\Billing\InvoiceDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\StoreInvoiceRequest;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\ServiceMaster;
use App\Repositories\BillingRepository;
use App\Services\Billing\DynamicPdfService;
use App\Services\Billing\InvoiceDispatchService;
use App\Services\Billing\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class InvoiceController extends Controller
{
    public function __construct(
        protected InvoiceService $invoiceService,
        protected BillingRepository $billingRepository,
        protected InvoiceDispatchService $dispatchService,
        protected DynamicPdfService $pdfService
    ) {}

    public function index(Request $request)
    {
        $invoices = $this->billingRepository->getPaginatedInvoices($request->all());
        return view('admin.invoices.index', compact('invoices'));
    }

    public function create()
    {
        $clients = Client::where('is_active', true)->get();
        $services = ServiceMaster::where('is_active', true)->get();
        return view('admin.invoices.create', compact('clients', 'services'));
    }

    public function store(StoreInvoiceRequest $request)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $validated = $request->validated();

        $dto = new InvoiceDTO(
            businessId: $businessId,
            clientId: (int)$validated['client_id'],
            quotationId: $validated['quotation_id'] ?? null,
            invoiceDate: $validated['invoice_date'],
            dueDate: $validated['due_date'],
            items: $validated['items'],
            discountAmount: (float)($validated['discount_amount'] ?? 0),
            notes: $validated['notes'] ?? null,
            createdBy: Auth::id(),
        );

        $invoice = $this->invoiceService->createInvoice($dto);

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', "Tax Invoice #{$invoice->invoice_number} created successfully.");
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['business', 'client', 'items', 'payments.receiver', 'creator', 'sendLogs.sender']);
        
        $clientPreviousBalance = (float) Invoice::where('client_id', $invoice->client_id)
            ->where('id', '!=', $invoice->id)
            ->whereIn('status', ['UNPAID', 'PARTIALLY_PAID', 'OVERDUE'])
            ->sum('pending_balance');

        $clientTotalBalance = (float)$invoice->pending_balance + $clientPreviousBalance;

        return view('admin.invoices.view', compact('invoice', 'clientPreviousBalance', 'clientTotalBalance'));
    }

    public function pdf(Invoice $invoice)
    {
        $invoice->load(['business', 'client', 'items', 'payments.receiver', 'creator']);

        $clientPreviousBalance = (float) Invoice::where('client_id', $invoice->client_id)
            ->where('id', '!=', $invoice->id)
            ->whereIn('status', ['UNPAID', 'PARTIALLY_PAID', 'OVERDUE'])
            ->sum('pending_balance');

        $clientTotalBalance = (float)$invoice->pending_balance + $clientPreviousBalance;

        return view('admin.invoices.pdf', compact('invoice', 'clientPreviousBalance', 'clientTotalBalance'));
    }

    public function dispatchChannel(Request $request, Invoice $invoice)
    {
        $channel = $request->validate(['channel' => 'required|in:WHATSAPP,EMAIL'])['channel'];

        if ($channel === 'WHATSAPP') {
            $this->dispatchService->dispatchWhatsApp($invoice, $invoice->client->phone, Auth::id());
            return back()->with('success', "Invoice dispatched via WhatsApp to {$invoice->client->phone}.");
        } else {
            $this->dispatchService->dispatchEmail($invoice, $invoice->client->email ?? 'client@example.com', Auth::id());
            return back()->with('success', "Invoice dispatched via Email to {$invoice->client->email}.");
        }
    }

    public function edit(Invoice $invoice)
    {
        $invoice->load(['client', 'items', 'business']);
        $clients = Client::where('is_active', true)->get();
        $services = ServiceMaster::where('is_active', true)->get();

        $clientPreviousBalance = (float) Invoice::where('client_id', $invoice->client_id)
            ->where('id', '!=', $invoice->id)
            ->whereIn('status', ['UNPAID', 'PARTIALLY_PAID', 'OVERDUE'])
            ->sum('pending_balance');

        return view('admin.invoices.edit', compact('invoice', 'clients', 'services', 'clientPreviousBalance'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'invoice_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:255',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'items.*.gst_rate' => 'nullable|numeric|in:0,5,12,18,28',
            'items.*.hsn_sac_code' => 'nullable|string|max:30',
        ]);

        $updated = $this->invoiceService->updateInvoice($invoice, $validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Invoice #{$updated->invoice_number} adjusted successfully.",
                'invoice' => $updated
            ]);
        }

        return redirect()->route('admin.invoices.show', $updated)
            ->with('success', "Tax Invoice #{$updated->invoice_number} updated successfully.");
    }

    public function destroy(Invoice $invoice)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('invoice.delete') || auth()->user()->hasPermission('invoice.view'), 403, 'Zero-Trust RBAC: Access Denied to Delete Invoices.');

        $invoiceNumber = $invoice->invoice_number;
        $invoice->items()->delete();
        $invoice->payments()->delete();
        $invoice->delete();

        return redirect()->route('admin.invoices.index')
            ->with('success', "Invoice #{$invoiceNumber} deleted successfully.");
    }
}
