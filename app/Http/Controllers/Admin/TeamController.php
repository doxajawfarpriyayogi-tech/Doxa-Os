<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Display a listing of organization teams.
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->hasPermission('team.view'), 403, 'Zero-Trust RBAC: Access Denied to Teams.');

        $search = $request->query('search');

        $query = Team::with(['activeHeadAssignment.user.staffProfile', 'roles'])
            ->withCount(['users', 'roles']);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $teams = $query->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.teams.index', compact('teams', 'search'));
    }

    /**
     * Store a newly created team in storage.
     */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        abort_unless(
            auth()->user()->hasPermission('team.edit') || auth()->user()->isSuperAdmin(),
            403,
            'Zero-Trust RBAC: Access Denied to Create Team.'
        );

        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'slug'        => 'nullable|string|max:100|unique:teams,slug',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:active,inactive',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
            $origSlug = $validated['slug'];
            $i = 1;
            while (Team::where('slug', $validated['slug'])->exists()) {
                $validated['slug'] = $origSlug . '-' . $i++;
            }
        }

        $validated['status'] = $validated['status'] ?? 'active';
        $validated['created_by'] = auth()->id();

        $team = Team::create($validated);

        return back()->with('success', "Team '{$team->name}' created successfully.");
    }

    /**
     * Update an existing team.
     */
    public function update(Request $request, Team $team): \Illuminate\Http\RedirectResponse
    {
        abort_unless(auth()->user()->hasPermission('team.edit'), 403, 'Zero-Trust RBAC: Access Denied to Edit Team.');

        $validated = $request->validate([
            'name'        => 'required|string|max:191',
            'slug'        => 'required|string|max:191|unique:teams,slug,' . $team->id,
            'description' => 'nullable|string',
            'status'      => 'nullable|in:active,inactive',
        ]);

        $team->update($validated);

        return back()->with('success', "Team '{$team->name}' updated successfully.");
    }

    /**
     * Toggle active/inactive status of a team.
     */
    public function toggleStatus(Team $team)
    {
        abort_unless(auth()->user()->hasPermission('team.edit'), 403, 'Zero-Trust RBAC: Access Denied to Toggle Team Status.');

        $newStatus = ($team->status === 'active') ? 'inactive' : 'active';
        $team->update(['status' => $newStatus]);

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $newStatus,
                'status_label' => ucfirst($newStatus),
                'message' => "Team '{$team->name}' is now {$newStatus}."
            ]);
        }

        return back()->with('success', "Team '{$team->name}' status updated to {$newStatus}.");
    }

    /**
     * Display the specified team as JSON or view.
     */
    public function show(Team $team)
    {
        abort_unless(auth()->user()->hasPermission('team.view'), 403, 'Zero-Trust RBAC: Access Denied to Team Details.');

        $team->load(['activeHeadAssignment.user.staffProfile', 'roles', 'users.staffProfile']);
        $team->loadCount(['users', 'roles']);

        if (request()->expectsJson() || request()->ajax()) {
            return response()->json([
                'status' => 'success',
                'team'   => $team,
            ]);
        }

        return redirect()->route('admin.teams.index', ['search' => $team->name]);
    }

    /**
     * Remove the specified team from storage.
     */
    public function destroy(Team $team): \Illuminate\Http\RedirectResponse
    {
        abort_unless(
            auth()->user()->hasPermission('team.delete') || auth()->user()->hasPermission('team.edit') || auth()->user()->isSuperAdmin(),
            403,
            'Zero-Trust RBAC: Access Denied to Delete Team.'
        );

        $teamName = $team->name;

        // Detach pivot memberships
        $team->users()->detach();

        // Soft delete the team
        $team->delete();

        return back()->with('success', "Team '{$teamName}' deleted successfully.");
    }
}
