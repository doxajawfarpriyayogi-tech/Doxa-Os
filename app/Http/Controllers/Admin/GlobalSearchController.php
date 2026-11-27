<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bug;
use App\Models\InternTraining;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Reminder;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GlobalSearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $query = trim((string) $request->input('q', $request->input('query', $request->input('search', ''))));
        $user = Auth::user();

        if (mb_strlen($query) < 1) {
            return response()->json([
                'query' => $query,
                'total' => 0,
                'categories' => []
            ]);
        }

        $categories = [];
        $totalResults = 0;

        // 1. System Navigation & Shortcuts
        $navLinks = [
            ['title' => 'Dashboard', 'subtitle' => '360° Executive Command Center', 'route' => route('admin.dashboard'), 'icon' => 'fa-solid fa-gauge-high', 'category' => 'Navigation', 'perm' => 'dashboard.view'],
            ['title' => 'Projects Hub & Kanban', 'subtitle' => 'Agile sprints, milestones & deliverables', 'route' => route('admin.projects.index'), 'icon' => 'fa-solid fa-diagram-project', 'category' => 'Navigation', 'perm' => 'project.view'],
            ['title' => 'Task Approvals', 'subtitle' => 'Review submitted staff worklogs', 'route' => route('admin.tasks.approvals'), 'icon' => 'fa-solid fa-list-check', 'category' => 'Navigation', 'perm' => null],
            ['title' => 'Submit Daily Worklog', 'subtitle' => 'Staff daily report submission', 'route' => route('admin.staff.worklog.create'), 'icon' => 'fa-solid fa-file-pen', 'category' => 'Navigation', 'perm' => null],
            ['title' => 'Leads & Sales CRM', 'subtitle' => 'Pipeline, conversions & Meta ads influx', 'route' => route('admin.leads.index'), 'icon' => 'fa-solid fa-users-viewfinder', 'category' => 'Navigation', 'perm' => 'lead.view'],
            ['title' => 'Invoices & Ledger', 'subtitle' => 'Client billings, payments & PDF downloads', 'route' => route('admin.invoices.index'), 'icon' => 'fa-solid fa-file-invoice-dollar', 'category' => 'Navigation', 'perm' => 'invoice.view'],
            ['title' => 'Staff Directory', 'subtitle' => 'Employees, departments & attendance', 'route' => route('admin.staff.index'), 'icon' => 'fa-solid fa-users-gear', 'category' => 'Navigation', 'perm' => 'staff.view'],
            ['title' => 'Attendance Matrix', 'subtitle' => 'Today live clock-in & idle hours monitor', 'route' => route('admin.staff.attendance'), 'icon' => 'fa-solid fa-calendar-check', 'category' => 'Navigation', 'perm' => 'attendance.view'],
            ['title' => 'HR Letters & Desk', 'subtitle' => 'Offer letters, certificates & clearances', 'route' => route('admin.hr-letters.index'), 'icon' => 'fa-solid fa-envelope-open-text', 'category' => 'Navigation', 'perm' => 'hr.view'],
            ['title' => 'Intern Training', 'subtitle' => 'Curriculum modules & progress tracker', 'route' => route('admin.trainings.index'), 'icon' => 'fa-solid fa-graduation-cap', 'category' => 'Navigation', 'perm' => 'training.view'],
            ['title' => 'Team Reminders & Deadlines', 'subtitle' => 'Work deadlines & follow-up alerts', 'route' => route('admin.reminders.index'), 'icon' => 'fa-solid fa-bell', 'category' => 'Navigation', 'perm' => 'reminder.view'],
            ['title' => 'Bug Tracker & QA', 'subtitle' => 'Defects, severity triage & resolution', 'route' => route('admin.bugs.index'), 'icon' => 'fa-solid fa-bug', 'category' => 'Navigation', 'perm' => 'testing.view'],
            ['title' => 'Client Support Tickets', 'subtitle' => 'Customer queries & issue resolutions', 'route' => route('admin.tickets.index'), 'icon' => 'fa-solid fa-ticket-simple', 'category' => 'Navigation', 'perm' => 'support.view'],
            ['title' => 'Team Chat', 'subtitle' => 'Real-time internal colleague messaging', 'route' => route('admin.chat.index'), 'icon' => 'fa-solid fa-comments', 'category' => 'Navigation', 'perm' => null],
            ['title' => 'Office Feedback', 'subtitle' => 'Workplace suggestions & confidential reports', 'route' => route('admin.office-feedback.index'), 'icon' => 'fa-solid fa-comment-dots', 'category' => 'Navigation', 'perm' => null],
            ['title' => 'Expenses Ledger', 'subtitle' => 'Operating costs & petty cash entries', 'route' => route('admin.expenses.index'), 'icon' => 'fa-solid fa-receipt', 'category' => 'Navigation', 'perm' => 'expense.view'],
            ['title' => 'Campaigns Hub', 'subtitle' => 'Meta, Google & multi-channel ads', 'route' => route('admin.campaigns.index'), 'icon' => 'fa-solid fa-rectangle-ad', 'category' => 'Navigation', 'perm' => 'marketing.view'],
            ['title' => 'Reports & Analytics Hub', 'subtitle' => 'Executive business intelligence', 'route' => route('admin.reports.index'), 'icon' => 'fa-solid fa-chart-line', 'category' => 'Navigation', 'perm' => 'report.view'],
        ];

        $matchedNav = [];
        $qLower = mb_strtolower($query);
        foreach ($navLinks as $nav) {
            if ($nav['perm'] && !$user->isSuperAdmin() && !$user->hasPermission($nav['perm'])) {
                continue;
            }
            if (str_contains(mb_strtolower($nav['title']), $qLower) || str_contains(mb_strtolower($nav['subtitle']), $qLower)) {
                $matchedNav[] = [
                    'id' => 'nav_' . md5($nav['title']),
                    'title' => $nav['title'],
                    'subtitle' => $nav['subtitle'],
                    'url' => $nav['route'],
                    'icon' => $nav['icon'],
                    'badge' => 'Page',
                    'badge_color' => '#6366F1'
                ];
            }
        }
        if (!empty($matchedNav)) {
            $categories['Pages & Shortcuts'] = array_slice($matchedNav, 0, 4);
            $totalResults += count($categories['Pages & Shortcuts']);
        }

        // 2. Projects
        if ($user->isSuperAdmin() || $user->hasPermission('project.view')) {
            $projects = Project::with('client')
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%");
                })
                ->take(5)
                ->get();

            if ($projects->isNotEmpty()) {
                $categories['Projects'] = $projects->map(function ($p) {
                    return [
                        'id' => 'prj_' . $p->id,
                        'title' => $p->name,
                        'subtitle' => ($p->client->name ?? 'Internal Project') . ' · Deadline: ' . ($p->deadline ?? 'N/A'),
                        'url' => route('admin.projects.show', $p->id),
                        'icon' => 'fa-solid fa-diagram-project',
                        'badge' => $p->status ?? 'ACTIVE',
                        'badge_color' => '#0284C7'
                    ];
                })->toArray();
                $totalResults += count($categories['Projects']);
            }
        }

        // 3. Staff & Colleagues
        if ($user->isSuperAdmin() || $user->hasPermission('staff.view') || $user->isTeamHead()) {
            $staff = User::where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->orWhere('phone', 'like', "%{$query}%")
                    ->orWhere('role', 'like', "%{$query}%");
            })->take(5)->get();

            if ($staff->isNotEmpty()) {
                $categories['Staff & Team'] = $staff->map(function ($u) {
                    return [
                        'id' => 'usr_' . $u->id,
                        'title' => $u->name,
                        'subtitle' => $u->email . ' · ' . ucwords(str_replace(['_', '-'], ' ', $u->role)),
                        'url' => route('admin.staff.index', ['search' => $u->name]),
                        'icon' => 'fa-solid fa-user-gear',
                        'badge' => ucwords(str_replace(['_', '-'], ' ', $u->role)),
                        'badge_color' => '#10B981'
                    ];
                })->toArray();
                $totalResults += count($categories['Staff & Team']);
            }
        }

        // 4. Tasks & Approvals
        $tasks = Task::with('project')
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%");
            })->take(5)->get();

        if ($tasks->isNotEmpty()) {
            $categories['Tasks & Deliverables'] = $tasks->map(function ($t) {
                return [
                    'id' => 'tsk_' . $t->id,
                    'title' => $t->title,
                    'subtitle' => 'Project: ' . ($t->project->name ?? 'General') . ' · Priority: ' . ($t->priority ?? 'Normal'),
                    'url' => route('admin.tasks.approvals'),
                    'icon' => 'fa-solid fa-list-check',
                    'badge' => $t->status ?? 'TODO',
                    'badge_color' => '#8B5CF6'
                ];
            })->toArray();
            $totalResults += count($categories['Tasks & Deliverables']);
        }

        // 5. Leads & Prospects
        if ($user->isSuperAdmin() || $user->hasPermission('lead.view')) {
            $leads = Lead::where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('company_name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->orWhere('phone', 'like', "%{$query}%");
            })->take(5)->get();

            if ($leads->isNotEmpty()) {
                $categories['Leads CRM'] = $leads->map(function ($l) {
                    return [
                        'id' => 'lead_' . $l->id,
                        'title' => $l->name . ($l->company_name ? " ({$l->company_name})" : ''),
                        'subtitle' => ($l->phone ?: $l->email ?: 'No contact') . ' · Stage: ' . ($l->stage ?? 'NEW'),
                        'url' => route('admin.leads.show', $l->id),
                        'icon' => 'fa-solid fa-users-viewfinder',
                        'badge' => $l->temperature ?? ($l->stage ?? 'LEAD'),
                        'badge_color' => '#EC4899'
                    ];
                })->toArray();
                $totalResults += count($categories['Leads CRM']);
            }
        }

        // 6. Invoices
        if ($user->isSuperAdmin() || $user->hasPermission('invoice.view')) {
            $invoices = Invoice::with('client')
                ->where(function ($q) use ($query) {
                    $q->where('invoice_number', 'like', "%{$query}%")
                        ->orWhereHas('client', function ($cq) use ($query) {
                            $cq->where('name', 'like', "%{$query}%");
                        });
                })->take(5)->get();

            if ($invoices->isNotEmpty()) {
                $categories['Invoices'] = $invoices->map(function ($inv) {
                    return [
                        'id' => 'inv_' . $inv->id,
                        'title' => $inv->invoice_number,
                        'subtitle' => ($inv->client->name ?? 'Client') . ' · Total: ₹' . number_format($inv->grand_total, 2),
                        'url' => route('admin.invoices.show', $inv->id),
                        'icon' => 'fa-solid fa-file-invoice-dollar',
                        'badge' => $inv->status ?? 'DUE',
                        'badge_color' => '#F59E0B'
                    ];
                })->toArray();
                $totalResults += count($categories['Invoices']);
            }
        }

        // 7. Bugs & Defects
        if ($user->isSuperAdmin() || $user->hasPermission('testing.view') || $user->hasPermission('project.view')) {
            $bugs = Bug::with('project')
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%");
                })->take(5)->get();

            if ($bugs->isNotEmpty()) {
                $categories['Defects & Bugs'] = $bugs->map(function ($b) {
                    return [
                        'id' => 'bug_' . $b->id,
                        'title' => $b->title,
                        'subtitle' => 'Project: ' . ($b->project->name ?? 'General') . ' · Status: ' . ($b->status ?? 'OPEN'),
                        'url' => route('admin.bugs.show', $b->id),
                        'icon' => 'fa-solid fa-bug',
                        'badge' => $b->severity ?? 'NORMAL',
                        'badge_color' => '#EF4444'
                    ];
                })->toArray();
                $totalResults += count($categories['Defects & Bugs']);
            }
        }

        // 8. Reminders & Deadlines
        $reminders = Reminder::where('title', 'like', "%{$query}%")
            ->take(5)
            ->get();

        if ($reminders->isNotEmpty()) {
            $categories['Reminders & Deadlines'] = $reminders->map(function ($r) {
                return [
                    'id' => 'rem_' . $r->id,
                    'title' => $r->title,
                    'subtitle' => 'Due: ' . ($r->remind_at ? \Carbon\Carbon::parse($r->remind_at)->format('M d, Y h:i A') : 'Active'),
                    'url' => route('admin.reminders.index'),
                    'icon' => 'fa-solid fa-bell',
                    'badge' => $r->priority ?? 'MED',
                    'badge_color' => '#F59E0B'
                ];
            })->toArray();
            $totalResults += count($categories['Reminders & Deadlines']);
        }

        // 9. Intern Training Modules & Sessions
        if ($user->isSuperAdmin() || $user->hasPermission('training.view')) {
            $trainingsQuery = InternTraining::with(['intern', 'trainer'])
                ->where(function ($q) use ($query) {
                    $q->where('topic', 'like', "%{$query}%")
                      ->orWhere('notes', 'like', "%{$query}%")
                      ->orWhereHas('intern', function ($iq) use ($query) {
                          $iq->where('name', 'like', "%{$query}%");
                      });
                });

            if ($user->isIntern()) {
                $trainingsQuery->where('intern_id', $user->id);
            }

            $trainings = $trainingsQuery->take(5)->get();

            if ($trainings->isNotEmpty()) {
                $categories['Intern Training'] = $trainings->map(function ($tr) {
                    return [
                        'id' => 'tr_' . $tr->id,
                        'title' => $tr->topic,
                        'subtitle' => 'Intern: ' . ($tr->intern->name ?? 'N/A') . ' · Status: ' . ($tr->status ?? 'Scheduled'),
                        'url' => route('admin.trainings.index', ['search' => $tr->topic]),
                        'icon' => 'fa-solid fa-graduation-cap',
                        'badge' => $tr->status ?? 'SCHEDULED',
                        'badge_color' => '#6366F1'
                    ];
                })->toArray();
                $totalResults += count($categories['Intern Training']);
            }
        }

        return response()->json([
            'query' => $query,
            'total' => $totalResults,
            'categories' => $categories
        ]);
    }
}
