<?php

namespace App\Repositories;

use App\Models\Project;
use App\Models\Task;
use App\Models\TaskWorkLog;
use Illuminate\Pagination\LengthAwarePaginator;

class ProjectRepository
{
    public function getPaginatedProjects(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = Project::with(['client', 'tasks.assignedUser']);

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhereHas('client', function($cq) use ($s) {
                      $cq->where('name', 'like', "%{$s}%");
                  });
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['type']) && in_array($filters['type'], ['product', 'service'])) {
            $query->where('project_type', $filters['type']);
        }

        if (!empty($filters['platform'])) {
            $query->where('platform_type', $filters['platform']);
        }

        return $query->latest()->paginate($perPage)->withQueryString();
    }

    public function getPendingApprovals(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = TaskWorkLog::with(['task.project', 'user', 'media'])
            ->where('status', 'SUBMITTED');

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function($q) use ($s) {
                $q->whereHas('user', function($uq) use ($s) {
                    $uq->where('name', 'like', "%{$s}%");
                })
                ->orWhereHas('task', function($tq) use ($s) {
                    $tq->where('title', 'like', "%{$s}%")
                      ->orWhereHas('project', function($pq) use ($s) {
                          $pq->where('name', 'like', "%{$s}%");
                      });
                });
            });
        }

        if (!empty($filters['project_id'])) {
            $query->whereHas('task', function($tq) use ($filters) {
                $tq->where('project_id', $filters['project_id']);
            });
        }

        return $query->latest('work_date')->paginate($perPage)->withQueryString();
    }
}
