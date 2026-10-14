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

    /**
     * Financial Collection & Payment Report API
     */
    public function report(Request $request): JsonResponse
    {
        $query = Payment::with(['invoice.client', 'receiver'])->latest('payment_date');

        if ($request->filled('date')) {
            $query->whereDate('payment_date', $request->date);
        } elseif ($request->filled('month')) {
            $carbonMonth = \Carbon\Carbon::createFromFormat('Y-m', $request->month);
            $query->whereBetween('payment_date', [
                $carbonMonth->copy()->startOfMonth()->toDateString(),
                $carbonMonth->copy()->endOfMonth()->toDateString(),
            ]);
        } elseif ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('payment_date', [$request->from_date, $request->to_date]);
        }

        if ($request->filled('payment_mode')) {
            $query->where('payment_mode', strtoupper($request->payment_mode));
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                  ->orWhere('transaction_reference', 'like', "%{$search}%")
                  ->orWhereHas('invoice', function ($iq) use ($search) {
                      $iq->where('invoice_number', 'like', "%{$search}%")
                         ->orWhereHas('client', function ($cq) use ($search) {
                             $cq->where('name', 'like', "%{$search}%")
                                ->orWhere('company_name', 'like', "%{$search}%");
                         });
                  });
            });
        }

        $totalCollected = (float)(clone $query)->sum('amount');
        $totalTransactions = (clone $query)->count();

        // Breakdown by payment mode
        $modeBreakdown = (clone $query)
            ->selectRaw('payment_mode, COUNT(*) as tx_count, SUM(amount) as total_amount')
            ->groupBy('payment_mode')
            ->get();

        $perPage = min((int)$request->get('per_page', 15), 100);
        $payments = $query->paginate($perPage);

        return response()->json([
            'status'  => 'success',
            'summary' => [
                'total_collected'    => $totalCollected,
                'total_transactions' => $totalTransactions,
                'average_ticket'     => $totalTransactions > 0 ? round($totalCollected / $totalTransactions, 2) : 0,
            ],
            'mode_breakdown' => $modeBreakdown,
            'data'           => $payments,
        ]);
    }

    /**
     * Quick payment KPI overview (Today, Week, Month, Unpaid Balance)
     */
    public function summary(Request $request): JsonResponse
    {
        $today = \Carbon\Carbon::today()->toDateString();
        $startOfWeek = \Carbon\Carbon::now()->startOfWeek()->toDateString();
        $startOfMonth = \Carbon\Carbon::now()->startOfMonth()->toDateString();

        $todayCollected = (float)Payment::whereDate('payment_date', $today)->sum('amount');
        $weekCollected = (float)Payment::whereBetween('payment_date', [$startOfWeek, now()->toDateString()])->sum('amount');
        $monthCollected = (float)Payment::whereBetween('payment_date', [$startOfMonth, now()->toDateString()])->sum('amount');

        $pendingInvoices = Invoice::whereIn('status', ['UNPAID', 'PARTIALLY_PAID', 'OVERDUE']);
        $totalOutstanding = (float)(clone $pendingInvoices)->sum('pending_balance');
        $unpaidCount = (clone $pendingInvoices)->count();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'today_collected'     => $todayCollected,
                'this_week_collected' => $weekCollected,
                'this_month_collected'=> $monthCollected,
                'total_outstanding'   => $totalOutstanding,
                'unpaid_invoices_cnt' => $unpaidCount,
            ],
        ]);
    }
}

