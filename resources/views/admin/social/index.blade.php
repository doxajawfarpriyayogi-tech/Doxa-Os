@extends('layouts.admin')

@section('title', 'Social Media Management & Scheduler')

@section('content')
<!-- Header Area -->
<div class="crm-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
    <div>
        <h1 class="crm-title" style="font-size: 24px; font-weight: 800; color: #0F172A; margin: 0;">
            <i class="fa-solid fa-share-nodes" style="color: #EC4899; margin-right: 8px;"></i> Social Media Calendar &amp; Posts
        </h1>
        <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0;">
            Schedule multi-platform social campaigns, monitor organic reach, and track engagement across channels.
        </p>
    </div>
    <button type="button" onclick="document.getElementById('newPostCard').scrollIntoView({behavior:'smooth'});" class="btn-dark-pill" style="background: linear-gradient(135deg, #EC4899, #8B5CF6); color: #FFF;">
        <i class="fa-solid fa-calendar-plus"></i> New Post
    </button>
</div>

<!-- 5 Top KPI Cards -->
<div class="crm-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    <div class="crm-kpi-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(236, 72, 153, 0.12); color: #EC4899; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-signs-post"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Posts</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $totalPosts }}</div>
                <div style="font-size: 11px; color: #10B981; font-weight: 600;">{{ $publishedCount }} Published</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-regular fa-clock"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Scheduled Posts</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ $scheduledCount }}</div>
                <div style="font-size: 11px; color: #6366F1;">In Pipeline</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(14, 165, 233, 0.12); color: #0EA5E9; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Total Reach</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ number_format($totalReach) }}</div>
                <div style="font-size: 11px; color: #64748B;">Organic Views</div>
            </div>
        </div>
    </div>

    <div class="crm-kpi-card" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(12px); border: 1px solid #E2E8F0; border-radius: 16px; padding: 18px;">
        <div style="display: flex; align-items: center; gap: 12px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(245, 158, 11, 0.12); color: #F59E0B; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                <i class="fa-solid fa-heart"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Engagement</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A;">{{ number_format($totalEngagement) }}</div>
                <div style="font-size: 11px; color: #64748B;">Likes + Comments + Shares</div>
            </div>
        </div>
    </div>
</div>

