<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationPopupController extends Controller
{
    /**
     * Display full notifications center listing for current user.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        $filter = $request->query('filter', 'all'); // 'all', 'unread', 'read', 'today'
        $type = $request->query('type');
        $rawSearch = $request->query('search');
        $search = is_string($rawSearch) && trim($rawSearch) !== '' ? trim($rawSearch) : null;

        $query = Notification::where('user_id', $user->id);

        if ($filter === 'unread') {
            $query->where('is_read', false);
        } elseif ($filter === 'read') {
            $query->where('is_read', true);
        } elseif ($filter === 'today') {
            $query->whereDate('created_at', today());
        }

        if (!empty($type)) {
            $query->where('type', $type);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $notifications = $query->latest('id')->paginate(15)->withQueryString();

        $totalCount  = Notification::where('user_id', $user->id)->count();
        $unreadCount = Notification::where('user_id', $user->id)->where('is_read', false)->count();
        $taskCount   = Notification::where('user_id', $user->id)->where('type', 'TASK_ASSIGNED')->count();
        $todayCount  = Notification::where('user_id', $user->id)->whereDate('created_at', today())->count();

        return view('admin.notifications.index', compact(
            'notifications',
            'totalCount',
            'unreadCount',
            'taskCount',
            'todayCount',
            'filter',
            'type',
            'search'
        ));
    }

    /**
     * Poll latest unread notifications for currently logged-in user.
     */
    public function getUnreadPopup(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'unauthenticated', 'notifications' => []], 401);
        }

        $unreadCount = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        $notifications = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->latest('id')
            ->take(5)
            ->get();

        return response()->json([
            'status'        => 'success',
            'unread_count'  => $unreadCount,
            'notifications' => $notifications,
        ]);
    }

    /**
     * Mark notification as read when acknowledged or clicked.
     */
    public function markRead(Request $request, Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'forbidden'], 403);
            }
            abort(403);
        }

        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Notification marked as read.',
            ]);
        }

        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * Toggle read/unread status of a notification.
     */
    public function toggleRead(Request $request, Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'forbidden'], 403);
            }
            abort(403);
        }

        $newStatus = !$notification->is_read;
        $notification->update([
            'is_read' => $newStatus,
            'read_at' => $newStatus ? now() : null,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'is_read' => $newStatus,
                'message' => $newStatus ? 'Marked as read.' : 'Marked as unread.',
            ]);
        }

        return back()->with('success', $newStatus ? 'Marked as read.' : 'Marked as unread.');
    }

    /**
     * Mark all unread notifications as read.
     */
    public function markAllRead(Request $request)
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

        if ($request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'All notifications marked as read.',
            ]);
        }

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Delete an individual notification.
     */
    public function destroy(Request $request, Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            if ($request->wantsJson()) {
                return response()->json(['status' => 'forbidden'], 403);
            }
            abort(403);
        }

        $notification->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Notification removed.',
            ]);
        }

        return back()->with('success', 'Notification removed.');
    }

    /**
     * Clear all notifications for current user.
     */
    public function clearAll(Request $request): RedirectResponse
    {
        Notification::where('user_id', Auth::id())->delete();

        return back()->with('success', 'All notifications cleared successfully.');
    }
}

