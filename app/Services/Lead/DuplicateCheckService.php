<?php

namespace App\Services\Lead;

use App\Models\Lead;
use App\Models\Client;

class DuplicateCheckService
{
    public function findDuplicate(int $businessId, string $phone, ?string $email = null, ?string $company = null): ?array
    {
        // 1. Check existing leads
        $leadQuery = Lead::withoutGlobalScopes()
            ->where('business_id', $businessId)
            ->where(function ($q) use ($phone, $email, $company) {
                $q->where('phone', $phone);
                if (!empty($email)) {
                    $q->orWhere('email', $email);
                }
                if (!empty($company)) {
                    $q->orWhere('company_name', $company);
                }
            });

        $existingLead = $leadQuery->first();
        if ($existingLead) {
            return [
                'type' => 'EXISTING_LEAD',
                'record' => $existingLead,
                'message' => "Duplicate found in Leads pipeline: #{$existingLead->id} ({$existingLead->name})",
            ];
        }

        // 2. Check existing clients
        $clientQuery = Client::withoutGlobalScopes()
            ->where('business_id', $businessId)
            ->where(function ($q) use ($phone, $email, $company) {
                $q->where('phone', $phone);
                if (!empty($email)) {
                    $q->orWhere('email', $email);
                }
                if (!empty($company)) {
                    $q->orWhere('company_name', $company);
                }
            });

        $existingClient = $clientQuery->first();
        if ($existingClient) {
            return [
                'type' => 'EXISTING_CLIENT',
                'record' => $existingClient,
                'message' => "Client match: {$existingClient->name} ({$existingClient->client_code})",
            ];
        }

        return null;
    }
}