<!-- Create / Schedule Form Card -->
<div id="newPostCard" class="glass-panel" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 18px; padding: 22px; margin-bottom: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
    <h3 style="font-size: 15px; font-weight: 800; color: #0F172A; margin: 0 0 16px 0;">
        <i class="fa-solid fa-pen-nib" style="color: #6366F1;"></i> Compose New Post / Schedule Content
    </h3>
    <form method="POST" action="{{ route('admin.social-media.store') }}" style="display: flex; flex-direction: column; gap: 14px;">
        @csrf
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 14px;">
            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Post Title / Hook <span style="color: #EF4444;">*</span></label>
                <input type="text" name="title" required placeholder="e.g. 5 Signs Your Business Needs a Custom CRM in 2026" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
            </div>

            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Platform <span style="color: #EF4444;">*</span></label>
                <select name="platform" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px; background: #FFF;">
                    <option value="instagram">Instagram</option>
                    <option value="facebook">Facebook</option>
                    <option value="linkedin">LinkedIn</option>
                    <option value="twitter">X / Twitter</option>
                    <option value="youtube">YouTube</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Associate Campaign</label>
                <select name="campaign_id" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px; background: #FFF;">
                    <option value="">None (Organic)</option>
                    @foreach($campaigns as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Post Caption &amp; Content</label>
            <textarea name="content" rows="3" placeholder="Write full copy, hashtags, call to action, landing page link..." style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px; resize: vertical;"></textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px;">
            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Media URL / Creative Asset</label>
                <input type="text" name="media_url" placeholder="https://drive... or asset link" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
            </div>

            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Status <span style="color: #EF4444;">*</span></label>
                <select name="status" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px; background: #FFF;">
                    <option value="Draft">Draft</option>
                    <option value="Scheduled">Scheduled</option>
                    <option value="Published">Published</option>
                </select>
            </div>

            <div>
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: block; margin-bottom: 4px;">Schedule Date &amp; Time</label>
                <input type="datetime-local" name="scheduled_at" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 12px; font-size: 13px;">
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 4px;">
            <button type="submit" class="btn-dark-pill" style="background: linear-gradient(135deg, #EC4899, #8B5CF6); color: #FFF; padding: 8px 20px; font-size: 13px;">
                <i class="fa-solid fa-paper-plane"></i> Save &amp; Schedule Post
            </button>
        </div>
    </form>
</div>

<!-- Posts Listing & History -->
<div class="glass-panel" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
    <div style="padding: 16px 20px; border-bottom: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center;">
        <h3 style="margin: 0; font-size: 15px; font-weight: 800; color: #0F172A;">
            <i class="fa-solid fa-clock-rotate-left" style="color: #6366F1;"></i> Social Media Work History
        </h3>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('admin.social-media.index') }}" class="btn-glass-pill {{ empty($status) ? 'active' : '' }}" style="font-size: 12px; padding: 6px 12px;">All</a>
            <a href="{{ route('admin.social-media.index') }}?status=Scheduled" class="btn-glass-pill {{ $status === 'Scheduled' ? 'active' : '' }}" style="font-size: 12px; padding: 6px 12px;">Scheduled</a>
            <a href="{{ route('admin.social-media.index') }}?status=Published" class="btn-glass-pill {{ $status === 'Published' ? 'active' : '' }}" style="font-size: 12px; padding: 6px 12px;">Published</a>
            <a href="{{ route('admin.social-media.index') }}?status=Draft" class="btn-glass-pill {{ $status === 'Draft' ? 'active' : '' }}" style="font-size: 12px; padding: 6px 12px;">Drafts</a>
        </div>
    </div>

    <div style="overflow-x: auto;">
        <table class="glass-table" style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                <tr>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">POST &amp; COPY</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">PLATFORM</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">CAMPAIGN</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">TIMING</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">ENGAGEMENT</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B;">STATUS</th>
                    <th style="padding: 14px 18px; font-size: 11.5px; font-weight: 700; color: #64748B; text-align: right;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 14px 18px; max-width: 280px;">
                        <strong style="color: #0F172A; font-size: 13px; display: block;">{{ $post->title }}</strong>
                        <div style="font-size: 11.5px; color: #64748B; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $post->content ?? 'No copy text provided.' }}
                        </div>
                    </td>
                    <td style="padding: 14px 18px;">
                        <span style="font-size: 11.5px; font-weight: 700; text-transform: uppercase;">
                            @if($post->platform === 'instagram')
                                <i class="fa-brands fa-instagram" style="color: #E1306C;"></i> Instagram
                            @elseif($post->platform === 'facebook')
                                <i class="fa-brands fa-facebook" style="color: #1877F2;"></i> Facebook
                            @elseif($post->platform === 'linkedin')
                                <i class="fa-brands fa-linkedin" style="color: #0A66C2;"></i> LinkedIn
                            @else
                                <i class="fa-solid fa-share-nodes" style="color: #6366F1;"></i> {{ $post->platform }}
                            @endif
                        </span>
                    </td>
                    <td style="padding: 14px 18px; font-size: 12px; color: #475569;">
                        {{ $post->campaign?->name ?? 'Organic' }}
                    </td>
                    <td style="padding: 14px 18px; font-size: 11.5px; color: #64748B;">
                        @if($post->status === 'Scheduled' && $post->scheduled_at)
                            <span style="color: #6366F1; font-weight: 600;">Due: {{ $post->scheduled_at->format('d M, h:i A') }}</span>
                        @elseif($post->published_at)
                            <span>Published: {{ $post->published_at->format('d M, h:i A') }}</span>
                        @else
                            <span>Created: {{ $post->created_at->format('d M Y') }}</span>
                        @endif
                    </td>
                    <td style="padding: 14px 18px; font-size: 12px;">
                        <span title="Likes" style="margin-right: 8px;"><i class="fa-solid fa-heart" style="color: #EC4899;"></i> {{ $post->likes }}</span>
                        <span title="Comments" style="margin-right: 8px;"><i class="fa-solid fa-comment" style="color: #0EA5E9;"></i> {{ $post->comments }}</span>
                        <span title="Shares"><i class="fa-solid fa-retweet" style="color: #10B981;"></i> {{ $post->shares }}</span>
                    </td>
                    <td style="padding: 14px 18px;">
                        @if($post->status === 'Published')
                            <span style="background: rgba(16, 185, 129, 0.15); color: #10B981; font-weight: 700; font-size: 11px; padding: 3px 8px; border-radius: 6px;">Published</span>
                        @elseif($post->status === 'Scheduled')
                            <span style="background: rgba(99, 102, 241, 0.15); color: #6366F1; font-weight: 700; font-size: 11px; padding: 3px 8px; border-radius: 6px;">Scheduled</span>
                        @else
                            <span style="background: rgba(100, 116, 139, 0.15); color: #64748B; font-weight: 700; font-size: 11px; padding: 3px 8px; border-radius: 6px;">{{ $post->status }}</span>
                        @endif
                    </td>
                    <td style="padding: 14px 18px; text-align: right;">
                        <form method="POST" action="{{ route('admin.social-media.destroy', $post) }}" style="display: inline;" onsubmit="return confirm('Delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: #EF4444; cursor: pointer; font-size: 13px;">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding: 30px; text-align: center; color: #94A3B8;">
                        No social media posts found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination Placed Outside / Below Container & Left-Aligned -->
@if(method_exists($posts, 'links'))
<div class="doxa-table-pagination-outside">
    {{ $posts->links() }}
</div>
@endif
@endsection
