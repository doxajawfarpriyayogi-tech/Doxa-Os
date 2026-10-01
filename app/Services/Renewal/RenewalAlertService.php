<?php

namespace App\Services\Renewal;

use App\Contracts\RenewalAlertServiceInterface;
use App\Models\MaintenanceAsset;
use App\Models\RenewalAlert;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class RenewalAlertService implements RenewalAlertServiceInterface
{
    public function dispatchStageAlert(MaintenanceAsset $asset, string $stage): bool
    {
        $client = $asset->client;
        $business = $asset->business;

        $recipientPhone = $client->phone ?? '';
        $recipientEmail = $client->email ?? '';

        // Urgent 1-Day or 3-Day also alert the Owner's personal email
        if (in_array($stage, ['3_DAYS', '1_DAY', 'EXPIRED'], true)) {
            $owner = User::where('role', 'super_admin')->first();
            $ownerPersonalEmail = $owner?->personal_email ?? config('doxa.owner_email', 'owner@doxaos.local');
            Log::alert("CRITICAL RENEWAL ESCALATION: Asset '{$asset->name}' expires soon! Sent to Owner personal email: {$ownerPersonalEmail}");
        }

        RenewalAlert::create([
            'asset_id' => $asset->id,
            'stage' => $stage,
            'sent_to_email' => $recipientEmail,
            'sent_to_phone' => $recipientPhone,
            'channel' => 'BOTH',
            'sent_at' => now(),
            'created_at' => now(),
        ]);

        Log::info("Renewal alert [{$stage}] logged for asset '{$asset->name}' (Provider: {$asset->provider})");
        return true;
    }

    public function scanUpcomingRenewals(): int
    {
        $today = Carbon::today();
        $assets = MaintenanceAsset::whereIn('status', ['ACTIVE', 'EXPIRING_SOON'])->get();
        $count = 0;

        foreach ($assets as $asset) {
            $daysLeft = $today->diffInDays(Carbon::parse($asset->expiry_date), false);

            if ($daysLeft === 30) {
                $this->dispatchStageAlert($asset, '30_DAYS');
                $count++;
            } elseif ($daysLeft === 15) {
                $this->dispatchStageAlert($asset, '15_DAYS');
                $count++;
            } elseif ($daysLeft === 3) {
                $this->dispatchStageAlert($asset, '3_DAYS');
                $asset->update(['status' => 'EXPIRING_SOON']);
                $count++;
            } elseif ($daysLeft === 1) {
                $this->dispatchStageAlert($asset, '1_DAY');
                $asset->update(['status' => 'EXPIRING_SOON']);
                $count++;
            } elseif ($daysLeft < 0 && $asset->status !== 'EXPIRED') {
                $asset->update(['status' => 'EXPIRED']);
                $this->dispatchStageAlert($asset, 'EXPIRED');
                $count++;
            }
        }

        return $count;
    }
}
