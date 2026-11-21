<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bug;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class BugController extends Controller
{
    public function index(Request $request)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $query = Bug::where('business_id', $businessId)->with(['project', 'reporter', 'assignee']);

        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $bugs = $query->latest()->paginate(10)->withQueryString();
        $projects = Project::where('business_id', $businessId)->get();
        $viewer = Auth::user();
        $developers = ($viewer->isSuperAdmin() || in_array($viewer->role, ['super_admin', 'admin'], true))
            ? User::developers()->orderBy('name')->get()
            : $viewer->getAssignableStaffAndInterns();

        // Summary counts
        $totalOpen = Bug::where('business_id', $businessId)->whereIn('status', ['reported', 'confirmed', 'in_progress'])->count();
        $totalCritical = Bug::where('business_id', $businessId)->where('severity', 'critical')->whereNotIn('status', ['resolved', 'closed'])->count();
        $totalResolved = Bug::where('business_id', $businessId)->whereIn('status', ['resolved', 'qa_verified', 'closed'])->count();

        return view('admin.bugs.index', compact('bugs', 'projects', 'developers', 'totalOpen', 'totalCritical', 'totalResolved'));
    }

    public function create(Request $request)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $projects = Project::where('business_id', $businessId)->get();
        $viewer = Auth::user();
        $developers = ($viewer->isSuperAdmin() || in_array($viewer->role, ['super_admin', 'admin'], true))
            ? User::developers()->orderBy('name')->get()
            : $viewer->getAssignableStaffAndInterns();
        $selectedProjectId = $request->get('project_id');

        return view('admin.bugs.create', compact('projects', 'developers', 'selectedProjectId'));
    }

    public function store(Request $request)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'assigned_to_id' => 'nullable|exists:users,id',
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'steps_to_reproduce' => 'nullable|string',
            'severity' => 'required|in:critical,major,minor,cosmetic',
            'priority' => 'required|in:urgent,high,medium,low',
            'environment' => 'required|in:staging,production,android,ios,web',
            'screenshot' => 'nullable|image|max:4096',
        ]);

        $screenshotPath = null;
        if ($request->hasFile('screenshot')) {
            $screenshotPath = $request->file('screenshot')->store('bugs', 'public');
        }

        $bug = Bug::create([
            'business_id' => $businessId,
            'project_id' => $validated['project_id'],
            'reported_by_id' => Auth::id(),
            'assigned_to_id' => $validated['assigned_to_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'steps_to_reproduce' => $validated['steps_to_reproduce'] ?? null,
            'severity' => $validated['severity'],
            'priority' => $validated['priority'],
            'status' => 'reported',
            'environment' => $validated['environment'],
            'screenshot_path' => $screenshotPath,
        ]);

        return redirect()->route('admin.bugs.show', $bug)
            ->with('success', "Bug #BUG-{$bug->id} reported successfully.");
    }

    public function show(Bug $bug)
    {
        $bug->load(['project', 'reporter', 'assignee']);
        $viewer = Auth::user();
        $developers = ($viewer->isSuperAdmin() || in_array($viewer->role, ['super_admin', 'admin'], true))
            ? User::developers()->orderBy('name')->get()
            : $viewer->getAssignableStaffAndInterns();

        return view('admin.bugs.show', compact('bug', 'developers'));
    }

    public function updateStatus(Request $request, Bug $bug)
    {
        $validated = $request->validate([
            'status' => 'required|in:reported,confirmed,in_progress,resolved,qa_verified,closed',
            'assigned_to_id' => 'nullable|exists:users,id',
        ]);

        $bug->status = $validated['status'];
        if ($request->filled('assigned_to_id')) {
            $bug->assigned_to_id = $validated['assigned_to_id'];
        }

        if ($validated['status'] === 'resolved') {
            $bug->fixed_at = now();
        } elseif ($validated['status'] === 'closed') {
            $bug->closed_at = now();
        }

        $bug->save();

        return back()->with('success', "Bug status updated to " . strtoupper(str_replace('_', ' ', $bug->status)));
    }

    public function destroy(Bug $bug)
    {
        abort_unless(auth()->user()->hasPermission('testing.delete') || auth()->user()->isSuperAdmin(), 403, 'Zero-Trust RBAC: Access Denied.');

        $title = $bug->title;
        $bug->delete();

        return redirect()->route('admin.bugs.index')->with('success', "Bug '{$title}' deleted successfully.");
    }

    public function edit(Bug $bug)
    {
        return redirect()->route('admin.bugs.show', $bug);
    }

    public function update(Request $request, Bug $bug)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:191',
            'severity' => 'required|in:critical,major,minor,cosmetic',
            'priority' => 'required|in:urgent,high,medium,low',
            'status' => 'nullable|in:reported,confirmed,in_progress,resolved,qa_verified,closed',
            'assigned_to_id' => 'nullable|exists:users,id',
            'environment' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'steps_to_reproduce' => 'nullable|string',
        ]);

        $bug->update($validated);

        return redirect()->route('admin.bugs.show', $bug)
            ->with('success', "Bug #BUG-{$bug->id} details updated successfully.");
    }
}

