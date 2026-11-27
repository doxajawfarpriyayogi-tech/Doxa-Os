<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\SocialPost;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class SocialMediaController extends Controller
{
    /**
     * Display listing of social media posts, scheduler, and engagement metrics.
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->hasPermission('social-media.view'), 403, 'Zero-Trust RBAC: Access Denied to Social Media.');

        $status = $request->query('status');
        $platform = $request->query('platform');
        $campaignId = $request->query('campaign_id');
        $search = $request->query('search');
        $sort = $request->query('sort');

        $query = SocialPost::with(['campaign', 'user']);

        if ($sort === 'engagement') {
            $query->orderByRaw('(COALESCE(likes, 0) + COALESCE(comments, 0) + COALESCE(shares, 0)) DESC');
        } else {
            $query->latest('id');
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if (!empty($status)) {
            $query->where('status', $status);
        }

        if (!empty($platform)) {
            $query->where('platform', $platform);
        }

        if (!empty($campaignId)) {
            $query->where('campaign_id', $campaignId);
        }

        $posts = $query->paginate(15)->withQueryString();

        // 5 KPI Metrics
        $totalPosts = SocialPost::count();
        $scheduledCount = SocialPost::where('status', 'Scheduled')->count();
        $publishedCount = SocialPost::where('status', 'Published')->count();
        $totalReach = SocialPost::sum('reach');
        $totalEngagement = SocialPost::sum('likes') + SocialPost::sum('comments') + SocialPost::sum('shares');

        $campaigns = Campaign::orderBy('name')->get();
        $marketingStaff = User::whereHas('teams', fn($q) => $q->where('slug', 'digital-marketing'))
            ->orWhere('role', 'like', '%marketing%')
            ->get();

        $platforms = ['instagram', 'facebook', 'linkedin', 'twitter', 'youtube', 'other'];
        $statuses = ['Draft', 'Scheduled', 'Published', 'Failed', 'Cancelled'];

        return view('admin.social.index', compact(
            'posts',
            'totalPosts',
            'scheduledCount',
            'publishedCount',
            'totalReach',
            'totalEngagement',
            'campaigns',
            'marketingStaff',
            'platforms',
            'statuses',
            'status',
            'platform',
            'campaignId',
            'search',
            'sort'
        ));
    }

    /**
     * Store a newly created post.
     */
    public function store(Request $request)
    {
        abort_unless(auth()->user()->hasPermission('social-media.create'), 403, 'Zero-Trust RBAC: Access Denied to Create Post.');

        $validated = $request->validate([
            'title'        => 'required|string|max:191',
            'platform'     => 'required|in:facebook,instagram,linkedin,twitter,youtube,other',
            'status'       => 'required|in:Draft,Scheduled,Published,Failed,Cancelled',
            'campaign_id'  => 'nullable|exists:campaigns,id',
            'content'      => 'nullable|string',
            'media_url'    => 'nullable|string|max:255',
            'scheduled_at' => 'nullable|date',
            'published_at' => 'nullable|date',
            'reach'        => 'nullable|integer|min:0',
            'likes'        => 'nullable|integer|min:0',
            'comments'     => 'nullable|integer|min:0',
            'shares'       => 'nullable|integer|min:0',
        ]);

        $businessId = Session::get('active_business_id', Auth::user()->business_id ?? 1);
        $validated['business_id'] = $businessId;
        $validated['user_id'] = Auth::id();

        SocialPost::create($validated);

        return back()->with('success', "Social media post '{$validated['title']}' created successfully.");
    }

    /**
     * Update an existing post.
     */
    public function update(Request $request, SocialPost $post)
    {
        abort_unless(auth()->user()->hasPermission('social-media.edit'), 403, 'Zero-Trust RBAC: Access Denied to Edit Post.');

        $validated = $request->validate([
            'title'        => 'required|string|max:191',
            'platform'     => 'required|in:facebook,instagram,linkedin,twitter,youtube,other',
            'status'       => 'required|in:Draft,Scheduled,Published,Failed,Cancelled',
            'campaign_id'  => 'nullable|exists:campaigns,id',
            'content'      => 'nullable|string',
            'media_url'    => 'nullable|string|max:255',
            'scheduled_at' => 'nullable|date',
            'published_at' => 'nullable|date',
            'reach'        => 'nullable|integer|min:0',
            'likes'        => 'nullable|integer|min:0',
            'comments'     => 'nullable|integer|min:0',
            'shares'       => 'nullable|integer|min:0',
        ]);

        $post->update($validated);

        return back()->with('success', "Social post '{$post->title}' updated successfully.");
    }

    /**
     * Remove the specified post.
     */
    public function destroy(SocialPost $post)
    {
        abort_unless(auth()->user()->hasPermission('social-media.edit'), 403, 'Zero-Trust RBAC: Access Denied.');

        $title = $post->title;
        $post->delete();

        return back()->with('success', "Social post '{$title}' deleted successfully.");
    }
}
