<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditTrail;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditTrail::with(['user', 'business']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                  ->orWhere('auditable_type', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('auditable_type')) {
            $query->where('auditable_type', 'like', "%{$request->auditable_type}%");
        }

        $rawActions = AuditTrail::select('action')->distinct()->orderBy('action')->pluck('action');
        $availableActions = [];
        foreach ($rawActions as $act) {
            $label = ucwords(strtolower(str_replace('_', ' ', $act)));
            $availableActions[$act] = $label;
        }

        $auditTrails = $query->latest('created_at')->paginate(10)->withQueryString();

        return view('admin.audit_trails.index', compact('auditTrails', 'availableActions'));
    }
}
