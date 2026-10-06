<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\Billing\InvoiceDTO;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\Billing\InvoiceDispatchService;
use App\Services\Billing\InvoiceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvoiceApiController extends Controller
{
    public function __construct(
        protected InvoiceService $invoiceService,
        protected InvoiceDispatchService $dispatchService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = Invoice::with(['client', 'business'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('invoice_number', 'like', "%{$s}%")
                  ->orWhereHas('client', function ($cq) use ($s) {
                      $cq->where('name', 'like', "%{$s}%")
                        ->orWhere('company_name', 'like', "%{$s}%");
                  });
            });
        }

        $invoices = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data'   => $invoices,
        ]);
    }

    public function show(Invoice $invoice): JsonResponse
    {
        $invoice->load(['business', 'client', 'items', 'payments.receiver', 'creator', 'sendLogs']);

        return response()->json([
            'status'  => 'success',
            'invoice' => $invoice,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        // Normalize invoice_date
        $invoiceDate = $request->input('invoice_date') ?? $request->input('date') ?? now()->toDateString();

        // Normalize due_date
        $dueDate = $request->input('due_date') ?? \Carbon\Carbon::parse($invoiceDate)->addDays(15)->toDateString();

        // Fallback tax_rate from root payload
        $defaultGstRate = (float)($request->input('tax_rate') ?? $request->input('gst_rate') ?? 18);

        // Normalize items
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
            'invoice_date' => $invoiceDate,
            'due_date'     => $dueDate,
            'items'        => $items,
        ]);

        $validated = $request->validate([
            'client_id'            => 'required|exists:clients,id',
            'quotation_id'         => 'nullable|exists:quotations,id',
            'invoice_date'         => 'required|date',
            'due_date'             => 'required|date',
            'items'                => 'required|array|min:1',
            'items.*.description'  => 'required|string|max:255',
            'items.*.quantity'     => 'required|numeric|min:0.01',
            'items.*.unit_price'   => 'required|numeric|min:0',
            'items.*.gst_rate'     => 'nullable|numeric|in:0,5,12,18,28',
            'discount_amount'      => 'nullable|numeric|min:0',
            'notes'                => 'nullable|string',
        ]);

        $businessId = $user->business_id ?? 1;

        $dto = new InvoiceDTO(
            businessId: $businessId,
            clientId: (int)$validated['client_id'],
            quotationId: !empty($validated['quotation_id']) ? (int)$validated['quotation_id'] : null,
            invoiceDate: $validated['invoice_date'],
            dueDate: $validated['due_date'],
            items: $validated['items'],
            discountAmount: (float)($validated['discount_amount'] ?? 0),
            notes: $validated['notes'] ?? null,
            createdBy: $user->id,
        );

        $invoice = $this->invoiceService->createInvoice($dto);

        return response()->json([
            'status'  => 'success',
            'message' => "Invoice #{$invoice->invoice_number} created successfully.",
            'invoice' => $invoice->load(['items', 'client']),
        ], 201);
    }

    public function dispatchChannel(Request $request, Invoice $invoice): JsonResponse
    {
        $validated = $request->validate([
            'channel' => 'required|in:WHATSAPP,EMAIL',
            'recipient' => 'nullable|string',
        ]);

        $user = $request->user();
        $channel = $validated['channel'];

        if ($channel === 'WHATSAPP') {
            $phone = $validated['recipient'] ?? $invoice->client?->phone;
            if (empty($phone)) {
                return response()->json(['status' => 'error', 'message' => 'Client phone number missing.'], 422);
            }
            $success = $this->dispatchService->dispatchWhatsApp($invoice, $phone, $user->id);
            return response()->json([
                'status'  => $success ? 'success' : 'error',
                'message' => $success ? "Dispatched via WhatsApp to {$phone}" : "Failed to dispatch WhatsApp.",
            ]);
        } else {
            $email = $validated['recipient'] ?? $invoice->client?->email;
            if (empty($email)) {
                return response()->json(['status' => 'error', 'message' => 'Client email address missing.'], 422);
            }
            $this->dispatchService->dispatchEmail($invoice, $email, $user->id);
            return response()->json([
                'status'  => 'success',
                'message' => "Dispatched via Email to {$email}",
            ]);
        }
    }
}
