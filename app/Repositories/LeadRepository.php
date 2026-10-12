<?php

namespace App\Repositories;

use App\Models\Lead;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class LeadRepository
{
    public function getPaginatedLeads(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Lead::with(['assignedUser', 'partner']);

        // Handle KPI card filter
        if (!empty($filters['kpi'])) {
            switch (strtolower($filters['kpi'])) {
                case 'new':
                    $query->where('stage', 'NEW');
                    break;
                case 'in_progress':
                case 'progress':
                    $query->whereIn('stage', ['CONTACTED', 'REQUIREMENT_COLLECTED', 'QUOTATION_SENT', 'NEGOTIATION', 'IN_PROGRESS']);
                    break;
                case 'hot':
                    if (empty($filters['temperature'])) {
                        $query->where('temperature', 'HOT');
                    }
                    break;
                case 'won':
                case 'converted':
                case 'converted_won':
                    $query->where('stage', 'CONVERTED_WON');
                    break;
                case 'total':
                case 'all':
                    // All leads
                    break;
            }
        }

        if (!empty($filters['stage']) && empty($filters['kpi'])) {
            if (in_array(strtoupper($filters['stage']), ['IN_PROGRESS', 'PROGRESS'])) {
                $query->whereIn('stage', ['CONTACTED', 'REQUIREMENT_COLLECTED', 'QUOTATION_SENT', 'NEGOTIATION', 'IN_PROGRESS']);
            } else {
                $query->where('stage', $filters['stage']);
            }
        }
        if (!empty($filters['source'])) {
            $query->where('source', $filters['source']);
        }
        if (!empty($filters['temperature'])) {
            $query->where('temperature', $filters['temperature']);
        }
        $assignedTo = $filters['assigned_to'] ?? ($filters['assignee'] ?? null);
        if (!empty($assignedTo)) {
            $query->where('assigned_to', $assignedTo);
        }
        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('company_name', 'like', "%{$s}%");
            });
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function getLeadsGroupedByStage(): array
    {
        $stages = ['NEW', 'CONTACTED', 'REQUIREMENT_COLLECTED', 'QUOTATION_SENT', 'NEGOTIATION', 'CONVERTED_WON', 'LOST'];
        $grouped = [];

        foreach ($stages as $stage) {
            $grouped[$stage] = Lead::with(['assignedUser'])->where('stage', $stage)->latest()->get();
        }

        return $grouped;
    }
}
