<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InternTraining;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class InternTrainingController extends Controller
{
    /**
     * Display a listing of intern trainings.
     */
    public function index(Request $request): View
    {
        $viewer = auth()->user();
        abort_unless($viewer->hasPermission('training.view'), 403, 'Zero-Trust RBAC: Access Denied to Intern Training.');

        $status = $request->query('status');
        $query = InternTraining::with(['intern.staffProfile', 'trainer'])
            ->latest('training_date');

        // RBAC Viewer Scoping & Privacy Isolation
        if ($viewer->isIntern()) {
            // Intern sees ONLY their own training history
            $query->where('intern_id', $viewer->id);
            $baseCountQuery = InternTraining::where('intern_id', $viewer->id);
            $totalInterns = 1;
            $interns = collect([$viewer]);
        } elseif ($viewer->isStaff()) {
            // Staff sees interns in their team / department
            $teamIds = $viewer->teams()->pluck('teams.id')->toArray();
            $dept = $viewer->staffProfile?->department;

            $internFilter = function ($iq) use ($teamIds, $dept) {
                $iq->where('role', 'intern')
                   ->where(function ($sub) use ($teamIds, $dept) {
                       if (!empty($teamIds)) {
                           $sub->whereHas('teams', fn($tt) => $tt->whereIn('teams.id', $teamIds));
                       }
                       if (!empty($dept)) {
                           $sub->orWhereHas('staffProfile', fn($sp) => $sp->where('department', $dept));
                       }
                   });
            };

            $query->whereHas('intern', $internFilter);
            $baseCountQuery = InternTraining::whereHas('intern', $internFilter);
            $totalInterns = User::where($internFilter)->count();
            $interns = User::where($internFilter)->get();
        } elseif ($viewer->isTeamHead() && !$viewer->isSuperAdmin() && !in_array($viewer->role, ['super_admin', 'admin'], true)) {
            // Team Head sees ONLY interns in their assigned team / department
            $allowedInternIds = $viewer->getAssignableStaffAndInterns()->where('role', 'intern')->pluck('id')->toArray();

            $internFilter = function ($iq) use ($allowedInternIds) {
                $iq->whereIn('users.id', $allowedInternIds);
            };

            $query->whereHas('intern', $internFilter);
            $baseCountQuery = InternTraining::whereHas('intern', $internFilter);
            $totalInterns = count($allowedInternIds);
            $interns = User::whereIn('id', $allowedInternIds)->orderBy('name')->get();
        } else {
            // Super Admin sees all interns
            $baseCountQuery = InternTraining::query();
            $totalInterns = User::where('role', 'like', '%intern%')->count();
            $interns = User::where('role', 'like', '%intern%')->get();
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        $trainings = $query->paginate(10)->withQueryString();

        // 4 KPI Metrics scoped to viewer
        $totalTrainings = (clone $baseCountQuery)->count();
        $scheduledCount = (clone $baseCountQuery)->where('status', 'Scheduled')->count();
        $inProgressCount = (clone $baseCountQuery)->where('status', 'In Progress')->count();
        $completedCount = (clone $baseCountQuery)->where('status', 'Completed')->count();

        $trainers = User::whereIn('role', ['digital_marketing_head', 'backend_head', 'frontend_head', 'admin', 'super_admin'])->get();
        $statuses = ['Scheduled', 'In Progress', 'Completed', 'Evaluated'];

        return view('admin.training.index', compact(
            'trainings',
            'totalTrainings',
            'scheduledCount',
            'inProgressCount',
            'completedCount',
            'totalInterns',
            'interns',
            'trainers',
            'statuses',
            'status'
        ));
    }

    /**
     * Store a newly created training session.
     */
    public function store(Request $request)
    {
        abort_unless(
            auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead(),
            403,
            'Zero-Trust RBAC: Access Denied. Only Team Heads and Super Admin can assign training.'
        );

        $validated = $request->validate([
            'topic'            => 'required|string|max:191',
            'intern_id'        => 'required|exists:users,id',
            'trainer_id'       => 'nullable|exists:users,id',
            'training_date'    => 'required|date',
            'status'           => 'required|in:Scheduled,In Progress,Completed,Evaluated',
            'progress_percent' => 'nullable|integer|min:0|max:100',
            'notes'            => 'nullable|string|max:1000',
            'feedback'         => 'nullable|string|max:1000',
        ]);

        $businessId = Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $validated['business_id'] = $businessId;
        if (empty($validated['trainer_id'])) {
            $validated['trainer_id'] = Auth::id();
        }

        InternTraining::create($validated);

        return back()->with('success', "Intern training for '{$validated['topic']}' created successfully.");
    }

    /**
     * Update training progress, status, or feedback.
     */
    public function update(Request $request, InternTraining $training)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead(), 403, 'Zero-Trust RBAC: Access Denied to Edit Training.');

        $validated = $request->validate([
            'topic'            => 'required|string|max:191',
            'trainer_id'       => 'nullable|exists:users,id',
            'training_date'    => 'required|date',
            'status'           => 'required|in:Scheduled,In Progress,Completed,Evaluated',
            'progress_percent' => 'nullable|integer|min:0|max:100',
            'notes'            => 'nullable|string|max:1000',
            'feedback'         => 'nullable|string|max:1000',
        ]);

        $training->update($validated);

        return back()->with('success', "Training record updated successfully.");
    }

    /**
     * Remove training session.
     */
    public function destroy(InternTraining $training)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->isTeamHead(), 403, 'Zero-Trust RBAC: Access Denied to Delete Training.');

        $training->delete();

        return back()->with('success', "Training session deleted.");
    }
}
