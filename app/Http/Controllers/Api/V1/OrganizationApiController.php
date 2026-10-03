<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrganizationApiController extends Controller
{
    /**
     * List all departments / teams with members count.
     */
    public function teams(Request $request): JsonResponse
    {
        $teams = Team::with(['users:id,name,email,role,is_active'])->get();

        return response()->json([
            'status' => 'success',
            'teams'  => $teams,
        ]);
    }

    /**
     * Staff & Interns directory with real-time online heartbeat status.
     */
    public function staff(Request $request): JsonResponse
    {
        $query = User::with(['teams', 'staffProfile'])
            ->where('is_active', true);

        if ($request->filled('type') && $request->type === 'intern') {
            $query->where('role', 'like', '%intern%');
        } elseif ($request->filled('team_id')) {
            $query->whereHas('teams', fn($tq) => $tq->where('teams.id', $request->team_id));
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%")
                  ->orWhere('role', 'like', "%{$s}%");
            });
        }

        $users = $query->paginate($request->get('per_page', 20));

        // Append calculated is_online based on 3-minute heartbeat
        $users->getCollection()->transform(function ($u) {
            $u->is_online = $u->last_heartbeat_at && $u->last_heartbeat_at >= now()->subMinutes(3);
            return $u;
        });

        return response()->json([
            'status' => 'success',
            'data'   => $users,
        ]);
    }
}
