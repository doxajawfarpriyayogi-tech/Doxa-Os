@extends('layouts.admin')

@section('title', 'Ticket #' . $ticket->ticket_number . ': ' . $ticket->subject)

@section('content')
<div class="animate-fade-in">
    <!-- Top Bar -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
        <div>
            <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary btn-sm" style="margin-bottom: 8px;">
                <i class="fa-solid fa-arrow-left"></i> Back to Support Queue
            </a>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="mono" style="font-size: 16px; font-weight: 800; color: #6366F1;">#{{ $ticket->ticket_number }}</span>
                <h2 style="font-size: 20px; font-weight: 800; color: var(--text-primary); margin: 0;">{{ $ticket->subject }}</h2>
            </div>
            <div style="font-size: 12.5px; color: var(--text-muted); margin-top: 4px;">
                Client: <strong style="color: #38BDF8;">{{ $ticket->client->name ?? 'Direct' }}</strong> • Created {{ $ticket->created_at->format('M d, Y h:i A') }} ({{ $ticket->created_at->diffForHumans() }})
            </div>
        </div>

        <div style="display: flex; gap: 8px; align-items: center;">
            <span class="badge" style="font-size: 12px; padding: 6px 12px; background: rgba(99, 102, 241, 0.15); color: #818CF8;">
                {{ strtoupper(str_replace('_', ' ', $ticket->category)) }}
            </span>
            @if($ticket->priority === 'urgent') <span class="badge" style="background: #EF4444; color: white; padding: 6px 12px; font-weight: 800;">URGENT SLA</span>
            @elseif($ticket->priority === 'high') <span class="badge badge-coral" style="padding: 6px 12px; font-weight: 800;">HIGH SLA</span>
            @else <span class="badge badge-amber" style="padding: 6px 12px; font-weight: 800;">{{ strtoupper($ticket->priority) }}</span> @endif
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        <!-- Left: Ticket Details & Thread -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <!-- Main Ticket Body -->
            <div class="panel" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px;">
                <div style="font-size: 14px; color: var(--text-primary); line-height: 1.6; white-space: pre-line; margin-bottom: 16px;">
                    {{ $ticket->description }}
                </div>

                @if($ticket->attachment_path)
                <div style="border-top: 1px solid var(--border); padding-top: 12px; margin-top: 12px;">
                    <a href="{{ asset('storage/' . $ticket->attachment_path) }}" target="_blank" style="color: #38BDF8; font-size: 12.5px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-paperclip"></i> Download Ticket Attachment
                    </a>
                </div>
                @endif
            </div>

            <!-- Conversation Thread -->
            <h3 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0;">
                <i class="fa-solid fa-comments text-indigo-400 mr-2"></i> Responses &amp; Activity Log ({{ $ticket->replies->count() }})
            </h3>

            @forelse($ticket->replies as $reply)
            <div style="background: {{ $reply->is_internal_note ? 'rgba(245, 158, 11, 0.08)' : 'var(--surface)' }}; border: 1px solid {{ $reply->is_internal_note ? 'rgba(245, 158, 11, 0.3)' : 'var(--border)' }}; border-radius: var(--radius-lg); padding: 18px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <strong style="color: var(--text-primary); font-size: 13.5px;">{{ $reply->user->name ?? 'Staff' }}</strong>
                        @if($reply->is_internal_note)
                            <span class="badge badge-amber" style="font-size: 10px;"><i class="fa-solid fa-lock mr-1"></i> Internal Staff Note</span>
                        @endif
                    </div>
                    <span style="font-size: 12px; color: var(--text-muted);">{{ $reply->created_at->diffForHumans() }}</span>
                </div>

                <div style="font-size: 13px; color: var(--text-primary); line-height: 1.5; white-space: pre-line;">
                    {{ $reply->reply_text }}
                </div>

                @if($reply->attachment_path)
                <div style="margin-top: 10px;">
                    <a href="{{ asset('storage/' . $reply->attachment_path) }}" target="_blank" style="color: #38BDF8; font-size: 12px;">
                        <i class="fa-solid fa-paperclip mr-1"></i> View Attachment
                    </a>
                </div>
                @endif
            </div>
            @empty
            <div style="text-align: center; padding: 24px; color: var(--text-muted); background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg);">
                No replies yet on this ticket thread.
            </div>
            @endforelse

            <!-- Post Reply Form -->
            <div class="panel" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px;">
                <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0 0 14px 0;">
                    <i class="fa-solid fa-reply text-green-400 mr-2"></i> Post Reply or Staff Note
                </h4>
                <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group" style="margin-bottom: 12px;">
                        <textarea name="reply_text" class="form-control" rows="4" placeholder="Type your response or resolution steps..." required style="width: 100%; min-width: 0; box-sizing: border-box; display: block; padding: 10px 12px; border-radius: 10px; background: var(--surface-elevated); border: 1px solid var(--border); color: var(--text-primary);"></textarea>
                    </div>

                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                        <div style="display: flex; gap: 16px; align-items: center;">
                            <label style="display: flex; align-items: center; gap: 6px; font-size: 12.5px; color: #F59E0B; cursor: pointer;">
                                <input type="checkbox" name="is_internal_note" value="1" style="accent-color: #F59E0B;">
                                <span>Internal Note Only (Hidden from client)</span>
                            </label>
                            <input type="file" name="attachment" style="font-size: 12px; color: var(--text-muted);">
                        </div>
                        <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #10B981, #059669); font-weight: 700; color: white;">
                            <i class="fa-solid fa-paper-plane mr-1"></i> Send Reply
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right: Status and SLA Controls -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="panel" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px;">
                <h4 style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin: 0 0 16px 0; text-transform: uppercase;">
                    <i class="fa-solid fa-sliders mr-2" style="color: #38BDF8;"></i> Ticket Controls
                </h4>

                <form method="POST" action="{{ route('admin.tickets.status', $ticket) }}">
                    @csrf
                    @method('PATCH')

                    <div class="form-group" style="margin-bottom: 14px;">
                        <label class="form-label font-semibold">Status</label>
                        <select name="status" class="form-control" style="background: var(--surface-elevated); border: 1px solid var(--border); color: var(--text-primary);">
                            <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>Open</option>
                            <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="waiting_client" {{ $ticket->status === 'waiting_client' ? 'selected' : '' }}>Waiting for Client</option>
                            <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                            <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 16px;">
                        <label class="form-label font-semibold">Assign Staff</label>
                        <select name="assigned_to_id" class="form-control" style="background: var(--surface-elevated); border: 1px solid var(--border); color: var(--text-primary);">
                            <option value="">-- Unassigned --</option>
                            @foreach($developers as $dev)
                                <option value="{{ $dev->id }}" {{ $ticket->assigned_to_id == $dev->id ? 'selected' : '' }}>
                                    {{ $dev->name }} ({{ $dev->role_display_name }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; font-weight: 700; background: linear-gradient(135deg, #6366F1, #4F46E5);">
                        <i class="fa-solid fa-arrows-rotate mr-1"></i> Update Ticket
                    </button>
                </form>
            </div>

            <!-- SLA Card -->
            <div class="panel" style="background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 20px;">
                <h4 style="font-size: 13px; font-weight: 700; color: var(--text-muted); margin: 0 0 12px 0; text-transform: uppercase;">
                    SLA &amp; Timeline Info
                </h4>
                <div style="font-size: 12.5px; display: flex; flex-direction: column; gap: 8px;">
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--text-muted);">SLA Due Date:</span>
                        <strong style="color: {{ $ticket->sla_due_at && $ticket->sla_due_at->isPast() ? '#EF4444' : '#10B981' }};">
                            {{ $ticket->sla_due_at ? $ticket->sla_due_at->format('M d, h:i A') : 'N/A' }}
                        </strong>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--text-muted);">Resolved At:</span>
                        <strong style="color: var(--text-primary);">{{ $ticket->resolved_at ? $ticket->resolved_at->format('M d, Y h:i A') : 'Pending' }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
