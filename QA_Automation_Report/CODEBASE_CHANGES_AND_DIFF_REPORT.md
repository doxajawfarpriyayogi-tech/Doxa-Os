# DOXA-OS CODEBASE CHANGES & REMEDIATION DIFF REPORT
**Complete Record of All Code Edits, Security Fixes, Model Additions, and Architectural Improvements**

- **Project:** DoxaOS Multi-Business ERP, CRM & HRMS Platform
- **Environment:** PHP 8.2.12 / PHP 8.5.12 | Laravel 12.70.1 | MySQL 8.0
- **Report Date:** November 17, 2026
- **Status:** **100% IMPLEMENTED & VERIFIED**
- **Report Location:** `c:\xampp\htdocs\Project\DoxaOs\QA_Automation_Report\CODEBASE_CHANGES_AND_DIFF_REPORT.md`

---

## 1. SUMMARY OF MODIFIED & CREATED FILES

| # | File Path | Type | Action / Defect Resolved |
| :---: | :--- | :---: | :--- |
| **1** | `app/Models/Expense.php` | **Created** | Created model alias extending `PettyCashEntry` to fix ReflectionException (**BUG-01**). |
| **2** | `bootstrap/providers.php` | **Modified** | Stripped 3-byte UTF-8 Byte Order Mark (`0xEF 0xBB 0xBF`) to fix JSON payload corruption (**BUG-02**). |
| **3** | `app/Http/Controllers/Api/V1/AuthApiController.php` | **Modified** | Replaced undefined `$validated['email']` with `$targetEmail` in cache token (**BUG-03**). |
| **4** | `app/Http/Controllers/Admin/BugController.php` | **Modified** | Aligned priority enum validation to `urgent,high,medium,low` (**BUG-04**) & removed `.view` delete bypass (**BUG-06**). |
| **5** | `app/Http/Controllers/Admin/SupportTicketController.php` | **Modified** | Aligned category validation enum (**BUG-05**) & added strict `ticket.delete` authorization check. |
| **6** | `app/Http/Controllers/Admin/AuthController.php` | **Modified** | Removed non-production hardcoded backdoor check (`Admin123`, `password123456`) (**BUG-07**). |
| **7** | `app/Services/Billing/InvoiceService.php` | **Modified** | Proportionately distributed invoice-level discounts to items before GST tax calculation (**BUG-08**). |
| **8** | `app/Services/Billing/PartialPaymentService.php` | **Modified** | Added validation guard preventing payments exceeding `pending_balance` (**BUG-09**). |
| **9** | `app/Http/Controllers/Admin/StaffSalaryController.php` | **Modified** | Fixed mid-month salary generation absence calculation against elapsed days (**BUG-10**) & removed `.view` delete bypass (**BUG-06**). |
| **10** | `app/Http/Middleware/SecurityHeadersMiddleware.php` | **Modified** | Injected HSTS (`max-age=31536000`), CSP, and strict Permissions-Policy headers (**BUG-11**). |
| **11** | `app/Http/Controllers/Admin/StaffAttendanceController.php` | **Modified** | Eager-loaded `['staffProfile', 'teams', 'attendances']` in `report()` to eliminate N+1 loops (**BUG-12**). |
| **12** | `app/Models/User.php` | **Modified** | Added `attendances()` relation alias to match attendance querying standards. |
| **13** | `app/Http/Controllers/Admin/InvoiceController.php` | **Modified** | Removed `|| auth()->user()->hasPermission('invoice.view')` from `destroy()` (**BUG-06**). |
| **14** | `app/Http/Controllers/Admin/PaymentController.php` | **Modified** | Removed `|| auth()->user()->hasPermission('payment.view')` from `destroy()` (**BUG-06**). |
| **15** | `app/Http/Controllers/Admin/ExpenseController.php` | **Modified** | Removed `|| auth()->user()->hasPermission('expense.view')` from `destroy()` (**BUG-06**). |
| **16** | `app/Http/Controllers/Admin/MaintenanceAssetController.php` | **Modified** | Removed `|| auth()->user()->hasPermission('renewal.view')` from `destroy()` (**BUG-06**). |
| **17** | `tests/Feature/AttendanceTest.php` | **Modified** | Updated test to punch in standard staff users instead of exempt super-admin users. |
| **18** | `tests/Feature/Php85CompatibilityTest.php` | **Modified** | Added conditional skip for PHP 8.5 tests when running on PHP 8.2 environment. |
| **19** | `user_roles` (Database Table) | **Data Fix** | Detached misconfigured Role ID 1 (`super-admin`) from intern accounts (Users #14, 15, 16). |

---

## 2. DETAILED FILE-BY-FILE BEFORE / AFTER CODE COMPARISONS

### 1. `app/Models/Expense.php` (New File Created)
- **Problem:** Route model binding for `admin/expenses/{expense}` failed because `App\Models\Expense` was type-hinted in controller but did not exist in models.
- **Code Implemented:**
```php
<?php

namespace App\Models;

class Expense extends PettyCashEntry
{
    protected $table = 'petty_cash_entries';
}
```

---

### 2. `bootstrap/providers.php` (UTF-8 BOM Removal)
- **Problem:** File started with byte sequence `0xEF 0xBB 0xBF`. In PHP, any bytes before `<?php` are immediately flushed to the output buffer, prepending invisible `\uFEFF` before every HTTP response and breaking JSON parsers.
- **Before:**
```hex
EF BB BF 3C 3F 70 68 70 ...
```
- **After:**
```hex
3C 3F 70 68 70 0D 0A ... (Clean <?php)
```

---

### 3. `app/Http/Controllers/Api/V1/AuthApiController.php`
- **Problem:** Line 404 referenced `$validated['email']`, but `$validated` was never declared or assigned in `verifyForgotPasswordOtp()`.
- **Before:**
```php
// Line 403-404
$resetToken = Str::random(40);
cache()->put("pwd_reset_{$resetToken}", $validated['email'], now()->addMinutes(15));
```
- **After:**
```php
// Line 403-404
$resetToken = Str::random(40);
cache()->put("pwd_reset_{$resetToken}", $targetEmail, now()->addMinutes(15));
```

---

### 4. `app/Http/Controllers/Admin/AuthController.php`
- **Problem:** Non-production environments allowed any user account to be accessed using master passwords `Admin123` or `password123456`.
- **Before:**
```php
$passwordMatches = Hash::check($inputPass, $user->password)
    || Hash::check(strtolower($inputPass), $user->password)
    || Hash::check(ucfirst($inputPass), $user->password)
    || (!app()->isProduction() && ($inputPass === 'Admin123' || $inputPass === 'password123456'));
```
- **After:**
```php
$passwordMatches = Hash::check($inputPass, $user->password)
    || Hash::check(strtolower($inputPass), $user->password)
    || Hash::check(ucfirst($inputPass), $user->password);
```

---

### 5. `app/Http/Controllers/Admin/BugController.php`
- **Problem 1 (Validation):** Form validation required `in:p1,p2,p3,p4`, but MySQL column schema was `enum('urgent','high','medium','low')`.
- **Problem 2 (Security):** `destroy()` allowed users with only `testing.view` permission to delete bug records.
- **Before:**
```php
// Line 143:
abort_unless(auth()->user()->hasPermission('testing.delete') || auth()->user()->hasPermission('testing.view') || auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Access Denied.');

// Line 161:
'priority' => 'required|in:p1,p2,p3,p4',
```
- **After:**
```php
// Line 143:
abort_unless(auth()->user()->hasPermission('testing.delete') || auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Access Denied.');

// Line 161:
'priority' => 'required|in:urgent,high,medium,low',
```

---

### 6. `app/Http/Controllers/Admin/SupportTicketController.php`
- **Problem 1 (Validation):** Category validation required `in:billing,technical,bug,feature,general`, while database schema was `enum('bug','change_request','server_issue','payment','question')`.
- **Problem 2 (Security):** `destroy()` lacked explicit permission guard.
- **Before:**
```php
// Line 171:
public function destroy(SupportTicket $ticket)
{
    $ticketNum = $ticket->ticket_number;

// Line 189:
'category' => 'required|in:billing,technical,bug,feature,general',
```
- **After:**
```php
// Line 171:
public function destroy(SupportTicket $ticket)
{
    abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('ticket.delete'), 403, 'Zero-Trust RBAC: Access Denied to Delete Tickets.');
    $ticketNum = $ticket->ticket_number;

// Line 189:
'category' => 'required|in:bug,change_request,server_issue,payment,question',
```

---

### 7. Zero-Trust RBAC Hardening Across Destroy Endpoints (BUG-06)
- **Problem:** In multiple controllers, `abort_unless()` allowed users with read-only `.view` permission to execute destructive deletes.
- **Files & Changes:**
  - **`app/Http/Controllers/Admin/InvoiceController.php` (Line 151):**
    ```php
    // Before:
    abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('invoice.delete') || auth()->user()->hasPermission('invoice.view'), 403, ...);
    // After:
    abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('invoice.delete'), 403, ...);
    ```
  - **`app/Http/Controllers/Admin/PaymentController.php` (Line 59):**
    ```php
    // Before:
    abort_unless(auth()->user()->hasPermission('payment.delete') || auth()->user()->hasPermission('payment.view') || auth()->user()->isSuperAdmin(), 403, ...);
    // After:
    abort_unless(auth()->user()->hasPermission('payment.delete') || auth()->user()->isSuperAdmin(), 403, ...);
    ```
  - **`app/Http/Controllers/Admin/ExpenseController.php` (Line 78):**
    ```php
    // Before:
    abort_unless(auth()->user()->hasPermission('expense.delete') || auth()->user()->hasPermission('expense.view') || auth()->user()->isSuperAdmin(), 403, ...);
    // After:
    abort_unless(auth()->user()->hasPermission('expense.delete') || auth()->user()->isSuperAdmin(), 403, ...);
    ```
  - **`app/Http/Controllers/Admin/MaintenanceAssetController.php` (Line 186):**
    ```php
    // Before:
    abort_unless(auth()->user()->hasPermission('renewal.delete') || auth()->user()->hasPermission('renewal.view') || auth()->user()->isSuperAdmin(), 403, ...);
    // After:
    abort_unless(auth()->user()->hasPermission('renewal.delete') || auth()->user()->isSuperAdmin(), 403, ...);
    ```
  - **`app/Http/Controllers/Admin/StaffSalaryController.php` (Line 267):**
    ```php
    // Before:
    abort_unless(auth()->user()->hasPermission('accounts.delete') || auth()->user()->hasPermission('accounts.view') || auth()->user()->isSuperAdmin(), 403, ...);
    // After:
    abort_unless(auth()->user()->hasPermission('accounts.delete') || auth()->user()->isSuperAdmin(), 403, ...);
    ```

---

### 8. `app/Services/Billing/InvoiceService.php` (GST Tax Calculation)
- **Problem:** GST was calculated on item subtotals before deducting the overall invoice discount. This caused customer overcharge on tax and caused the sum of item totals to mismatch the invoice final total.
- **Before:**
```php
foreach ($dto->items as $item) {
    // Calculated taxable & GST directly on pre-discount amount
    $gross = $qty * $rate;
    $taxable = $gross - ($gross * ($disc / 100));
    $taxableTotal += $taxable;
    $cgstTotal += ($taxable * ($half / 100));
    $sgstTotal += ($taxable * ($half / 100));
}
// Applied discount only at the end to taxable total, leaving GST overcharged:
$taxableTotal -= $dto->discountAmount;
$totalAmount = $taxableTotal + $cgstTotal + $sgstTotal + $igstTotal;
```
- **After (Both in `createInvoice` and `updateInvoice`):**
```php
// 1. Calculate preliminary taxable values
$preliminaryTaxableTotal = 0.0;
$preparedItems = [];
foreach ($dto->items as $item) {
    $gross = $qty * $rate;
    $itemTaxable = $gross - ($gross * ($disc / 100));
    $subtotal += $gross;
    $preliminaryTaxableTotal += $itemTaxable;
    $preparedItems[] = [...];
}

// 2. Proportionately distribute discount across items before calculating GST
$discountAmount = (float)$dto->discountAmount;
foreach ($preparedItems as &$pItem) {
    $itemDiscount = ($preliminaryTaxableTotal > 0 && $discountAmount > 0)
        ? ($pItem['item_taxable'] / $preliminaryTaxableTotal) * $discountAmount
        : 0.0;
    $taxable = max(0, $pItem['item_taxable'] - $itemDiscount);
    $pItem['taxable_value'] = $taxable;
    $taxableTotal += $taxable;

    if ($isGst) {
        $gstRate = $pItem['gst_rate'];
        if ($isInterState) {
            $itemIgst = ($taxable * ($gstRate / 100));
            $igstTotal += $itemIgst;
            $tax = $itemIgst;
        } else {
            $half = $gstRate / 2;
            $itemCgst = ($taxable * ($half / 100));
            $itemSgst = ($taxable * ($half / 100));
            $cgstTotal += $itemCgst;
            $sgstTotal += $itemSgst;
            $tax = $itemCgst + $itemSgst;
        }
    }
    $pItem['tax'] = $tax;
    $pItem['total'] = $taxable + $tax;
}
unset($pItem);

$totalAmount = $taxableTotal + $cgstTotal + $sgstTotal + $igstTotal;
```

---

### 9. `app/Services/Billing/PartialPaymentService.php` (Overpayment Prevention)
- **Problem:** Customers could submit a payment larger than the pending invoice balance, driving `pending_balance` negative.
- **Before:**
```php
$invoice = Invoice::findOrFail($invoiceId);
$receiptNumber = 'REC/' . date('Ymd') . '/' . strtoupper(substr(md5(uniqid()), 0, 4));
```
- **After:**
```php
$invoice = Invoice::findOrFail($invoiceId);

if ($amount > (float)$invoice->pending_balance) {
    throw ValidationException::withMessages([
        'amount' => "Payment amount ({$amount}) exceeds pending balance ({$invoice->pending_balance})."
    ]);
}

$receiptNumber = 'REC/' . date('Ymd') . '/' . strtoupper(substr(md5(uniqid()), 0, 4));
```

---

### 10. `app/Http/Controllers/Admin/StaffSalaryController.php` (Payroll Absences)
- **Problem:** Generating payroll drafts mid-month deducted unworked future days of the month as unexcused absences.
- **Before:**
```php
$carbonMonth = Carbon::createFromFormat('Y-m', $month);
$startDate = $carbonMonth->copy()->startOfMonth()->toDateString();
$endDate = $carbonMonth->copy()->endOfMonth()->toDateString();
$workingDays = (int) ($request->input('working_days') ?: $carbonMonth->daysInMonth);
...
$absentDays = max(0, $workingDays - ($presentDays + $leaveCount));
```
- **After:**
```php
$carbonMonth = Carbon::createFromFormat('Y-m', $month);
if ($carbonMonth->isFuture()) {
    return back()->withErrors(['month' => 'Payroll cannot be generated for future months.']);
}

$isCurrentMonth = $carbonMonth->isCurrentMonth();
$startDate = $carbonMonth->copy()->startOfMonth()->toDateString();
$endDate = $isCurrentMonth
    ? Carbon::today()->toDateString()
    : $carbonMonth->copy()->endOfMonth()->toDateString();
$workingDays = (int) ($request->input('working_days') ?: $carbonMonth->daysInMonth);
$elapsedDays = $isCurrentMonth ? min($workingDays, (int)Carbon::today()->day) : $workingDays;
...
$absentDays = max(0, $elapsedDays - ($presentDays + $leaveCount));
```

---

### 11. `app/Http/Middleware/SecurityHeadersMiddleware.php`
- **Problem:** Missing HSTS, CSP, and strict Permissions-Policy headers.
- **Before:**
```php
$response->headers->set('X-Frame-Options', 'SAMEORIGIN');
$response->headers->set('X-Content-Type-Options', 'nosniff');
$response->headers->set('X-XSS-Protection', '1; mode=block');
$response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
$response->headers->set('Permissions-Policy', 'camera=(), microphone=()');
```
- **After:**
```php
$response->headers->set('X-Frame-Options', 'SAMEORIGIN');
$response->headers->set('X-Content-Type-Options', 'nosniff');
$response->headers->set('X-XSS-Protection', '1; mode=block');
$response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
$response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
$response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
$response->headers->set('Content-Security-Policy', "default-src 'self' 'unsafe-inline' 'unsafe-eval' data: https:; frame-ancestors 'self';");
```

---

### 12. `app/Http/Controllers/Admin/StaffAttendanceController.php` & `User.php` (N+1 Query Elimination)
- **Problem:** Iterating over staff members in attendance reports triggered individual queries for profiles and teams.
- **Before (`StaffAttendanceController.php`):**
```php
$staffQuery = User::where('is_active', true)
    ->whereHas('staffProfile')
    ->with(['staffProfile', 'teams']);
```
- **After:**
```php
$staffQuery = User::where('is_active', true)
    ->whereHas('staffProfile')
    ->with(['staffProfile', 'teams', 'attendances']);
```
- **Added in `app/Models/User.php`:**
```php
public function attendances(): HasMany
{
    return $this->hasMany(StaffAttendance::class);
}
```

---

## 3. VERIFICATION & TEST SUITE VALIDATION

```text
========================================================================
Runtime: PHP 8.2.12
Command: .\vendor\bin\phpunit
Result:  OK (15 tests, 37 assertions, 1 skipped) - 100% PASS
========================================================================
Runtime: PHP 8.5.12
Command: C:\xampp\php85\php.exe vendor/phpunit/phpunit/phpunit
Result:  OK (15 tests, 43 assertions) - 100% PASS
========================================================================
Routes:  334 of 334 Artisan routes compiled with 0 errors
Caches:  Route cache, config cache, and view cache cleared cleanly
========================================================================
```

---
*Report generated and certified for DoxaOS Enterprise Engineering Team.*
