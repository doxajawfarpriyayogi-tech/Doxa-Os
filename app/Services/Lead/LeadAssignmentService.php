<?php

namespace App\Services\Lead;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class LeadAssignmentService
{
    public function autoAssignRoundRobin(Lead $lead): Lead
    {
        $telecallers = User::withoutGlobalScopes()
            ->where('business_id', $lead->business_id)
            ->whereIn('role', [
                'telecalling_staff',
                'telecalling_head',
                'sales_staff',
                'sales_head',
                'telecaller',
                'admin',
                'super_admin'
            ])
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        if ($telecallers->isEmpty()) {
            return $lead;
        }

        $cacheKey = "round_robin_lead_index_b_{$lead->business_id}";
        $lastIndex = Cache::get($cacheKey, 0);

        $nextIndex = ($lastIndex + 1) % $telecallers->count();
        Cache::put($cacheKey, $nextIndex, 86400);

        $assignedUser = $telecallers[$nextIndex];
        $lead->update(['assigned_to' => $assignedUser->id]);

        return $lead;
    }
}
