<?php

namespace App\Services\Chat;

use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class ChatService
{
    /**
     * Determine if User A is allowed to chat with User B.
     */
    public function canChat(User $userA, User $userB): bool
    {
        if ($userA->id === $userB->id) {
            return false;
        }

        if (!$userA->is_active || !$userB->is_active) {
            return false;
        }

        // 1. Super Admin can chat with anyone
        if ($userA->isSuperAdmin() || $userB->isSuperAdmin()) {
            return true;
        }

        $isHeadA = $userA->isTeamHead();
        $isHeadB = $userB->isTeamHead();
        $isStaffA = $userA->isStaff();
        $isStaffB = $userB->isStaff();
        $isInternA = $userA->isIntern();
        $isInternB = $userB->isIntern();

        // 2. Head to Head ("entha head innoru head kita chat pannikalam")
        if ($isHeadA && $isHeadB) {
            return true;
        }

        // 3. Head to Staff / Intern in their department or across teams
        if ($isHeadA && ($isStaffB || $isInternB)) {
            return $this->shareTeamOrDepartment($userA, $userB) || true; // Heads have company/dept chat access
        }
        if ($isHeadB && ($isStaffA || $isInternA)) {
            return $this->shareTeamOrDepartment($userA, $userB) || true;
        }

        // 4. Staff to Intern ("staff to intern chat pannikalam")
        if (($isStaffA && $isInternB) || ($isInternA && $isStaffB)) {
            return true;
        }

        // 5. Staff to Staff (peers)
        if ($isStaffA && $isStaffB) {
            return true;
        }

        // 6. Intern to Intern (peers)
        if ($isInternA && $isInternB) {
            return true;
        }

        return false;
    }

    /**
     * Check if two users share at least one team or department.
     */
    public function shareTeamOrDepartment(User $userA, User $userB): bool
    {
        $teamsA = $userA->teams()->pluck('teams.id')->toArray();
        $teamsB = $userB->teams()->pluck('teams.id')->toArray();

        if (!empty(array_intersect($teamsA, $teamsB))) {
            return true;
        }

        $deptA = $userA->staffProfile?->department;
        $deptB = $userB->staffProfile?->department;

        if ($deptA && $deptB && strtolower(trim($deptA)) === strtolower(trim($deptB))) {
            return true;
        }

        return false;
    }

    /**
     * Retrieve all allowed contacts for a given user, with unread count and last message.
     */
    public function getAllowedContacts(User $viewer): Collection
    {
        $allActiveUsers = User::with(['staffProfile', 'teams'])
            ->where('is_active', true)
            ->where('id', '!=', $viewer->id)
            ->orderBy('name')
            ->get();

        $allowed = $allActiveUsers->filter(function ($u) use ($viewer) {
            return $this->canChat($viewer, $u);
        });

        $viewerId = $viewer->id;
        $now = now();

        return $allowed->map(function ($u) use ($viewerId, $now) {
            // Unread count from this user to viewer
            $unreadCount = ChatMessage::where('sender_id', $u->id)
                ->where('receiver_id', $viewerId)
                ->where('is_read', false)
                ->count();

            // Last message between viewer and this user
            $lastMsg = ChatMessage::betweenUsers($viewerId, $u->id)
                ->latest('id')
                ->first();

            // Group Label
            $group = 'Colleagues';
            if ($u->isSuperAdmin()) {
                $group = '👑 Executive / Admin';
            } elseif ($u->isTeamHead()) {
                $group = '👔 Team Heads';
            } elseif ($u->isStaff()) {
                $group = '💼 Full-Time Staff';
            } elseif ($u->isIntern()) {
                $group = '🎓 Interns';
            }

            // Online status (active within 3 minutes)
            $isOnline = $u->last_heartbeat_at && $u->last_heartbeat_at->diffInMinutes($now) <= 3;

            return [
                'id'            => $u->id,
                'name'          => $u->name,
                'email'         => $u->email,
                'role'          => $u->role,
                'role_title'    => ucwords(str_replace(['_', '-'], ' ', $u->role)),
                'department'    => $u->staffProfile?->department ?? 'General',
                'group'         => $group,
                'is_online'     => $isOnline,
                'unread_count'  => $unreadCount,
                'last_message'  => $lastMsg ? [
                    'text'       => $lastMsg->message ?: ($lastMsg->attachment_name ? '📎 ' . $lastMsg->attachment_name : ''),
                    'created_at' => $lastMsg->created_at->diffForHumans(null, true, true),
                    'timestamp'  => $lastMsg->created_at->toISOString(),
                    'is_mine'    => $lastMsg->sender_id === $viewerId,
                ] : null,
            ];
        })->sortByDesc(function ($c) {
            // Sort by has unread first, then by last message time, then name
            $score = 0;
            if ($c['unread_count'] > 0) {
                $score += 10000000000;
            }
            if ($c['last_message']) {
                $score += strtotime($c['last_message']['timestamp']);
            }
            return $score;
        })->values();
    }

    /**
     * Retrieve conversation messages between two users.
     */
    public function getMessages(User $viewer, User $contact, int $limit = 60): Collection
    {
        $messages = ChatMessage::betweenUsers($viewer->id, $contact->id)
            ->latest('id')
            ->take($limit)
            ->get()
            ->reverse()
            ->values();

        // Mark incoming unread messages as read
        $this->markAsRead($viewer, $contact);

        return $messages->map(function ($m) use ($viewer) {
            return [
                'id'              => $m->id,
                'sender_id'       => $m->sender_id,
                'receiver_id'     => $m->receiver_id,
                'is_mine'         => $m->sender_id === $viewer->id,
                'message'         => $m->message,
                'attachment_url'  => $m->attachment_path ? asset('storage/' . $m->attachment_path) : null,
                'attachment_name' => $m->attachment_name,
                'attachment_type' => $m->attachment_type,
                'is_read'         => $m->is_read,
                'time_formatted'  => $m->created_at->format('h:i A'),
                'date_formatted'  => $m->created_at->format('M d, Y'),
                'created_at'      => $m->created_at->toISOString(),
            ];
        });
    }

    /**
     * Send a direct message.
     */
    public function sendMessage(User $sender, User $receiver, ?string $messageText, ?UploadedFile $attachment = null): ChatMessage
    {
        if (!$this->canChat($sender, $receiver)) {
            abort(403, 'Zero-Trust RBAC: You are not authorized to start a direct chat with this user.');
        }

        $attachmentPath = null;
        $attachmentName = null;
        $attachmentType = null;

        if ($attachment && $attachment->isValid()) {
            $attachmentName = $attachment->getClientOriginalName();
            $mime = $attachment->getMimeType();
            $attachmentType = str_starts_with($mime, 'image/') ? 'image' : 'document';
            $attachmentPath = $attachment->store('chat_attachments', 'public');
        }

        $chatMessage = ChatMessage::create([
            'sender_id'       => $sender->id,
            'receiver_id'     => $receiver->id,
            'message'         => $messageText,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'attachment_type' => $attachmentType,
            'is_read'         => false,
        ]);

        return $chatMessage;
    }

    /**
     * Mark all unread incoming messages from contact to viewer as read.
     */
    public function markAsRead(User $viewer, User $contact): int
    {
        return ChatMessage::where('sender_id', $contact->id)
            ->where('receiver_id', $viewer->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }
}
