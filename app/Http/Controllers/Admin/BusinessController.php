<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Business;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BusinessController extends Controller
{
    public function index()
    {
        $businesses = Business::withCount(['users', 'leads', 'clients', 'projects'])->paginate(10);
        return view('admin.businesses.index', compact('businesses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'legal_name' => 'nullable|string|max:191',
            'email' => 'required|email|max:191',
            'phone' => 'required|string|max:30',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'state_code' => 'required|string|max:10',
            'pincode' => 'required|string|max:20',
            'gst_mode' => 'required|in:GST_REGISTERED,NON_GST',
            'gstin' => 'nullable|string|max:30',
            'pan_number' => 'nullable|string|max:20',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_no' => 'nullable|string|max:50',
            'bank_ifsc' => 'nullable|string|max:20',
            'upi_id' => 'nullable|string|max:100',
            'invoice_prefix' => 'nullable|string|max:30',
            'quotation_prefix' => 'nullable|string|max:30',
        ]);

        $validated['uuid'] = Str::uuid()->toString();
        $validated['address_line1'] = $request->input('address_line1', $validated['city']);
        $validated['invoice_prefix'] = $validated['invoice_prefix'] ?? 'INV/';
        $validated['quotation_prefix'] = $validated['quotation_prefix'] ?? 'QT/';

        Business::create($validated);

        return back()->with('success', "Business '{$validated['name']}' created successfully.");
    }

    /**
     * Update business profile.
     */
    public function update(Request $request, Business $business)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'legal_name' => 'nullable|string|max:191',
            'email' => 'required|email|max:191',
            'phone' => 'required|string|max:30',
            'city' => 'required|string|max:100',
            'state_code' => 'required|string|max:10',
            'gst_mode' => 'required|in:GST_REGISTERED,NON_GST',
            'gstin' => 'nullable|string|max:30',
            'invoice_prefix' => 'nullable|string|max:30',
            'quotation_prefix' => 'nullable|string|max:30',
        ]);

        $business->update($validated);

        return back()->with('success', "Business '{$business->name}' updated successfully.");
    }

    /**
     * Toggle active/inactive status of a business.
     */
    public function toggleStatus(Business $business)
    {
        $business->update(['is_active' => !$business->is_active]);
        $statusStr = $business->is_active ? 'activated' : 'deactivated';

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => (bool)$business->is_active,
                'status_label' => $business->is_active ? 'Active' : 'Inactive',
                'message' => "Business '{$business->name}' has been {$statusStr}."
            ]);
        }

        return back()->with('success', "Business '{$business->name}' has been {$statusStr}.");
    }

    /**
     * Delete a business profile.
     */
    public function destroy(Business $business)
    {
        abort_unless(auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Only Super Admin can delete business entities.');

        if (Business::count() <= 1) {
            return back()->with('error', 'Cannot delete the primary/last remaining business entity.');
        }

        $name = $business->name;
        $business->delete();

        return back()->with('success', "Business '{$name}' deleted successfully.");
    }
}
