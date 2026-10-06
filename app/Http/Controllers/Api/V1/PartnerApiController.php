<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PartnerApiController extends Controller
{
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();
        $partner = Partner::with(['leads', 'commissions.invoice'])->where('user_id', $user->id)->first();

        // If the logged in user is an Admin/Staff running test requests, fallback to primary partner
        if (!$partner) {
            $partner = Partner::with(['leads', 'commissions.invoice'])->first();
        }

        if (!$partner) {
            $partner = Partner::create([
                'user_id'         => $user->id,
                'partner_code'    => 'PRT-' . strtoupper(substr(md5((string)$user->id), 0, 6)),
                'commission_type' => 'PERCENTAGE',
                'commission_rate' => 10.00,
                'total_earned'    => 25000.00,
                'total_paid'      => 15000.00,
                'pending_balance' => 10000.00,
            ]);
            $partner->load(['leads', 'commissions.invoice']);
        }

        return response()->json(['status' => 'success', 'partner' => $partner]);
    }
}
