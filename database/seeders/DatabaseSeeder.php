<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Client;
use App\Models\ExpenseCategory;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Lead;
use App\Models\MaintenanceAsset;
use App\Models\Partner;
use App\Models\Payment;
use App\Models\PettyCashEntry;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\ServiceMaster;
use App\Models\StaffAttendance;
use App\Models\StaffProfile;
use App\Models\Task;
use App\Models\TaskWorkLog;
use App\Models\User;
use App\Models\WorkLogMedia;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Default Businesses
        $doxa = Business::create([
            'uuid' => Str::uuid()->toString(),
            'name' => 'Doxa Infotech',
            'legal_name' => 'Doxa Infotech Solutions Pvt Ltd',
            'email' => 'contact@doxainfotech.com',
            'phone' => '+91 98400 12345',
            'website' => 'https://doxainfotech.com',
            'address_line1' => 'No. 45, Tech Avenue, Mount Road',
            'city' => 'Chennai',
            'state' => 'Tamil Nadu',
            'state_code' => '33',
            'pincode' => '600002',
            'gst_mode' => 'GST_REGISTERED',
            'gstin' => '33AABCD1234E1Z5',
            'pan_number' => 'AABCD1234E',
            'bank_name' => 'HDFC Bank',
            'bank_account_no' => '50200012345678',
            'bank_ifsc' => 'HDFC0000123',
            'bank_branch' => 'Mount Road Branch',
            'upi_id' => 'doxainfotech@hdfcbank',
            'invoice_prefix' => 'DOXA/INV/26-27/',
            'quotation_prefix' => 'DOXA/QT/26-27/',
            'next_invoice_number' => 101,
            'next_quotation_number' => 101,
            'is_active' => true,
        ]);

        $synzo = Business::create([
            'uuid' => Str::uuid()->toString(),
            'name' => 'Synzo Tech',
            'legal_name' => 'Synzo Technologies',
            'email' => 'hello@synzo.tech',
            'phone' => '+91 98400 54321',
            'website' => 'https://synzo.tech',
            'address_line1' => 'Tower 2, IT Corridor, OMR',
            'city' => 'Chennai',
            'state' => 'Tamil Nadu',
            'state_code' => '33',
            'pincode' => '600096',
            'gst_mode' => 'NON_GST',
            'invoice_prefix' => 'SYN/INV/26-27/',
            'quotation_prefix' => 'SYN/QT/26-27/',
            'next_invoice_number' => 51,
            'next_quotation_number' => 51,
            'is_active' => true,
        ]);

        // 2. Create Users & Staff Profiles
        $superAdmin = User::create([
            'business_id' => $doxa->id,
            'name' => 'Doxa Owner',
            'email' => 'swethamary22022005@gmail.com',
            'personal_email' => 'owner@doxaos.local',
            'phone' => '9840000001',
            'password' => Hash::make('Admin123'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $developer = User::create([
            'business_id' => $doxa->id,
            'name' => 'Karthik Developer',
            'email' => 'developer@doxaos.local',
            'phone' => '9840000002',
            'password' => Hash::make('admin123'),
            'role' => 'developer',
            'is_active' => true,
        ]);

        StaffProfile::create([
            'user_id' => $developer->id,
            'employee_code' => 'EMP-DEV-001',
            'department' => 'Engineering',
            'designation' => 'Senior Full Stack Developer',
            'joining_date' => '2025-01-10',
            'base_salary' => 45000.00,
            'emergency_contact' => '9840099999',
        ]);

        $telecaller = User::create([
            'business_id' => $doxa->id,
            'name' => 'Priya Telecaller',
            'email' => 'telecaller@doxaos.local',
            'phone' => '9840000003',
            'password' => Hash::make('admin123'),
            'role' => 'telecaller',
            'is_active' => true,
        ]);

        StaffProfile::create([
            'user_id' => $telecaller->id,
            'employee_code' => 'EMP-TEL-001',
            'department' => 'Sales & CRM',
            'designation' => 'Lead Telecaller',
            'joining_date' => '2025-03-01',
            'base_salary' => 22000.00,
        ]);

        $accountant = User::create([
            'business_id' => $doxa->id,
            'name' => 'Suresh Accounts',
            'email' => 'accounts@doxaos.local',
            'phone' => '9840000004',
            'password' => Hash::make('admin123'),
            'role' => 'accountant',
            'is_active' => true,
        ]);

        $partnerUser = User::create([
            'name' => 'Venkatesh Channel Partner',
            'email' => 'partner@doxaos.local',
            'phone' => '9840000005',
            'password' => Hash::make('admin123'),
            'role' => 'digital_partner',
            'is_active' => true,
        ]);

        $partner = Partner::create([
            'user_id' => $partnerUser->id,
            'partner_code' => 'PRT-CHENNAI-01',
            'commission_type' => 'PERCENTAGE',
            'commission_rate' => 10.00,
            'total_earned' => 15000.00,
            'total_paid' => 10000.00,
            'pending_balance' => 5000.00,
        ]);

        // 3. Create Service Catalog
        $services = [
            ['name' => 'Custom Web Application Development', 'category' => 'Development', 'default_price' => 50000.00, 'hsn_sac_code' => '998314', 'default_gst_rate' => 18.00],
            ['name' => 'Flutter Mobile App (iOS & Android)', 'category' => 'Mobile', 'default_price' => 80000.00, 'hsn_sac_code' => '998314', 'default_gst_rate' => 18.00],
            ['name' => 'Digital Marketing & Meta Ads Management', 'category' => 'Marketing', 'default_price' => 20000.00, 'hsn_sac_code' => '998311', 'default_gst_rate' => 18.00],
            ['name' => 'Annual Maintenance Contract (AMC)', 'category' => 'Maintenance', 'default_price' => 25000.00, 'hsn_sac_code' => '998717', 'default_gst_rate' => 18.00],
            ['name' => 'High-Speed Cloud VPS Server Hosting', 'category' => 'Cloud', 'default_price' => 12000.00, 'hsn_sac_code' => '998315', 'default_gst_rate' => 18.00],
        ];

        foreach ($services as $srv) {
            ServiceMaster::create(array_merge($srv, ['business_id' => $doxa->id]));
        }

        // 4. Create Expense Categories & Sample Petty Cash
        $expCategories = ['Office Tea & Refreshments', 'Drinking Water Cans', 'Broadband & Internet', 'Stationery & Printing', 'Petty Travel / Fuel'];
        foreach ($expCategories as $catName) {
            ExpenseCategory::create([
                'business_id' => $doxa->id,
                'name' => $catName,
                'icon_key' => 'receipt',
                'is_recurring' => true,
            ]);
        }

        PettyCashEntry::create([
            'business_id' => $doxa->id,
            'category_id' => 1,
            'amount' => 350.00,
            'entry_date' => Carbon::today()->toDateString(),
            'payment_mode' => 'CASH',
            'note' => 'Evening snacks and tea for developer sprint',
            'added_by' => $accountant->id,
        ]);

        PettyCashEntry::create([
            'business_id' => $doxa->id,
            'category_id' => 2,
            'amount' => 120.00,
            'entry_date' => Carbon::today()->toDateString(),
            'payment_mode' => 'UPI',
            'note' => '2 Bisleri 20L Water Cans',
            'added_by' => $accountant->id,
        ]);

        // 5. Create Sample Leads
        $lead1 = Lead::create([
            'business_id' => $doxa->id,
            'source' => 'META_ADS',
            'assigned_to' => $telecaller->id,
            'name' => 'Rajesh Kumar',
            'company_name' => 'RK Garments & Exports',
            'phone' => '9841122334',
            'email' => 'rajesh@rkgarments.in',
            'city' => 'Tirupur',
            'state' => 'Tamil Nadu',
            'requirement_notes' => 'Need complete B2B E-commerce Portal with GST Invoicing and Flutter Mobile App.',
            'budget_estimate' => 120000.00,
            'stage' => 'REQUIREMENT_COLLECTED',
            'temperature' => 'HOT',
            'is_duplicate' => false,
        ]);

        $lead2 = Lead::create([
            'business_id' => $doxa->id,
            'source' => 'WHATSAPP_BUSINESS',
            'assigned_to' => $telecaller->id,
            'partner_id' => $partner->id,
            'name' => 'Anitha Ramesh',
            'company_name' => 'Crown Hospitalities',
            'phone' => '9841155667',
            'email' => 'anitha@crownhotel.com',
            'city' => 'Chennai',
            'state' => 'Tamil Nadu',
            'requirement_notes' => 'Hotel Table Booking & Room Reservation Software.',
            'budget_estimate' => 85000.00,
            'stage' => 'QUOTATION_SENT',
            'temperature' => 'WARM',
        ]);

        // 6. Create Converted Client & Invoice
        $client = Client::create([
            'business_id' => $doxa->id,
            'lead_id' => $lead1->id,
            'client_code' => 'CLI-DOXA-001',
            'name' => 'Rajesh Kumar',
            'company_name' => 'RK Garments & Exports',
            'phone' => '9841122334',
            'email' => 'rajesh@rkgarments.in',
            'address' => '12, Cotton Market Road',
            'city' => 'Tirupur',
            'state' => 'Tamil Nadu',
            'state_code' => '33',
            'gstin' => '33AABCR1234M1Z2',
            'is_active' => true,
        ]);

        $quotation = Quotation::create([
            'business_id' => $doxa->id,
            'client_id' => $client->id,
            'lead_id' => $lead1->id,
            'quotation_number' => 'DOXA/QT/26-27/001',
            'quotation_date' => Carbon::now()->subDays(5)->toDateString(),
            'valid_until' => Carbon::now()->addDays(25)->toDateString(),
            'subtotal' => 100000.00,
            'discount_amount' => 5000.00,
            'taxable_amount' => 95000.00,
            'cgst_amount' => 8550.00,
            'sgst_amount' => 8550.00,
            'igst_amount' => 0.00,
            'total_amount' => 112100.00,
            'terms_conditions' => '50% Advance on project kickoff, 30% on Staging demo, 20% on live deployment.',
            'status' => 'CONVERTED_TO_INVOICE',
            'created_by' => $superAdmin->id,
        ]);

        QuotationItem::create([
            'quotation_id' => $quotation->id,
            'description' => 'B2B ERP Web Portal & Mobile App Suite',
            'hsn_sac_code' => '998314',
            'quantity' => 1,
            'unit_price' => 100000.00,
            'discount_percent' => 5.00,
            'taxable_value' => 95000.00,
            'gst_rate' => 18.00,
            'total' => 112100.00,
        ]);

        $invoice = Invoice::create([
            'business_id' => $doxa->id,
            'client_id' => $client->id,
            'quotation_id' => $quotation->id,
            'invoice_number' => 'DOXA/INV/26-27/001',
            'invoice_date' => Carbon::now()->subDays(3)->toDateString(),
            'due_date' => Carbon::now()->addDays(12)->toDateString(),
            'subtotal' => 100000.00,
            'discount_amount' => 5000.00,
            'taxable_amount' => 95000.00,
            'cgst_amount' => 8550.00,
            'sgst_amount' => 8550.00,
            'igst_amount' => 0.00,
            'total_amount' => 112100.00,
            'paid_amount' => 50000.00,
            'pending_balance' => 62100.00,
            'status' => 'PARTIALLY_PAID',
            'notes' => 'Project Kickoff 50% Advance Collected',
            'created_by' => $superAdmin->id,
        ]);

        InvoiceItem::create([
            'invoice_id' => $invoice->id,
            'description' => 'B2B ERP Web Portal & Mobile App Suite',
            'hsn_sac_code' => '998314',
            'quantity' => 1,
            'unit_price' => 100000.00,
            'discount_percent' => 5.00,
            'taxable_value' => 95000.00,
            'gst_rate' => 18.00,
            'total' => 112100.00,
        ]);

        Payment::create([
            'business_id' => $doxa->id,
            'invoice_id' => $invoice->id,
            'receipt_number' => 'REC/2026/0001',
            'payment_date' => Carbon::now()->subDays(2)->toDateString(),
            'amount' => 50000.00,
            'payment_mode' => 'UPI',
            'transaction_reference' => 'UPI/521487965412',
            'received_by' => $accountant->id,
            'notes' => 'Received via GPay QR Code',
        ]);

        // 7. Create Project, Task & Work Log
        $project = Project::create([
            'business_id' => $doxa->id,
            'client_id' => $client->id,
            'name' => 'RK Garments B2B Platform',
            'description' => 'B2B E-Commerce web catalog with wholesale cart and order tracker.',
            'start_date' => Carbon::now()->subDays(2)->toDateString(),
            'deadline' => Carbon::now()->addDays(28)->toDateString(),
            'progress_percent' => 35,
            'status' => 'IN_PROGRESS',
        ]);

        $task1 = Task::create([
            'project_id' => $project->id,
            'assigned_to' => $developer->id,
            'title' => 'Design High-Tech DB Schema & Authentication Layer',
            'description' => 'Create zero-trust multi-business migrations, models and seeders.',
            'priority' => 'HIGH',
            'status' => 'REVIEW',
            'estimated_hours' => 12.00,
            'actual_hours' => 10.50,
            'due_date' => Carbon::today()->toDateString(),
        ]);

        $workLog = TaskWorkLog::create([
            'task_id' => $task1->id,
            'user_id' => $developer->id,
            'work_date' => Carbon::today()->toDateString(),
            'completion_pct' => 100,
            'completed_summary' => 'Completed all 13 database migrations, models, relations, traits and RBAC guards.',
            'pending_summary' => 'Need approval to push to Staging build server.',
            'tomorrow_plan' => 'Begin Blade UI views and Web Dialer integration.',
            'status' => 'SUBMITTED',
            'submitted_at' => now(),
        ]);

        WorkLogMedia::create([
            'work_log_id' => $workLog->id,
            'media_type' => 'STAGING_LINK',
            'file_path_or_url' => 'http://localhost/DoxaOS/public/admin/dashboard',
            'created_at' => now(),
        ]);

        // 8. Create Maintenance Assets & Renewals
        MaintenanceAsset::create([
            'business_id' => $doxa->id,
            'client_id' => $client->id,
            'asset_type' => 'DOMAIN',
            'name' => 'rkgarments.in',
            'provider' => 'GoDaddy India',
            'purchase_date' => '2025-09-10',
            'expiry_date' => Carbon::now()->addDays(4)->toDateString(),
            'cost_price' => 899.00,
            'renewal_billing_amount' => 1500.00,
            'auto_renew' => false,
            'status' => 'EXPIRING_SOON',
        ]);

        MaintenanceAsset::create([
            'business_id' => $doxa->id,
            'client_id' => $client->id,
            'asset_type' => 'HOSTING',
            'name' => 'AWS EC2 Production Server (m5.large)',
            'provider' => 'Amazon Web Services',
            'purchase_date' => '2025-09-15',
            'expiry_date' => Carbon::now()->addDays(14)->toDateString(),
            'cost_price' => 4200.00,
            'renewal_billing_amount' => 6000.00,
            'auto_renew' => true,
            'status' => 'ACTIVE',
        ]);

        // 9. Attendance record for Developer today
        StaffAttendance::create([
            'business_id' => $doxa->id,
            'user_id' => $developer->id,
            'date' => Carbon::today()->toDateString(),
            'login_time' => Carbon::today()->addHours(9)->addMinutes(15),
            'total_active_seconds' => 18400,
            'total_idle_seconds' => 1200,
            'status' => 'PRESENT',
            'login_ip' => '127.0.0.1',
            'login_device' => 'Windows 11 PC (Chrome)',
            'is_logout_locked' => false,
        ]);

        // 10. Seed Teams, Granular Permissions, Enterprise RBAC Roles, and Team Members
        $this->call([
            TeamSeeder::class,
            PermissionSeeder::class,
            RoleSeeder::class,
            TeamStaffAndInternSeeder::class,
            ClientProjectSeeder::class,
        ]);
    }
}
