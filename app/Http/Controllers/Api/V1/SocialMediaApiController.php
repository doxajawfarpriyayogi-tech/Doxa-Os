<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SocialPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SocialMediaApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = SocialPost::with(['campaign', 'user'])->latest('id');

        if ($request->filled('platform')) {
            $query->where('platform', $request->platform);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $posts = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'status' => 'success',
            'data'   => $posts,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'campaign_id'  => 'nullable|exists:campaigns,id',
            'title'        => 'required|string|max:191',
            'content'      => 'required|string',
            'platform'     => 'required|in:facebook,instagram,linkedin,x,youtube',
            'post_type'    => 'required|in:image,video,carousel,text,reel',
            'media_url'    => 'nullable|string',
            'scheduled_at' => 'nullable|date',
            'status'       => 'required|in:Draft,Scheduled,Published,Failed',
        ]);

        $validated['user_id'] = $user->id;
        $validated['business_id'] = $user->business_id ?? 1;

        $post = SocialPost::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'Social media post created / scheduled successfully.',
            'post'    => $post->load(['campaign', 'user']),
        ], 201);
    }

    public function destroy(SocialPost $post): JsonResponse
    {
        $post->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Social post deleted successfully.',
        ]);
    }
}
