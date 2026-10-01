<?php

namespace App\Repositories;

use App\Models\Invoice;
use App\Models\Quotation;
use App\Models\Payment;
use Illuminate\Pagination\LengthAwarePaginator;

class BillingRepository
{
    public function getPaginatedInvoices(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Invoice::with(['client', 'creator']);

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function($q) use ($s) {
                $q->where('invoice_number', 'like', "%{$s}%")
                  ->orWhereHas('client', function($cq) use ($s) {
                      $cq->where('name', 'like', "%{$s}%")
                         ->orWhere('company_name', 'like', "%{$s}%");
                  });
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['client_id'])) {
            $query->where('client_id', $filters['client_id']);
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function getPaginatedQuotations(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Quotation::with(['client', 'lead', 'creator']);

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function($q) use ($s) {
                $q->where('quotation_number', 'like', "%{$s}%")
                  ->orWhereHas('client', function($cq) use ($s) {
                      $cq->where('name', 'like', "%{$s}%");
                  });
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function getPaginatedPayments(int $perPage = 10): LengthAwarePaginator
    {
        return Payment::with(['invoice.client', 'receiver'])->latest()->paginate($perPage);
    }
}
