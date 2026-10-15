<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\PartnerCommission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::with(['user', 'leads', 'commissions.invoice'])->paginate(10);
        $commissions = PartnerCommission::with(['partner.user', 'invoice.client', 'payment'])->latest()->paginate(10, ['*'], 'commissions_page');

        return view('admin.partners.index', compact('partners', 'commissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:30|unique:users,phone',
            'commission_type' => 'required|in:PERCENTAGE,FIXED',
            'commission_rate' => 'required|numeric|min:0',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make('partner@123'),
            'role' => 'digital_partner',
            'is_active' => true,
        ]);

        Partner::create([
            'user_id' => $user->id,
            'partner_code' => 'PRT-' . strtoupper(Str::random(6)),
            'commission_type' => $validated['commission_type'],
            'commission_rate' => $validated['commission_rate'],
            'total_earned' => 0.0,
            'total_paid' => 0.0,
            'pending_balance' => 0.0,
        ]);

        return back()->with('success', 'Digital partner onboarded successfully.');
    }

    /**
     * Update digital partner details.
     */
    public function update(Request $request, Partner $partner)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|unique:users,email,' . $partner->user_id,
            'phone' => 'required|string|max:30|unique:users,phone,' . $partner->user_id,
            'commission_type' => 'required|in:PERCENTAGE,FIXED',
            'commission_rate' => 'required|numeric|min:0',
        ]);

        $partner->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
        ]);

        $partner->update([
            'commission_type' => $validated['commission_type'],
            'commission_rate' => $validated['commission_rate'],
        ]);

        return back()->with('success', "Partner '{$partner->user->name}' updated successfully.");
    }

    public function disbursePayout(Request $request, PartnerCommission $commission)
    {
        $validated = $request->validate([
            'payout_reference' => 'required|string|max:100',
        ]);

        $commission->update([
            'status' => 'DISBURSED',
            'payout_reference' => $validated['payout_reference'],
            'disbursed_at' => now(),
        ]);

        $partner = $commission->partner;
        $partner->increment('total_paid', $commission->amount);
        $partner->decrement('pending_balance', $commission->amount);

        return back()->with('success', "Payout voucher #{$commission->id} marked as disbursed.");
    }

    /**
     * Toggle active/inactive status of a partner.
     */
    public function toggleStatus(Partner $partner)
    {
        $user = $partner->user;
        $user->update(['is_active' => !$user->is_active]);
        $statusStr = $user->is_active ? 'activated' : 'deactivated';

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => (bool)$user->is_active,
                'status_label' => $user->is_active ? 'Active' : 'Inactive',
                'message' => "Partner '{$user->name}' has been {$statusStr}."
            ]);
        }

        return back()->with('success', "Partner '{$user->name}' has been {$statusStr}.");
    }

    /**
     * Delete a partner.
     */
    public function destroy(Partner $partner)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('client.edit'), 403, 'Zero-Trust RBAC: Access Denied.');

        $name = $partner->user->name ?? 'Partner';
        
        // Detach leads
        \App\Models\Lead::where('partner_id', $partner->id)->update(['partner_id' => null]);
        
        $user = $partner->user;
        $partner->delete();
        
        if ($user && $user->role === 'digital_partner') {
            $user->delete();
        }

        return back()->with('success', "Partner '{$name}' deleted successfully.");
    }
}
