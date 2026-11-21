<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Chat\ChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function __construct(protected ChatService $chatService) {}

    /**
     * Display the main Doxa Chat Messenger UI.
     */
    public function index(Request $request): View
    {
        $viewer = Auth::user();
        $targetUserId = $request->query('user_id');
        $targetUser = null;

        if ($targetUserId) {
            $targetUser = User::find($targetUserId);
            if ($targetUser && !$this->chatService->canChat($viewer, $targetUser)) {
                $targetUser = null;
            }
        }

        $contacts = $this->chatService->getAllowedContacts($viewer);

        return view('admin.chat.index', compact('contacts', 'targetUser'));
    }

    /**
     * Retrieve list of permitted contacts with real-time unread counts and last message.
     */
    public function getContacts(): JsonResponse
    {
        $contacts = $this->chatService->getAllowedContacts(Auth::user());

        return response()->json([
            'status'   => 'success',
            'contacts' => $contacts,
        ]);
    }

    /**
     * Retrieve conversation messages with a specific contact.
     */
    public function getMessages(User $user): JsonResponse
    {
        $viewer = Auth::user();

        if (!$this->chatService->canChat($viewer, $user)) {
            return response()->json([
                'status'  => 'forbidden',
                'message' => 'You are not permitted to chat with this user.',
            ], 403);
        }

        $messages = $this->chatService->getMessages($viewer, $user);

        return response()->json([
            'status'   => 'success',
            'contact'  => [
                'id'         => $user->id,
                'name'       => $user->name,
                'role'       => $user->role,
                'role_title' => ucwords(str_replace(['_', '-'], ' ', $user->role)),
                'is_online'  => $user->last_heartbeat_at && $user->last_heartbeat_at->diffInMinutes(now()) <= 3,
            ],
            'messages' => $messages,
        ]);
    }

    /**
     * Send a direct message to a contact.
     */
    public function sendMessage(Request $request, User $user): JsonResponse
    {
        $viewer = Auth::user();

        if (!$this->chatService->canChat($viewer, $user)) {
            return response()->json([
                'status'  => 'forbidden',
                'message' => 'Zero-Trust RBAC: You are not authorized to message this user.',
            ], 403);
        }

        $request->validate([
            'message'    => 'nullable|string|max:5000',
            'attachment' => 'nullable|file|max:20480', // max 20MB
        ]);

        if (empty(trim((string)$request->message)) && !$request->hasFile('attachment')) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Please enter a message or select an attachment.',
            ], 422);
        }

        $msg = $this->chatService->sendMessage(
            sender: $viewer,
            receiver: $user,
            messageText: trim((string)$request->message),
            attachment: $request->file('attachment')
        );

        return response()->json([
            'status'  => 'success',
            'message' => [
                'id'              => $msg->id,
                'sender_id'       => $msg->sender_id,
                'receiver_id'     => $msg->receiver_id,
                'is_mine'         => true,
                'message'         => $msg->message,
                'attachment_url'  => $msg->attachment_path ? asset('storage/' . $msg->attachment_path) : null,
                'attachment_name' => $msg->attachment_name,
                'attachment_type' => $msg->attachment_type,
                'is_read'         => false,
                'time_formatted'  => $msg->created_at->format('h:i A'),
                'date_formatted'  => $msg->created_at->format('M d, Y'),
                'created_at'      => $msg->created_at->toISOString(),
            ],
        ]);
    }

    /**
     * Mark incoming messages as read.
     */
    public function markRead(User $user): JsonResponse
    {
        $viewer = Auth::user();

        $this->chatService->getMessages($viewer, $user); // marks read internally

        return response()->json([
            'status' => 'success',
        ]);
    }

    /**
     * Polling endpoint for global unread chat badge count.
     */
    public function getUnreadCount(): JsonResponse
    {
        $viewer = Auth::user();
        $unreadCount = $viewer ? $viewer->unreadChatMessagesCount() : 0;

        return response()->json([
            'status'       => 'success',
            'unread_count' => $unreadCount,
        ]);
    }
}
