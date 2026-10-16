<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Lead;
use App\Models\Quotation;
use App\Models\User;
use App\Services\Billing\InvoiceService;
use App\Services\Billing\QuotationService;
use Tests\TestCase;

class CrmAndBillingTest extends TestCase
{
    public function test_lead_can_be_created_and_queried(): void
    {
        $superAdmin = User::where('role', 'super_admin')->first();
        $this->assertNotNull($superAdmin);

        $lead = Lead::create([
            'business_id' => 1,
            'name' => 'Automated Test Client',
            'phone' => '9888877777',
            'email' => 'autotest@example.com',
            'source' => 'Google Ads',
            'stage' => 'NEW',
            'created_by' => $superAdmin->id,
        ]);

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'name' => 'Automated Test Client',
        ]);

        // Clean up test lead
        $lead->delete();
    }

    public function test_quotation_and_invoice_conversion_flow(): void
    {
        $client = Client::first();
        if (!$client) {
            $client = Client::create([
                'business_id' => 1,
                'name' => 'Acme Corporation',
                'company_name' => 'Acme Corp Pvt Ltd',
                'phone' => '9840012345',
                'email' => 'contact@acmecorp.com',
                'is_active' => true,
            ]);
        }

        $superAdmin = User::where('role', 'super_admin')->first();

        $quotation = Quotation::create([
            'business_id' => 1,
            'client_id' => $client->id,
            'quotation_number' => 'TEST-QUO-' . rand(1000, 9999),
            'quotation_date' => now()->toDateString(),
            'valid_until' => now()->addDays(15)->toDateString(),
            'subtotal' => 50000.00,
            'discount_amount' => 0.00,
            'taxable_amount' => 50000.00,
            'cgst_amount' => 4500.00,
            'sgst_amount' => 4500.00,
            'igst_amount' => 0.00,
            'total_amount' => 59000.00,
            'status' => 'DRAFT',
            'created_by' => $superAdmin->id,
        ]);

        $this->assertDatabaseHas('quotations', [
            'id' => $quotation->id,
            'quotation_number' => $quotation->quotation_number,
        ]);

        $invoiceService = app(InvoiceService::class);
        $invoice = $invoiceService->convertQuotationToInvoice($quotation);

        $this->assertNotNull($invoice);
        $this->assertEquals($client->id, $invoice->client_id);
        $this->assertEquals('CONVERTED_TO_INVOICE', $quotation->fresh()->status);

        // Clean up created records
        $invoice->items()->delete();
        $invoice->delete();
        $quotation->items()->delete();
        $quotation->delete();
    }
}
