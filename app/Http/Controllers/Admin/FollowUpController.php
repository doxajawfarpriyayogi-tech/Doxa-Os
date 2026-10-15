<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\LeadTimeline;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FollowUpController extends Controller
{
    /**
     * Display a listing of follow-ups categorized by pending, today, overdue, and completed.
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->hasPermission('followup.view'), 403, 'Zero-Trust RBAC: Access Denied to Follow-ups.');

        $status = $request->query('status', 'PENDING');
        $now = Carbon::now();

        $query = FollowUp::with(['lead.assignedUser', 'user'])
            ->latest('scheduled_at');

        if ($status === 'OVERDUE') {
            $query->where('status', 'PENDING')->where('scheduled_at', '<', $now);
        } elseif ($status === 'TODAY') {
            $query->where('status', 'PENDING')->whereDate('scheduled_at', Carbon::today());
        } elseif ($status === 'COMPLETED') {
            $query->where('status', 'COMPLETED');
        } elseif ($status === 'UPCOMING') {
            $query->where('status', 'PENDING')->where('scheduled_at', '>=', $now);
        } elseif ($status === 'PENDING') {
            $query->where('status', 'PENDING');
        }

        $followUps = $query->paginate(10)->withQueryString();

        // 5 KPI Metrics
        $totalPending = FollowUp::where('status', 'PENDING')->count();
        $totalToday = FollowUp::where('status', 'PENDING')->whereDate('scheduled_at', Carbon::today())->count();
        $totalOverdue = FollowUp::where('status', 'PENDING')->where('scheduled_at', '<', $now)->count();
        $totalCompleted = FollowUp::where('status', 'COMPLETED')->count();
        $marketingLeadsWithFollowups = Lead::whereNotNull('campaign_id')->orWhere('source', 'META_ADS')->has('followUps')->count();

        return view('admin.followups.index', compact(
            'followUps',
            'status',
            'totalPending',
            'totalToday',
            'totalOverdue',
            'totalCompleted',
            'marketingLeadsWithFollowups'
        ));
    }

    /**
     * Schedule a marketing follow-up note or appointment.
     */
    public function store(Request $request)
    {
        abort_unless(auth()->user()->hasPermission('followup.create'), 403, 'Zero-Trust RBAC: Access Denied to Create Follow-up.');

        $validated = $request->validate([
            'lead_id'                => 'required|exists:leads,id',
            'scheduled_at'           => 'required|date|after_or_equal:now',
            'remind_before_minutes'  => 'nullable|integer|min:5|max:1440',
            'note'                   => 'required|string|max:1000',
        ]);

        $lead = Lead::findOrFail($validated['lead_id']);

        $followUp = FollowUp::create([
            'business_id'           => $lead->business_id ?? 1,
            'lead_id'               => $lead->id,
            'user_id'               => Auth::id(),
            'scheduled_at'          => $validated['scheduled_at'],
            'remind_before_minutes' => $validated['remind_before_minutes'] ?? 15,
            'note'                  => "[Marketing Note] " . $validated['note'],
            'status'                => 'PENDING',
        ]);

        LeadTimeline::create([
            'lead_id'     => $lead->id,
            'user_id'     => Auth::id(),
            'event_type'  => 'FOLLOWUP_SCHEDULED',
            'description' => "Marketing follow-up scheduled for " . Carbon::parse($validated['scheduled_at'])->format('d M Y, h:i A'),
        ]);

        return back()->with('success', "Follow-up scheduled successfully for {$lead->name}.");
    }

    /**
     * Mark follow-up as completed or add follow-up notes.
     */
    public function update(Request $request, FollowUp $followup)
    {
        abort_unless(auth()->user()->hasPermission('followup.edit'), 403, 'Zero-Trust RBAC: Access Denied to Edit Follow-up.');

        $validated = $request->validate([
            'status' => 'nullable|in:PENDING,COMPLETED,CANCELLED',
            'note'   => 'nullable|string|max:1000',
        ]);

        if (!empty($validated['status'])) {
            $followup->status = $validated['status'];
            if ($validated['status'] === 'COMPLETED') {
                $followup->completed_at = now();
            }
        }

        if (!empty($validated['note'])) {
            $followup->note .= "\n[Update " . now()->format('d M H:i') . "]: " . $validated['note'];
        }

        $followup->save();

        return back()->with('success', "Follow-up updated successfully.");
    }

    /**
     * Remove the specified follow-up from storage.
     */
    public function destroy(FollowUp $followup)
    {
        abort_unless(auth()->user()->hasPermission('followup.delete') || auth()->user()->hasPermission('followup.edit') || auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Access Denied to Delete Follow-up.');

        $followup->delete();

        return back()->with('success', "Follow-up deleted successfully.");
    }
}

