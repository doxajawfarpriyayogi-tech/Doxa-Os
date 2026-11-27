<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Reminder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class ReminderController extends Controller
{
    /**
     * Display a listing of reminders.
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->hasPermission('reminder.view'), 403, 'Zero-Trust RBAC: Access Denied to Reminders.');

        $user = auth()->user();
        $isSuperAdmin = $user->isSuperAdmin();

        $status = $request->query('status', 'pending');
        $type = $request->query('type');
        $selectedUserId = $request->query('user_id');

        $query = Reminder::with(['user', 'lead', 'creator'])
            ->latest('remind_at');

        // Zero-Trust Data Isolation & Department Scoping
        if ($isSuperAdmin) {
            if (!empty($selectedUserId)) {
                $query->where('user_id', $selectedUserId);
            }
        } elseif ($user->isTeamHead()) {
            $allowedIds = $user->getAssignableStaffAndInterns()->pluck('id')->push($user->id)->toArray();
            if (!empty($selectedUserId)) {
                if (in_array((int)$selectedUserId, $allowedIds, true)) {
                    $query->where(function($q) use ($selectedUserId) {
                        $q->where('user_id', $selectedUserId)
                          ->orWhere('created_by', $selectedUserId);
                    });
                } else {
                    $query->where(function($q) use ($user) {
                        $q->where('user_id', $user->id)
                          ->orWhere('created_by', $user->id);
                    });
                }
            } else {
                $query->where(function($q) use ($user, $allowedIds) {
                    $q->whereIn('user_id', $allowedIds)
                      ->orWhere('created_by', $user->id);
                });
            }
        } else {
            $query->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('created_by', $user->id);
            });
        }

        if (!empty($status) && $status !== 'all') {
            $query->where('status', $status);
        }

        if (!empty($type)) {
            $query->where('type', $type);
        }

        $reminders = $query->paginate(10)->withQueryString();

        // 5 KPI Metrics - Scoped to the user's view
        $kpiQuery = Reminder::query();
        if ($isSuperAdmin) {
            if (!empty($selectedUserId)) {
                $kpiQuery->where('user_id', $selectedUserId);
            }
        } elseif ($user->isTeamHead()) {
            $allowedIds = $user->getAssignableStaffAndInterns()->pluck('id')->push($user->id)->toArray();
            if (!empty($selectedUserId)) {
                if (in_array((int)$selectedUserId, $allowedIds, true)) {
                    $kpiQuery->where(function($q) use ($selectedUserId) {
                        $q->where('user_id', $selectedUserId)
                          ->orWhere('created_by', $selectedUserId);
                    });
                } else {
                    $kpiQuery->where(function($q) use ($user) {
                        $q->where('user_id', $user->id)
                          ->orWhere('created_by', $user->id);
                    });
                }
            } else {
                $kpiQuery->where(function($q) use ($user, $allowedIds) {
                    $q->whereIn('user_id', $allowedIds)
                      ->orWhere('created_by', $user->id);
                });
            }
        } else {
            $kpiQuery->where(function($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('created_by', $user->id);
            });
        }

        $totalPending = (clone $kpiQuery)->where('status', 'pending')->count();
        $dueToday     = (clone $kpiQuery)->where('status', 'pending')->whereDate('remind_at', Carbon::today())->count();
        $overdue      = (clone $kpiQuery)->where('status', 'pending')->where('remind_at', '<', now())->count();
        $completed    = (clone $kpiQuery)->where('status', 'completed')->count();
        $totalAll     = (clone $kpiQuery)->count();
        $leads        = Lead::latest()->take(20)->get();

        // Load Registered Heads, Staff, and Interns
        $staffUsers = User::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role']);

        // Load all active heads, staff, interns, and admins so reminders can be assigned across the organization

        $heads = $staffUsers->filter(fn($u) => str_ends_with((string)$u->role, '_head'));
        $staffList = $staffUsers->filter(fn($u) => str_ends_with((string)$u->role, '_staff') || $u->role === 'staff');
        $internList = $staffUsers->filter(fn($u) => $u->role === 'intern');
        $adminList = $staffUsers->filter(fn($u) => in_array($u->role, ['super_admin', 'admin']) || (!str_ends_with((string)$u->role, '_head') && !str_ends_with((string)$u->role, '_staff') && $u->role !== 'intern'));

        $types = [
            'daily_report'       => 'Daily Work Report',
            'pending_lead'       => 'Pending Lead',
            'followup'           => 'Lead Follow-up',
            'campaign_deadline'  => 'Campaign Deadline',
            'scheduled_post'     => 'Scheduled Post',
            'marketing_task'     => 'Marketing Task',
            'intern_training'    => 'Intern Training',
            'pending_approval'   => 'Pending Approval',
            'other'              => 'General Reminder',
        ];

        return view('admin.reminders.index', compact(
            'reminders',
            'totalPending',
            'dueToday',
            'overdue',
            'completed',
            'totalAll',
            'leads',
            'staffUsers',
            'heads',
            'staffList',
            'internList',
            'adminList',
            'types',
            'status',
            'type'
        ));
    }

    /**
     * Store a new reminder.
     */
    public function store(Request $request)
    {
        abort_unless(auth()->user()->hasPermission('reminder.create'), 403, 'Zero-Trust RBAC: Access Denied to Create Reminder.');

        $validated = $request->validate([
            'title'     => 'required|string|max:191',
            'type'      => 'required|in:daily_report,pending_lead,followup,campaign_deadline,scheduled_post,marketing_task,intern_training,pending_approval,other',
            'remind_at' => 'required|date',
            'user_id'   => 'nullable|exists:users,id',
            'lead_id'   => 'nullable|exists:leads,id',
            'notes'     => 'nullable|string|max:1000',
        ]);

        $businessId = Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $validated['business_id'] = $businessId;
        $validated['created_by']  = Auth::id();
        $validated['user_id']     = $validated['user_id'] ?? Auth::id();
        $validated['status']      = 'pending';

        $reminder = Reminder::create($validated);

        if (!empty($reminder->user_id)) {
            try {
                $creator = Auth::user();
                $isAssignedToOther = ((int)$reminder->user_id !== (int)Auth::id());
                $creatorName = $creator ? $creator->name : 'Head';
                $creatorRole = $creator ? ucwords(str_replace('_', ' ', $creator->role)) : '';

                $notifTitle = $isAssignedToOther
                    ? "🔔 Reminder from {$creatorName}: {$reminder->title}"
                    : "🔔 Reminder: {$reminder->title}";

                $assignedByPrefix = $isAssignedToOther
                    ? "Assigned by {$creatorName}" . ($creatorRole ? " ({$creatorRole})" : "") . " • "
                    : "";

                \App\Models\Notification::create([
                    'user_id'    => $reminder->user_id,
                    'type'       => 'REMINDER_ASSIGNED',
                    'title'      => $notifTitle,
                    'message'    => $assignedByPrefix . "Scheduled for " . ($reminder->remind_at ? \Carbon\Carbon::parse($reminder->remind_at)->format('d M Y, h:i A') : 'soon') . (!empty($reminder->notes) ? " — {$reminder->notes}" : ''),
                    'action_url' => route('admin.reminders.index'),
                    'is_read'    => false,
                ]);
            } catch (\Throwable $e) {
                // Ignore if notifications table optional
            }
        }

        return back()->with('success', "Reminder '{$validated['title']}' created successfully.");
    }

    /**
     * Mark a reminder as completed or update notes / details.
     */
    public function update(Request $request, Reminder $reminder)
    {
        $user = auth()->user();
        $canManage = $reminder->canUserManage($user);
        $isAssignedUserCompleting = ((int)$user->id === (int)$reminder->user_id && $request->input('status') === 'completed');

        abort_unless(
            $canManage || $isAssignedUserCompleting || $user->hasPermission('reminder.complete'),
            403,
            'Zero-Trust RBAC: Access Denied to Edit Reminder.'
        );

        // If the user is only completing their assigned task reminder:
        if (!$canManage) {
            $reminder->status = 'completed';
            $reminder->completed_at = now();
            $reminder->save();

            try {
                \App\Models\Notification::where('user_id', $reminder->user_id)
                    ->where('is_read', false)
                    ->where(function ($q) use ($reminder) {
                        $q->where('title', 'like', "%{$reminder->title}%")
                          ->orWhere('message', 'like', "%{$reminder->title}%");
                    })
                    ->update(['is_read' => true]);
            } catch (\Throwable $e) {}

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Reminder marked as completed successfully.'
                ]);
            }

            return back()->with('success', "Reminder marked as completed successfully.");
        }

        $validated = $request->validate([
            'title'     => 'nullable|string|max:191',
            'type'      => 'nullable|in:daily_report,pending_lead,followup,campaign_deadline,scheduled_post,marketing_task,intern_training,pending_approval,other',
            'remind_at' => 'nullable|date',
            'user_id'   => 'nullable|exists:users,id',
            'lead_id'   => 'nullable|exists:leads,id',
            'status'    => 'nullable|in:pending,completed,cancelled',
            'notes'     => 'nullable|string|max:1000',
        ]);

        if (!empty($validated['title'])) {
            $reminder->title = $validated['title'];
        }
        if (!empty($validated['type'])) {
            $reminder->type = $validated['type'];
        }
        if (!empty($validated['remind_at'])) {
            $reminder->remind_at = $validated['remind_at'];
        }
        if ($request->has('user_id') && !empty($validated['user_id'])) {
            $reminder->user_id = $validated['user_id'];
        }
        if ($request->has('lead_id')) {
            $reminder->lead_id = $validated['lead_id'];
        }
        if (!empty($validated['status'])) {
            $reminder->status = $validated['status'];
            if ($validated['status'] === 'completed') {
                $reminder->completed_at = now();
            }
        }
        if (array_key_exists('notes', $validated)) {
            $reminder->notes = $validated['notes'];
        }

        $reminder->save();

        if ($reminder->status === 'completed') {
            try {
                \App\Models\Notification::where('user_id', $reminder->user_id)
                    ->where('is_read', false)
                    ->where(function ($q) use ($reminder) {
                        $q->where('title', 'like', "%{$reminder->title}%")
                          ->orWhere('message', 'like', "%{$reminder->title}%");
                    })
                    ->update(['is_read' => true]);
            } catch (\Throwable $e) {}
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Reminder updated successfully.',
            ]);
        }

        return back()->with('success', "Reminder updated successfully.");
    }

    /**
     * Delete a reminder.
     */
    public function destroy(Reminder $reminder)
    {
        $user = auth()->user();
        abort_unless(
            $reminder->canUserManage($user),
            403,
            'Zero-Trust RBAC: Access Denied. You do not have permission to delete this reminder.'
        );

        $title = $reminder->title;
        $reminder->delete();

        return back()->with('success', "Reminder '{$title}' deleted successfully.");
    }

    /**
     * Real-time polling endpoint to check for due or overdue reminders.
     */
    public function checkDue(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['count' => 0, 'items' => []]);
        }

        $isSuper = $user->isSuperAdmin() || $user->role === 'admin';

        // Check for pending reminders scheduled on or before current time (plus 2 minutes upcoming buffer)
        $query = Reminder::with(['user', 'lead'])
            ->where('status', 'pending')
            ->where('remind_at', '<=', now()->addMinutes(2));

        if (!$isSuper) {
            $query->where('user_id', $user->id);
        }

        $dueItems = $query->orderBy('remind_at', 'asc')->take(5)->get();

        $types = [
            'daily_report'       => 'Daily Work Report',
            'pending_lead'       => 'Pending Lead',
            'followup'           => 'Lead Follow-up',
            'campaign_deadline'  => 'Campaign Deadline',
            'scheduled_post'     => 'Scheduled Post',
            'marketing_task'     => 'Marketing Task',
            'intern_training'    => 'Intern Training',
            'pending_approval'   => 'Pending Approval',
            'other'              => 'General Reminder',
        ];

        return response()->json([
            'status' => 'success',
            'count'  => $dueItems->count(),
            'items'  => $dueItems->map(function ($rem) use ($types) {
                return [
                    'id'           => $rem->id,
                    'title'        => $rem->title,
                    'type_label'   => $types[$rem->type] ?? ucwords(str_replace('_', ' ', $rem->type)),
                    'type'         => $rem->type,
                    'priority'     => $rem->priority ?? 'medium',
                    'remind_at'    => $rem->remind_at ? $rem->remind_at->format('d M Y, h:i A') : '',
                    'is_overdue'   => $rem->remind_at && $rem->remind_at < now(),
                    'diff_human'   => $rem->remind_at ? $rem->remind_at->diffForHumans() : '',
                    'user_name'    => $rem->user ? $rem->user->name : 'Staff Member',
                    'user_role'    => $rem->user ? ucwords(str_replace('_', ' ', $rem->user->role)) : '',
                    'lead_name'    => $rem->lead ? $rem->lead->name : null,
                    'lead_phone'   => $rem->lead ? $rem->lead->phone : null,
                    'notes'        => $rem->notes,
                    'snooze_url'   => route('admin.reminders.snooze', $rem),
                    'complete_url' => route('admin.reminders.update', $rem),
                ];
            }),
        ]);
    }

    /**
     * Snooze a reminder for X minutes.
     */
    public function snooze(Request $request, Reminder $reminder)
    {
        abort_unless(
            auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('reminder.edit') || auth()->id() === $reminder->user_id,
            403,
            'Zero-Trust RBAC: Access Denied.'
        );

        $minutes = max(5, min(1440, (int)$request->input('minutes', 10)));
        $reminder->remind_at = now()->addMinutes($minutes);
        $reminder->status = 'pending';
        $reminder->save();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status'   => 'success',
                'message'  => "Reminder snoozed for {$minutes} minutes.",
                'new_time' => $reminder->remind_at->format('d M Y, h:i A'),
            ]);
        }

        return back()->with('success', "Reminder snoozed for {$minutes} minutes.");
    }
}
