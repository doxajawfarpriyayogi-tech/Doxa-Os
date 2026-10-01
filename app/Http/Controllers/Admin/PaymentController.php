<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Repositories\BillingRepository;
use App\Services\Billing\PartialPaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function __construct(
        protected PartialPaymentService $paymentService,
        protected BillingRepository $billingRepository
    ) {}

    public function index()
    {
        $payments = $this->billingRepository->getPaginatedPayments();
        $unpaidInvoices = Invoice::with('client')->whereIn('status', ['UNPAID', 'PARTIALLY_PAID', 'OVERDUE'])->get();

        return view('admin.payments.index', compact('payments', 'unpaidInvoices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:1',
            'payment_mode' => 'required|in:UPI,NEFT_IMPS,CHEQUE,CASH,ONLINE_GATEWAY',
            'transaction_reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $payment = $this->paymentService->recordPayment(
            invoiceId: (int)$validated['invoice_id'],
            amount: (float)$validated['amount'],
            paymentMode: $validated['payment_mode'],
            transactionReference: $validated['transaction_reference'] ?? null,
            notes: $validated['notes'] ?? null,
            receivedBy: Auth::id()
        );

        return redirect()->route('admin.payments.receipt', $payment)
            ->with('success', "Payment receipt #{$payment->receipt_number} recorded successfully.");
    }

    public function showReceipt(Payment $payment)
    {
        $payment->load(['business', 'invoice.client', 'receiver']);
        return view('admin.payments.receipt', compact('payment'));
    }
}
