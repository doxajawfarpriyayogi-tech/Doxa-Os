<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OfficeFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfficeFeedbackController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $isAdminView = $user->canManageOfficeFeedback();

        if ($isAdminView) {
            $query = OfficeFeedback::with(['user.staffProfile', 'resolver']);

            if ($request->get('sort') === 'rating_asc') {
                $query->whereNotNull('rating')->orderBy('rating')->latest();
            } elseif ($request->get('sort') === 'rating_desc') {
                $query->whereNotNull('rating')->orderByDesc('rating')->latest();
            } else {
                $query->latest();
            }

            // Filters
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('category')) {
                $query->where('category', $request->category);
            }
            if ($request->filled('priority')) {
                $query->where('priority', $request->priority);
            }
            if ($request->filled('department')) {
                $query->where('department', $request->department);
            }
            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function ($q) use ($s) {
                    $q->where('subject', 'like', "%{$s}%")
                      ->orWhere('message', 'like', "%{$s}%")
                      ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$s}%"));
                });
            }

            $feedbacks = $query->paginate(15)->withQueryString();

            $stats = [
                'total'        => OfficeFeedback::count(),
                'pending'      => OfficeFeedback::where('status', 'pending')->count(),
                'under_review' => OfficeFeedback::where('status', 'under_review')->count(),
                'resolved'     => OfficeFeedback::where('status', 'resolved')->count(),
                'avg_rating'   => round((float) OfficeFeedback::whereNotNull('rating')->avg('rating'), 1) ?: 5.0,
            ];

            $departments = OfficeFeedback::whereNotNull('department')->distinct()->pluck('department');

            return view('admin.office_feedback.index', compact('feedbacks', 'stats', 'departments', 'isAdminView'));
        }

        // Regular Staff / Intern / Team Head Portal
        $myFeedbacks = OfficeFeedback::where('user_id', $user->id)
            ->with('resolver')
            ->latest()
            ->paginate(10);

        return view('admin.office_feedback.index', compact('myFeedbacks', 'isAdminView'));
    }

    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'category'     => 'required|string|in:facilities,work_culture,equipment_tools,cafeteria,suggestions,grievances,other',
            'priority'     => 'required|string|in:low,medium,high,urgent',
            'subject'      => 'required|string|min:3|max:255',
            'message'      => 'required|string|min:5|max:5000',
            'rating'       => 'nullable|integer|min:1|max:5',
            'is_anonymous' => 'nullable|boolean',
        ]);

        $department = $user->staffProfile?->department;
        if (!$department) {
            $department = ucwords(str_replace(['_', '-'], ' ', (string) $user->role));
        }

        OfficeFeedback::create([
            'user_id'      => $user->id,
            'business_id'  => $user->business_id ?? 1,
            'department'   => $department,
            'category'     => $validated['category'],
            'priority'     => $validated['priority'],
            'subject'      => $validated['subject'],
            'message'      => $validated['message'],
            'rating'       => $validated['rating'] ?? 5,
            'is_anonymous' => $request->boolean('is_anonymous'),
            'status'       => 'pending',
        ]);

        return redirect()->route('admin.office-feedback.index')
            ->with('success', 'Your office feedback has been safely submitted directly to Executive Administration.');
    }

    public function show(OfficeFeedback $feedback)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user->canManageOfficeFeedback() && $feedback->user_id !== $user->id) {
            abort(403, 'Unauthorized to view this feedback.');
        }

        $feedback->load(['user.staffProfile', 'resolver']);

        return response()->json([
            'id'            => $feedback->id,
            'subject'       => $feedback->subject,
            'message'       => $feedback->message,
            'category'      => $feedback->category,
            'category_lbl'  => $feedback->category_label,
            'category_icon' => $feedback->category_icon,
            'priority'      => $feedback->priority,
            'rating'        => $feedback->rating,
            'status'        => $feedback->status,
            'status_lbl'    => $feedback->status_label,
            'is_anonymous'  => $feedback->is_anonymous,
            'sender_name'   => $feedback->is_anonymous && !$user->isSuperAdmin() ? 'Anonymous Staff' : ($feedback->user?->name ?? 'Unknown'),
            'sender_email'  => $feedback->is_anonymous && !$user->isSuperAdmin() ? 'Confidential' : ($feedback->user?->email ?? '-'),
            'department'    => $feedback->department,
            'admin_notes'   => $feedback->admin_notes,
            'resolver_name' => $feedback->resolver?->name,
            'resolved_at'   => $feedback->resolved_at?->format('d M Y, h:i A'),
            'created_at'    => $feedback->created_at->format('d M Y, h:i A'),
        ]);
    }

    public function updateStatus(Request $request, OfficeFeedback $feedback)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user->canManageOfficeFeedback()) {
            abort(403, 'Only Executive Admin and Super Admin can manage feedback status.');
        }

        $validated = $request->validate([
            'status'      => 'required|string|in:pending,under_review,resolved,dismissed',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $feedback->status = $validated['status'];
        if (isset($validated['admin_notes'])) {
            $feedback->admin_notes = $validated['admin_notes'];
        }

        if ($validated['status'] === 'resolved') {
            $feedback->resolved_by = $user->id;
            $feedback->resolved_at = now();
        }

        $feedback->save();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Feedback status updated successfully.',
                'status'  => $feedback->status,
            ]);
        }

        return redirect()->back()->with('success', 'Feedback status updated successfully.');
    }

    public function destroy(OfficeFeedback $feedback)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user->canManageOfficeFeedback()) {
            abort(403, 'Unauthorized.');
        }

        $feedback->delete();

        return redirect()->route('admin.office-feedback.index')
            ->with('success', 'Feedback record deleted successfully.');
    }
}
