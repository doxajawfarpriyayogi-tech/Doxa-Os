<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use App\Models\TicketReply;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SupportTicketApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $businessId = $user->business_id ?? 1;

        $query = SupportTicket::where('business_id', $businessId)->with(['client', 'project', 'assignee'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tickets = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data'   => $tickets,
        ]);
    }

    public function show(SupportTicket $ticket): JsonResponse
    {
        $ticket->load(['client', 'project', 'assignee', 'creator', 'replies.user']);

        return response()->json([
            'status' => 'success',
            'ticket' => $ticket,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $businessId = $user->business_id ?? 1;

        $validated = $request->validate([
            'client_id'   => 'nullable|exists:clients,id',
            'project_id'  => 'nullable|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'subject'     => 'required|string|max:191',
            'description' => 'required|string',
            'priority'    => 'required|in:low,medium,high,urgent',
            'category'    => 'required|in:bug,server_down,enhancement,billing,general',
        ]);

        $ticket = SupportTicket::create([
            'business_id'   => $businessId,
            'ticket_number' => 'TCK-' . strtoupper(Str::random(6)),
            'client_id'     => $validated['client_id'] ?? null,
            'project_id'    => $validated['project_id'] ?? null,
            'created_by'    => $user->id,
            'assigned_to'   => $validated['assigned_to'] ?? null,
            'subject'       => $validated['subject'],
            'description'   => $validated['description'],
            'priority'      => $validated['priority'],
            'category'      => $validated['category'],
            'status'        => 'open',
            'sla_due_at'    => now()->addHours(24),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => "Support Ticket #{$ticket->ticket_number} created.",
            'ticket'  => $ticket->load(['client', 'assignee']),
        ], 201);
    }

    public function reply(Request $request, SupportTicket $ticket): JsonResponse
    {
        $validated = $request->validate([
            'message' => 'required|string',
        ]);

        $reply = TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id'   => $request->user()->id,
            'message'   => $validated['message'],
        ]);

        $ticket->touch();

        return response()->json([
            'status'  => 'success',
            'message' => 'Reply posted successfully.',
            'reply'   => $reply->load('user'),
        ], 201);
    }

    public function updateStatus(Request $request, SupportTicket $ticket): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,waiting_on_client,resolved,closed',
        ]);

        $ticket->status = $validated['status'];
        if ($validated['status'] === 'resolved' || $validated['status'] === 'closed') {
            $ticket->resolved_at = now();
        }
        $ticket->save();

        return response()->json([
            'status'  => 'success',
            'message' => "Ticket status updated to {$ticket->status}.",
            'ticket'  => $ticket,
        ]);
    }
}
