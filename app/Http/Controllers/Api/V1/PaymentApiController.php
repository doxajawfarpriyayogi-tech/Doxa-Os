<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Repositories\BillingRepository;
use App\Services\Billing\PartialPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentApiController extends Controller
{
    public function __construct(
        protected PartialPaymentService $paymentService,
        protected BillingRepository $billingRepository
    ) {}

    public function index(Request $request): JsonResponse
    {
        $payments = $this->billingRepository->getPaginatedPayments();
        $unpaidInvoices = Invoice::with('client')
            ->whereIn('status', ['UNPAID', 'PARTIALLY_PAID', 'OVERDUE'])
            ->get();

        return response()->json([
            'status'          => 'success',
            'payments'        => $payments,
            'unpaid_invoices' => $unpaidInvoices,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        // Support aliases and fallbacks from Postman / Hoppscotch
        $mode = $request->input('payment_mode')
            ?? $request->input('payment_method')
            ?? $request->input('mode')
            ?? 'UPI';

        $modeMap = [
            'UPI'            => 'UPI',
            'GPAY'           => 'UPI',
            'PHONEPE'        => 'UPI',
            'PAYTM'          => 'UPI',
            'ONLINE'         => 'ONLINE_GATEWAY',
            'GATEWAY'        => 'ONLINE_GATEWAY',
            'ONLINE_GATEWAY' => 'ONLINE_GATEWAY',
            'NEFT'           => 'NEFT_IMPS',
            'IMPS'           => 'NEFT_IMPS',
            'RTGS'           => 'NEFT_IMPS',
            'BANK'           => 'NEFT_IMPS',
            'BANK_TRANSFER'  => 'NEFT_IMPS',
            'NEFT_IMPS'      => 'NEFT_IMPS',
            'CHEQUE'         => 'CHEQUE',
            'CHECK'          => 'CHEQUE',
            'CASH'           => 'CASH',
        ];
        $upperMode = strtoupper(trim((string)$mode));
        $normalizedMode = $modeMap[$upperMode] ?? 'UPI';

        $txRef = $request->input('transaction_reference')
            ?? $request->input('transaction_ref')
            ?? $request->input('reference_no')
            ?? $request->input('ref_no');

        // If invoice_id is not passed or not found, fallback to the latest actionable invoice
        $invoiceId = $request->input('invoice_id');
        if (!$invoiceId || !Invoice::where('id', $invoiceId)->exists()) {
            $fallbackInvoice = Invoice::whereIn('status', ['UNPAID', 'PARTIALLY_PAID', 'OVERDUE'])->first()
                ?? Invoice::first();
            if ($fallbackInvoice) {
                $invoiceId = $fallbackInvoice->id;
            }
        }

        $request->merge([
            'payment_mode'          => $normalizedMode,
            'transaction_reference' => $txRef,
            'invoice_id'            => $invoiceId,
        ]);

        $validated = $request->validate([
            'invoice_id'            => 'required|exists:invoices,id',
            'amount'                => 'required|numeric|min:1',
            'payment_mode'          => 'required|in:UPI,NEFT_IMPS,CHEQUE,CASH,ONLINE_GATEWAY',
            'transaction_reference' => 'nullable|string|max:100',
            'notes'                 => 'nullable|string',
        ]);

        $payment = $this->paymentService->recordPayment(
            invoiceId: (int)$validated['invoice_id'],
            amount: (float)$validated['amount'],
            paymentMode: $validated['payment_mode'],
            transactionReference: $validated['transaction_reference'] ?? null,
            notes: $validated['notes'] ?? null,
            receivedBy: $user->id
        );

        $payment->load(['invoice.client', 'business', 'receiver']);

        return response()->json([
            'status'  => 'success',
            'message' => "Payment receipt #{$payment->receipt_number} recorded successfully.",
            'payment' => $payment,
        ], 201);
    }

    public function show(Payment $payment): JsonResponse
    {
        $payment->load(['business', 'invoice.client', 'receiver']);

        return response()->json([
            'status'  => 'success',
            'payment' => $payment,
        ]);
    }
}
