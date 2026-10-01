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

        if (!$partner) {
            return response()->json(['status' => 'error', 'message' => 'Partner record not found.'], 404);
        }

        return response()->json(['status' => 'success', 'partner' => $partner]);
    }
}
