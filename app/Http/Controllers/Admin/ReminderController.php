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

        $status = $request->query('status', 'pending');
        $type = $request->query('type');

        $query = Reminder::with(['user', 'lead'])
            ->latest('remind_at');

        if (!empty($status)) {
            $query->where('status', $status);
        }

        if (!empty($type)) {
            $query->where('type', $type);
        }

        $reminders = $query->paginate(10)->withQueryString();

        // 5 KPI Metrics
        $totalPending = Reminder::where('status', 'pending')->count();
        $dueToday = Reminder::where('status', 'pending')->whereDate('remind_at', Carbon::today())->count();
        $overdue = Reminder::where('status', 'pending')->where('remind_at', '<', now())->count();
        $completed = Reminder::where('status', 'completed')->count();
        $leads = Lead::latest()->take(20)->get();

        // Load Registered Heads, Staff, and Interns
        $staffUsers = User::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role']);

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
        $validated['user_id'] = $validated['user_id'] ?? Auth::id();
        $validated['status'] = 'pending';

        $reminder = Reminder::create($validated);

        if (!empty($reminder->user_id)) {
            try {
                \App\Models\Notification::create([
                    'user_id'    => $reminder->user_id,
                    'type'       => 'REMINDER_ASSIGNED',
                    'title'      => "🔔 Reminder: {$reminder->title}",
                    'message'    => "Scheduled for " . ($reminder->remind_at ? \Carbon\Carbon::parse($reminder->remind_at)->format('d M Y, h:i A') : 'soon') . (!empty($reminder->notes) ? " — {$reminder->notes}" : ''),
                    'action_url' => '/admin/reminders',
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
        abort_unless(
            auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('reminder.edit') || auth()->user()->hasPermission('reminder.complete'),
            403,
            'Zero-Trust RBAC: Access Denied to Edit Reminder.'
        );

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

        return back()->with('success', "Reminder updated successfully.");
    }

    /**
     * Delete a reminder.
     */
    public function destroy(Reminder $reminder)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('reminder.edit'), 403, 'Zero-Trust RBAC: Access Denied.');

        $title = $reminder->title;
        $reminder->delete();

        return back()->with('success', "Reminder '{$title}' deleted successfully.");
    }
}
