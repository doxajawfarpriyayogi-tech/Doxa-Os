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
        abort_unless(auth()->user()->hasPermission('training.view'), 403, 'Zero-Trust RBAC: Access Denied to Intern Training.');

        $status = $request->query('status');
        $query = InternTraining::with(['intern.staffProfile', 'trainer'])
            ->latest('training_date');

        if (!empty($status)) {
            $query->where('status', $status);
        }

        $trainings = $query->paginate(10)->withQueryString();

        // 5 KPI Metrics
        $totalTrainings = InternTraining::count();
        $scheduledCount = InternTraining::where('status', 'Scheduled')->count();
        $inProgressCount = InternTraining::where('status', 'In Progress')->count();
        $completedCount = InternTraining::where('status', 'Completed')->count();
        $totalInterns = User::where('role', 'like', '%intern%')->count();

        $interns = User::where('role', 'like', '%intern%')->get();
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
            auth()->user()->hasPermission('training.create') || auth()->user()->hasPermission('training.assign'),
            403,
            'Zero-Trust RBAC: Access Denied to Create Training.'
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
        abort_unless(auth()->user()->hasPermission('training.edit'), 403, 'Zero-Trust RBAC: Access Denied to Edit Training.');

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
        abort_unless(auth()->user()->hasPermission('training.edit'), 403, 'Zero-Trust RBAC: Access Denied.');

        $training->delete();

        return back()->with('success', "Training session deleted.");
    }
}
