<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Project;
use App\Models\SupportTicket;
use App\Models\TicketReply;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class SupportTicketController extends Controller
{
    public function index(Request $request)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $query = SupportTicket::where('business_id', $businessId)->with(['client', 'project', 'assignee', 'creator']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $tickets = $query->latest()->paginate(10)->withQueryString();
        $clients = Client::where('is_active', true)->get();
        $projects = Project::where('business_id', $businessId)->get();

        // KPI metrics
        $openCount = SupportTicket::where('business_id', $businessId)->whereIn('status', ['open', 'in_progress'])->count();
        $urgentCount = SupportTicket::where('business_id', $businessId)->where('priority', 'urgent')->whereNotIn('status', ['resolved', 'closed'])->count();
        $resolvedCount = SupportTicket::where('business_id', $businessId)->whereIn('status', ['resolved', 'closed'])->count();

        return view('admin.tickets.index', compact('tickets', 'clients', 'projects', 'openCount', 'urgentCount', 'resolvedCount'));
    }

    public function create(Request $request)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $clients = Client::where('is_active', true)->get();
        $projects = Project::where('business_id', $businessId)->get();
        $developers = User::supportEngineers()->orderBy('name')->get();

        return view('admin.tickets.create', compact('clients', 'projects', 'developers'));
    }

    public function store(Request $request)
    {
        $businessId = (int)Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $validated = $request->validate([
            'client_id' => 'nullable|exists:clients,id',
            'project_id' => 'nullable|exists:projects,id',
            'assigned_to_id' => 'nullable|exists:users,id',
            'subject' => 'required|string|max:200',
            'description' => 'required|string',
            'category' => 'required|in:bug,change_request,server_issue,payment,question',
            'priority' => 'required|in:low,medium,high,urgent',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,doc,docx,zip,txt|max:5120',
        ]);

        $ticketCount = SupportTicket::where('business_id', $businessId)->count() + 1;
        $ticketNumber = 'TCK-' . date('Y') . '-' . str_pad($ticketCount, 4, '0', STR_PAD_LEFT);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('tickets', 'public');
        }

        // Auto calculate SLA due (Urgent: 4 hours, High: 24 hours, Medium: 48 hours, Low: 72 hours)
        $slaHours = match($validated['priority']) {
            'urgent' => 4,
            'high' => 24,
            'medium' => 48,
            default => 72,
        };

        $ticket = SupportTicket::create([
            'business_id' => $businessId,
            'client_id' => $validated['client_id'] ?? null,
            'project_id' => $validated['project_id'] ?? null,
            'assigned_to_id' => $validated['assigned_to_id'] ?? null,
            'created_by_id' => Auth::id(),
            'ticket_number' => $ticketNumber,
            'subject' => $validated['subject'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'status' => 'open',
            'attachment_path' => $attachmentPath,
            'sla_due_at' => now()->addHours($slaHours),
        ]);

        return redirect()->route('admin.tickets.show', $ticket)
            ->with('success', "Support Ticket #{$ticket->ticket_number} created with SLA target of {$slaHours} hours.");
    }

    public function show(SupportTicket $ticket)
    {
        $ticket->load(['client', 'project', 'assignee', 'creator', 'replies.user']);
        $developers = User::supportEngineers()->orderBy('name')->get();

        return view('admin.tickets.show', compact('ticket', 'developers'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'reply_text' => 'required|string',
            'is_internal_note' => 'nullable',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,doc,docx,zip,txt|max:5120',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('ticket_replies', 'public');
        }

        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'reply_text' => $validated['reply_text'],
            'attachment_path' => $attachmentPath,
            'is_internal_note' => $request->has('is_internal_note') ? 1 : 0,
        ]);

        return back()->with('success', 'Response posted to ticket thread.');
    }

    public function updateStatus(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,waiting_client,resolved,closed',
            'assigned_to_id' => 'nullable|exists:users,id',
        ]);

        $ticket->status = $validated['status'];
        if ($request->filled('assigned_to_id')) {
            $ticket->assigned_to_id = $validated['assigned_to_id'];
        }

        if ($validated['status'] === 'resolved' || $validated['status'] === 'closed') {
            $ticket->resolved_at = now();
        }

        $ticket->save();

        return back()->with('success', "Ticket status updated to " . strtoupper(str_replace('_', ' ', $ticket->status)));
    }

    /**
     * Delete a support ticket.
     */
    public function destroy(SupportTicket $ticket)
    {
        abort_unless(auth()->user()->isSuperAdmin() || auth()->user()->hasPermission('ticket.delete'), 403, 'Zero-Trust RBAC: Access Denied to Delete Tickets.');

        $ticketNum = $ticket->ticket_number;
        $ticket->replies()->delete();
        $ticket->delete();

        return back()->with('success', "Ticket #{$ticketNum} deleted successfully.");
    }

    public function edit(SupportTicket $ticket)
    {
        return redirect()->route('admin.tickets.show', $ticket);
    }

    public function update(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:191',
            'category' => 'required|in:bug,change_request,server_issue,payment,question',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'nullable|in:open,in_progress,waiting_client,resolved,closed',
            'assigned_to_id' => 'nullable|exists:users,id',
            'description' => 'nullable|string',
        ]);

        $ticket->update($validated);

        return redirect()->route('admin.tickets.show', $ticket)
            ->with('success', "Support Ticket #{$ticket->ticket_number} updated successfully.");
    }
}
