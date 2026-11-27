@extends('layouts.admin')

@section('title', 'Social Media Management & Scheduler')

@section('content')


<!-- ============================================================ -->
<!-- 1. PAGE HEADER                                              -->
<!-- ============================================================ -->
<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 16px;">
    <div style="display: flex; align-items: center; gap: 14px;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.2); display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: 0 2px 8px rgba(99, 102, 241, 0.12);">
            <i class="fa-solid fa-share-nodes"></i>
        </div>
        <div>
            <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; letter-spacing: -0.01em;">
                Social Media Calendar &amp; Posts
            </h1>
            <p style="color: #64748B; font-size: 13px; margin: 3px 0 0 0;">
                Schedule multi-platform social campaigns, monitor organic reach, and track engagement across channels
            </p>
        </div>
    </div>

    <!-- Header Action Button: Add New Post -->
    <div>
        <button type="button" onclick="openCreatePostModal()" class="social-btn social-btn-primary">
            <i class="fa-solid fa-plus"></i>
            <span>New Post</span>
        </button>
    </div>
</div>

<!-- ============================================================ -->
<!-- 2. TOP KPI CARDS                                            -->
<!-- ============================================================ -->
<div class="social-kpi-grid">
    <!-- Metric 1: Total Posts -->
    <a href="{{ route('admin.social-media.index') }}" class="social-kpi-card {{ empty($status) && !request('sort') ? 'active' : '' }}" style="text-decoration: none; color: inherit; cursor: pointer;" title="Show All Posts">
        <div class="kpi-avatar-box" style="background: rgba(99, 102, 241, 0.12); color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18);">
            <i class="fa-solid fa-signs-post"></i>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Total Posts</div>
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 800; color: #0F172A; line-height: 1.1; margin: 2px 0;">
                {{ number_format($totalPosts) }}
            </div>
            <div style="font-size: 11.5px; color: #10B981; font-weight: 600;">{{ $publishedCount }} Published</div>
        </div>
    </a>

    <!-- Metric 2: Scheduled Posts -->
    <a href="{{ route('admin.social-media.index') }}?status=Scheduled" class="social-kpi-card {{ ($status ?? '') === 'Scheduled' ? 'active' : '' }}" style="text-decoration: none; color: inherit; cursor: pointer;" title="Filter Scheduled Posts">
        <div class="kpi-avatar-box" style="background: rgba(99, 102, 241, 0.12); color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18);">
            <i class="fa-regular fa-clock"></i>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Scheduled Posts</div>
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 800; color: #6366F1; line-height: 1.1; margin: 2px 0;">
                {{ number_format($scheduledCount) }}
            </div>
            <div style="font-size: 11.5px; color: #64748B;">In Pipeline</div>
        </div>
    </a>

    <!-- Metric 3: Total Reach -->
    <a href="{{ route('admin.social-media.index') }}?status=Published" class="social-kpi-card {{ ($status ?? '') === 'Published' ? 'active' : '' }}" style="text-decoration: none; color: inherit; cursor: pointer;" title="Filter Published Posts (Total Reach)">
        <div class="kpi-avatar-box" style="background: rgba(14, 165, 233, 0.12); color: #0EA5E9; border: 1px solid rgba(14, 165, 233, 0.18);">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Total Reach</div>
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 800; color: #0EA5E9; line-height: 1.1; margin: 2px 0;">
                {{ number_format($totalReach) }}
            </div>
            <div style="font-size: 11.5px; color: #64748B;">Organic Views</div>
        </div>
    </a>

    <!-- Metric 4: Total Engagement -->
    <a href="{{ route('admin.social-media.index') }}?sort=engagement" class="social-kpi-card {{ request('sort') === 'engagement' ? 'active' : '' }}" style="text-decoration: none; color: inherit; cursor: pointer; {{ request('sort') === 'engagement' ? 'border-color: #F59E0B; box-shadow: 0 4px 16px rgba(245, 158, 11, 0.2);' : '' }}" title="Sort by Engagement (Likes + Comments + Shares)">
        <div class="kpi-avatar-box" style="background: rgba(245, 158, 11, 0.12); color: #F59E0B; border: 1px solid rgba(245, 158, 11, 0.18);">
            <i class="fa-solid fa-heart"></i>
        </div>
        <div>
            <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Engagement</div>
            <div style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 800; color: #F59E0B; line-height: 1.1; margin: 2px 0;">
                {{ number_format($totalEngagement) }}
            </div>
            <div style="font-size: 11.5px; color: #64748B;">Likes + Comments + Shares</div>
        </div>
    </a>
</div>

<!-- ============================================================ -->
<!-- 3. TABLE SEARCH, FILTER & TOOLBAR (STAFF DIRECTORY STYLE)     -->
<!-- ============================================================ -->
<form method="GET" action="{{ route('admin.social-media.index') }}" class="doxa-table-toolbar" style="margin-bottom: 20px;">
    @if(!empty($status))
        <input type="hidden" name="status" value="{{ $status }}">
    @endif

    <div class="table-toolbar-left">
        <!-- Search Input -->
        <div class="table-search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search post title, copy..." class="table-search-input">
        </div>

        <!-- Platform Filter -->
        <select name="platform" class="table-filter-select" onchange="this.form.submit()">
            <option value="">All Platforms</option>
            @foreach($platforms as $p)
                <option value="{{ $p }}" {{ ($platform ?? '') === $p ? 'selected' : '' }}>
                    {{ ucfirst($p) }}
                </option>
            @endforeach
        </select>

        <!-- Campaign Filter -->
        <select name="campaign_id" class="table-filter-select" onchange="this.form.submit()">
            <option value="">All Campaigns</option>
            @foreach($campaigns as $c)
                <option value="{{ $c->id }}" {{ ($campaignId ?? '') == $c->id ? 'selected' : '' }}>
                    {{ Str::limit($c->name, 26) }}
                </option>
            @endforeach
        </select>

        <!-- Filter Submit Button -->
        <button type="submit" class="btn-table-filter">
            <i class="fa-solid fa-filter"></i> Apply
        </button>

        @if(!empty($search) || !empty($platform) || !empty($campaignId) || !empty($status) || !empty($sort))
            <a href="{{ route('admin.social-media.index') }}" class="btn-table-reset">
                <i class="fa-solid fa-rotate-left"></i> Reset
            </a>
        @endif
    </div>
</form>

<!-- ============================================================ -->
<!-- 4. PRIMARY HERO: FULL-WIDTH TABLE CARD                       -->
<!-- ============================================================ -->
<div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02); overflow: hidden; margin-bottom: 24px;">
    <!-- Table Header with Quick Status Filters -->
    <div style="padding: 16px 24px; border-bottom: 1px solid #F1F5F9; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 32px; height: 32px; border-radius: 8px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18); display: flex; align-items: center; justify-content: center; font-size: 15px;">
                <i class="fa-solid fa-table-list"></i>
            </div>
            <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                <span>Social Media Content Stream</span>
            </h3>
            <span style="background: #EEF2FF; color: #4F46E5; font-size: 12px; font-weight: 800; padding: 4px 12px; border-radius: 9999px;">
                {{ $posts->total() ?? count($posts) }} Posts
            </span>
        </div>

        <!-- Quick Status Pills Navigation -->
        <div style="display: flex; align-items: center; gap: 6px; flex-wrap: wrap;">
            <a href="{{ route('admin.social-media.index') }}" class="badge-pill {{ empty($status) ? 'badge-pill-blue' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px;">
                All ({{ $totalPosts }})
            </a>
            <a href="{{ route('admin.social-media.index') }}?status=Scheduled" class="badge-pill {{ $status === 'Scheduled' ? 'badge-pill-purple' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px;">
                Scheduled ({{ $scheduledCount }})
            </a>
            <a href="{{ route('admin.social-media.index') }}?status=Published" class="badge-pill {{ $status === 'Published' ? 'badge-pill-green' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px;">
                Published ({{ $publishedCount }})
            </a>
            <a href="{{ route('admin.social-media.index') }}?status=Draft" class="badge-pill {{ $status === 'Draft' ? 'badge-pill-amber' : 'badge-pill-slate' }}" style="text-decoration: none; padding: 4px 10px; font-size: 12px;">
                Drafts
            </a>
        </div>
    </div>

    <!-- Main Table -->
    <div class="table-responsive-wrapper social-desktop-view" style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
        <table class="doxa-table" id="social-posts-table" style="width: 100%; min-width: 980px; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid #F1F5F9; background: #F8FAFC;">
                    <th style="padding: 12px 14px 12px 24px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; min-width: 220px; max-width: 300px;">POST &amp; COPY</th>
                    <th style="padding: 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; min-width: 110px; width: 120px;">PLATFORM</th>
                    <th style="padding: 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; min-width: 130px; max-width: 180px;">CAMPAIGN</th>
                    <th style="padding: 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; min-width: 120px; width: 130px;">SCHEDULE</th>
                    <th style="padding: 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; min-width: 120px; width: 130px;">ENGAGEMENT</th>
                    <th style="padding: 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; min-width: 105px; width: 115px;">STATUS</th>
                    <th style="padding: 12px 28px 12px 10px; font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.05em; text-align: right; min-width: 125px; width: 125px;">ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                <tr style="border-bottom: 1px solid #F8FAFC; transition: background 0.15s ease;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                    <!-- Post Title & Content Preview -->
                    <td style="padding: 11px 14px 11px 24px; max-width: 300px;">
                        <a href="javascript:void(0)" onclick="openViewPostModal({{ json_encode($post) }})" style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 6px; max-width: 100%;" onmouseover="this.style.color='#4F46E5'" onmouseout="this.style.color='#0F172A'" title="Click to view full post details">
                            <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap; flex: 1; min-width: 0;">{{ $post->title }}</span>
                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px; color: #6366F1; opacity: 0.7; flex-shrink: 0;"></i>
                        </a>
                        <div style="font-size: 12px; color: #64748B; margin-top: 3px; line-height: 1.4; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 100%;" title="{{ $post->content }}">
                            {{ Str::limit($post->content ?? 'No caption provided.', 55) }}
                        </div>
                        @if($post->media_url)
                            <div style="margin-top: 4px;">
                                <a href="{{ $post->media_url }}" target="_blank" style="font-size: 11px; color: #8B5CF6; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fa-solid fa-paperclip"></i>
                                    <span>Creative Asset Link</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9px;"></i>
                                </a>
                            </div>
                        @endif
                    </td>

                    <!-- Platform Pill -->
                    <td style="padding: 11px 10px;">
                        @php
                            $platformLower = strtolower($post->platform);
                        @endphp
                        @if($platformLower === 'instagram')
                            <span class="badge-pill" style="background: rgba(225, 48, 108, 0.12); color: #E1306C; font-weight: 700; font-size: 11px; padding: 4px 10px;">
                                <i class="fa-brands fa-instagram"></i> Instagram
                            </span>
                        @elseif($platformLower === 'facebook')
                            <span class="badge-pill" style="background: rgba(24, 119, 242, 0.12); color: #1877F2; font-weight: 700; font-size: 11px; padding: 4px 10px;">
                                <i class="fa-brands fa-facebook"></i> Facebook
                            </span>
                        @elseif($platformLower === 'linkedin')
                            <span class="badge-pill" style="background: rgba(10, 102, 194, 0.12); color: #0A66C2; font-weight: 700; font-size: 11px; padding: 4px 10px;">
                                <i class="fa-brands fa-linkedin"></i> LinkedIn
                            </span>
                        @elseif($platformLower === 'twitter')
                            <span class="badge-pill" style="background: rgba(15, 23, 42, 0.1); color: #0F172A; font-weight: 700; font-size: 11px; padding: 4px 10px;">
                                <i class="fa-brands fa-x-twitter"></i> Twitter / X
                            </span>
                        @elseif($platformLower === 'youtube')
                            <span class="badge-pill" style="background: rgba(239, 68, 68, 0.12); color: #EF4444; font-weight: 700; font-size: 11px; padding: 4px 10px;">
                                <i class="fa-brands fa-youtube"></i> YouTube
                            </span>
                        @else
                            <span class="badge-pill badge-pill-slate" style="font-size: 11px; padding: 4px 10px;">
                                <i class="fa-solid fa-share-nodes"></i> {{ ucfirst($post->platform) }}
                            </span>
                        @endif
                    </td>

                    <!-- Associated Campaign -->
                    <td style="padding: 11px 10px; max-width: 170px;">
                        @if($post->campaign)
                            <div style="font-weight: 700; color: #1E293B; font-size: 12.5px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 100%;" title="{{ $post->campaign->name }}">
                                {{ $post->campaign->name }}
                            </div>
                            <span class="badge-pill badge-pill-blue" style="font-size: 10px; margin-top: 3px;">
                                Campaign #{{ $post->campaign->id }}
                            </span>
                        @else
                            <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                                <i class="fa-solid fa-leaf" style="color: #10B981;"></i> Organic Post
                            </span>
                        @endif
                    </td>

                    <!-- Timing / Schedule -->
                    <td style="padding: 11px 10px;">
                        @if($post->status === 'Scheduled' && $post->scheduled_at)
                            <div style="font-size: 12px; color: #6366F1; font-weight: 700; display: flex; align-items: center; gap: 5px;">
                                <i class="fa-regular fa-clock"></i>
                                <span>Due {{ $post->scheduled_at->format('d M, Y') }}</span>
                            </div>
                            <div style="font-size: 11px; color: #64748B; font-family: 'JetBrains Mono', monospace; margin-top: 2px;">
                                {{ $post->scheduled_at->format('h:i A') }}
                            </div>
                        @elseif($post->published_at)
                            <div style="font-size: 12px; color: #10B981; font-weight: 700;">
                                Published {{ $post->published_at->format('d M, Y') }}
                            </div>
                            <div style="font-size: 11px; color: #64748B; font-family: 'JetBrains Mono', monospace; margin-top: 2px;">
                                {{ $post->published_at->format('h:i A') }}
                            </div>
                        @else
                            <div style="font-size: 12px; color: #475569; font-weight: 600;">
                                Created {{ $post->created_at->format('d M, Y') }}
                            </div>
                            <div style="font-size: 11px; color: #94A3B8; font-family: 'JetBrains Mono', monospace; margin-top: 2px;">
                                {{ $post->created_at->format('h:i A') }}
                            </div>
                        @endif
                    </td>

                    <!-- Engagement Metrics -->
                    <td style="padding: 11px 10px;">
                        <div style="display: flex; align-items: center; gap: 10px; font-size: 12px;">
                            <span title="Likes" style="color: #EC4899; display: flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-heart"></i>
                                <strong style="color: #0F172A;">{{ $post->likes }}</strong>
                            </span>
                            <span title="Comments" style="color: #0EA5E9; display: flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-comment"></i>
                                <strong style="color: #0F172A;">{{ $post->comments }}</strong>
                            </span>
                            <span title="Shares" style="color: #10B981; display: flex; align-items: center; gap: 4px;">
                                <i class="fa-solid fa-retweet"></i>
                                <strong style="color: #0F172A;">{{ $post->shares }}</strong>
                            </span>
                        </div>
                        @if($post->reach > 0)
                            <div style="font-size: 11px; color: #64748B; margin-top: 3px;">
                                Reach: <strong style="color: #0EA5E9;">{{ number_format($post->reach) }}</strong>
                            </div>
                        @endif
                    </td>

                    <!-- Status -->
                    <td style="padding: 11px 10px; white-space: nowrap;">
                        @if($post->status === 'Published')
                            <span class="badge-pill badge-pill-green" style="font-size: 11px;">
                                <i class="fa-solid fa-check"></i> Published
                            </span>
                        @elseif($post->status === 'Scheduled')
                            <span class="badge-pill badge-pill-purple" style="font-size: 11px;">
                                <i class="fa-regular fa-clock"></i> Scheduled
                            </span>
                        @elseif($post->status === 'Draft')
                            <span class="badge-pill badge-pill-amber" style="font-size: 11px;">
                                <i class="fa-solid fa-pencil"></i> Draft
                            </span>
                        @else
                            <span class="badge-pill badge-pill-red" style="font-size: 11px;">
                                {{ $post->status }}
                            </span>
                        @endif
                    </td>

                    <!-- Actions -->
                    <td style="padding: 11px 28px 11px 10px; text-align: right; white-space: nowrap; min-width: 125px; width: 125px;">
                        <div class="table-actions-cell" style="justify-content: flex-end; display: inline-flex; align-items: center; gap: 8px; margin-right: 4px;">
                            <!-- Edit Button -->
                            <button type="button" 
                                onclick="openEditPostModal({{ json_encode($post) }})"
                                class="btn-table-action" 
                                style="flex-shrink: 0;"
                                title="Edit Post">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>

                            <!-- Delete Form -->
                            <form method="POST" action="{{ route('admin.social-media.destroy', $post) }}" style="display: inline;" onsubmit="return confirm('Delete this post permanently?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-table-action" style="color: #DC2626; border-color: #FECACA; background: #FEF2F2; flex-shrink: 0;" title="Delete Post" onmouseover="this.style.background='#FEE2E2'" onmouseout="this.style.background='#FEF2F2'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="table-empty-row" style="text-align: center; padding: 50px 20px; color: #64748B;">
                        <div style="width: 56px; height: 56px; border-radius: 50%; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18); display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 14px auto;">
                            <i class="fa-solid fa-share-nodes"></i>
                        </div>
                        <h4 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0 0 6px 0;">
                            No Social Media Posts Found
                        </h4>
                        <p style="font-size: 12.5px; color: #64748B; max-width: 440px; margin: 0 auto 16px auto;">
                            Create and schedule multi-platform posts for Instagram, Facebook, LinkedIn and more.
                        </p>
                        <button type="button" onclick="openCreatePostModal()" class="social-btn social-btn-primary" style="padding: 8px 20px; font-size: 12.5px;">
                            <i class="fa-solid fa-plus"></i> Create First Post
                        </button>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile Social Media Cards (Zero Cut-Off) -->
    <div class="social-mobile-cards" style="display: none; padding: 12px; flex-direction: column; gap: 12px;">
        @forelse($posts as $post)
        @php
            $platformLower = strtolower($post->platform);
        @endphp
        <div class="lead-mobile-card" style="padding: 14px; border-radius: 12px; background: #FFFFFF; border: 1px solid rgba(226, 232, 240, 0.9); box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);">
            <!-- Top Row: Title & Status -->
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 8px;">
                <a href="javascript:void(0)" onclick="openViewPostModal({{ json_encode($post) }})" style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; font-weight: 800; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; flex: 1; min-width: 0;">
                    <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ $post->title }}</span>
                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px; color: #6366F1; flex-shrink: 0;"></i>
                </a>
                <div style="flex-shrink: 0;">
                    @if($post->status === 'Published')
                        <span class="badge-pill badge-pill-green" style="font-size: 10px; padding: 2px 8px;">
                            <i class="fa-solid fa-check"></i> Published
                        </span>
                    @elseif($post->status === 'Scheduled')
                        <span class="badge-pill badge-pill-purple" style="font-size: 10px; padding: 2px 8px;">
                            <i class="fa-regular fa-clock"></i> Scheduled
                        </span>
                    @elseif($post->status === 'Draft')
                        <span class="badge-pill badge-pill-amber" style="font-size: 10px; padding: 2px 8px;">
                            <i class="fa-solid fa-pencil"></i> Draft
                        </span>
                    @else
                        <span class="badge-pill badge-pill-red" style="font-size: 10px; padding: 2px 8px;">
                            {{ $post->status }}
                        </span>
                    @endif
                </div>
            </div>

            <!-- Content preview -->
            <div style="font-size: 12px; color: #475569; line-height: 1.45; margin-bottom: 8px; word-break: break-word;">
                {{ Str::limit($post->content ?? 'No caption provided.', 120) }}
            </div>

            @if($post->media_url)
                <div style="margin-bottom: 8px;">
                    <a href="{{ $post->media_url }}" target="_blank" style="font-size: 11px; color: #8B5CF6; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; font-weight: 600;">
                        <i class="fa-solid fa-paperclip"></i>
                        <span>Creative Asset Link</span>
                        <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 9px;"></i>
                    </a>
                </div>
            @endif

            <!-- Metadata Box: Platform, Campaign, Timing -->
            <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 8px; padding: 10px; margin-bottom: 10px; display: flex; flex-direction: column; gap: 6px;">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px; flex-wrap: wrap;">
                    <!-- Platform -->
                    <div>
                        @if($platformLower === 'instagram')
                            <span class="badge-pill" style="background: rgba(225, 48, 108, 0.12); color: #E1306C; font-weight: 700; font-size: 10.5px; padding: 2px 8px;">
                                <i class="fa-brands fa-instagram"></i> Instagram
                            </span>
                        @elseif($platformLower === 'facebook')
                            <span class="badge-pill" style="background: rgba(24, 119, 242, 0.12); color: #1877F2; font-weight: 700; font-size: 10.5px; padding: 2px 8px;">
                                <i class="fa-brands fa-facebook"></i> Facebook
                            </span>
                        @elseif($platformLower === 'linkedin')
                            <span class="badge-pill" style="background: rgba(10, 102, 194, 0.12); color: #0A66C2; font-weight: 700; font-size: 10.5px; padding: 2px 8px;">
                                <i class="fa-brands fa-linkedin"></i> LinkedIn
                            </span>
                        @elseif($platformLower === 'twitter')
                            <span class="badge-pill" style="background: rgba(15, 23, 42, 0.1); color: #0F172A; font-weight: 700; font-size: 10.5px; padding: 2px 8px;">
                                <i class="fa-brands fa-x-twitter"></i> Twitter / X
                            </span>
                        @elseif($platformLower === 'youtube')
                            <span class="badge-pill" style="background: rgba(239, 68, 68, 0.12); color: #EF4444; font-weight: 700; font-size: 10.5px; padding: 2px 8px;">
                                <i class="fa-brands fa-youtube"></i> YouTube
                            </span>
                        @else
                            <span class="badge-pill badge-pill-slate" style="font-size: 10.5px; padding: 2px 8px;">
                                <i class="fa-solid fa-share-nodes"></i> {{ ucfirst($post->platform) }}
                            </span>
                        @endif
                    </div>

                    <!-- Timing -->
                    <div style="font-size: 11px; color: #64748B;">
                        @if($post->status === 'Scheduled' && $post->scheduled_at)
                            <span style="color: #6366F1; font-weight: 700;"><i class="fa-regular fa-clock"></i> Due {{ $post->scheduled_at->format('d M, h:i A') }}</span>
                        @elseif($post->published_at)
                            <span style="color: #10B981; font-weight: 700;"><i class="fa-solid fa-check"></i> {{ $post->published_at->format('d M, h:i A') }}</span>
                        @else
                            <span>{{ $post->created_at->format('d M, h:i A') }}</span>
                        @endif
                    </div>
                </div>

                <!-- Campaign / Engagement row -->
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px; font-size: 11.5px; color: #64748B; border-top: 1px solid rgba(226, 232, 240, 0.6); padding-top: 6px;">
                    <div>
                        @if($post->campaign)
                            <span style="font-weight: 700; color: #1E293B;">{{ Str::limit($post->campaign->name, 22) }}</span>
                        @else
                            <span style="color: #10B981; font-weight: 600;"><i class="fa-solid fa-leaf"></i> Organic</span>
                        @endif
                    </div>

                    <!-- Engagement metrics -->
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span title="Likes" style="color: #EC4899; display: inline-flex; align-items: center; gap: 2px;">
                            <i class="fa-solid fa-heart" style="font-size: 10px;"></i>
                            <strong style="color: #0F172A;">{{ $post->likes }}</strong>
                        </span>
                        <span title="Comments" style="color: #0EA5E9; display: inline-flex; align-items: center; gap: 2px;">
                            <i class="fa-solid fa-comment" style="font-size: 10px;"></i>
                            <strong style="color: #0F172A;">{{ $post->comments }}</strong>
                        </span>
                        @if($post->reach > 0)
                            <span style="color: #6366F1; font-weight: 700;">
                                {{ number_format($post->reach) }} views
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Bottom Actions Row -->
            <div style="display: flex; justify-content: flex-end; align-items: center; gap: 8px; border-top: 1px solid #F1F5F9; padding-top: 8px;">
                <button type="button" onclick="openViewPostModal({{ json_encode($post) }})" class="btn-table-action" style="font-size: 11px; padding: 4px 10px; height: 28px; width: auto; gap: 4px; display: inline-flex; align-items: center; color: #4F46E5; border-color: #C7D2FE; background: #EEF2FF;">
                    <i class="fa-solid fa-eye"></i> View
                </button>
                <button type="button" onclick="openEditPostModal({{ json_encode($post) }})" class="btn-table-action" style="font-size: 11px; padding: 4px 10px; height: 28px; width: auto; gap: 4px; display: inline-flex; align-items: center; color: #2563EB; border-color: #BFDBFE; background: #EFF6FF;">
                    <i class="fa-solid fa-pen-to-square"></i> Edit
                </button>
                <form method="POST" action="{{ route('admin.social-media.destroy', $post) }}" style="display: inline;" onsubmit="return confirm('Delete this post permanently?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-table-action" style="font-size: 11px; padding: 4px 10px; height: 28px; width: auto; gap: 4px; display: inline-flex; align-items: center; color: #DC2626; border-color: #FECACA; background: #FEF2F2;">
                        <i class="fa-solid fa-trash-can"></i> Delete
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div style="text-align: center; padding: 30px 16px; color: #64748B;">
            <p style="margin: 0; font-size: 13px;">No social media posts found.</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Left-Aligned Pagination Outside Container -->
@if(method_exists($posts, 'links'))
<div class="doxa-table-pagination-outside" style="margin-bottom: 30px;">
    {{ $posts->links() }}
</div>
@endif

<!-- ============================================================ -->
<!-- 4. MODAL: COMPOSE NEW POST / SCHEDULE CONTENT                -->
<!-- ============================================================ -->
<div id="createPostModal" class="social-modal-backdrop">
    <div class="social-modal-dialog" style="max-width: 660px;">
        <div class="social-modal-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.2); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-pen-nib"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                        Compose New Post / Schedule Content
                    </h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">
                        Create and schedule cross-platform social media announcements
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeCreatePostModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.social-media.store') }}" style="display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden;">
            @csrf
            <div class="social-modal-body">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Post Title / Hook <span style="color: #EF4444;">*</span>
                        </label>
                        <input type="text" name="title" required placeholder="e.g. 5 Signs Your Business Needs a Custom CRM in 2026" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; color: #0F172A;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Platform <span style="color: #EF4444;">*</span>
                            </label>
                            <select name="platform" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                <option value="instagram">Instagram</option>
                                <option value="facebook">Facebook</option>
                                <option value="linkedin">LinkedIn</option>
                                <option value="twitter">X / Twitter</option>
                                <option value="youtube">YouTube</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Associate Campaign
                            </label>
                            <select name="campaign_id" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                <option value="">None (Organic)</option>
                                @foreach($campaigns as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Post Caption &amp; Content
                        </label>
                        <textarea name="content" rows="4" placeholder="Write full copy, hashtags, call to action, landing page link..." style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 10px 12px; font-size: 13px; resize: vertical; line-height: 1.5; color: #0F172A;"></textarea>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Media URL / Creative Asset
                        </label>
                        <input type="text" name="media_url" placeholder="https://drive... or CDN asset link" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; color: #0F172A;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Status <span style="color: #EF4444;">*</span>
                            </label>
                            <select name="status" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                <option value="Draft">Draft</option>
                                <option value="Scheduled">Scheduled</option>
                                <option value="Published">Published</option>
                            </select>
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Schedule Date &amp; Time
                            </label>
                            <input type="datetime-local" name="scheduled_at" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="social-modal-footer">
                <button type="button" onclick="closeCreatePostModal()" class="social-btn social-btn-secondary">Cancel</button>
                <button type="submit" class="social-btn social-btn-primary">
                    <i class="fa-solid fa-paper-plane"></i> Save &amp; Schedule Post
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================ -->
<!-- 5. MODAL: EDIT POST                                          -->
<!-- ============================================================ -->
<div id="editPostModal" class="social-modal-backdrop">
    <div class="social-modal-dialog" style="max-width: 660px;">
        <div class="social-modal-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: #EEF2FF; color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">
                        Edit Social Media Post
                    </h3>
                    <p style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">
                        Update content copy, platform, timing, or metrics
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeEditPostModal()" style="background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; padding: 4px;" title="Close Modal">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="editPostForm" method="POST" action="" style="display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; overflow: hidden;">
            @csrf
            @method('PUT')
            <div class="social-modal-body">
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Post Title / Hook <span style="color: #EF4444;">*</span>
                        </label>
                        <input type="text" id="edit_title" name="title" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; color: #0F172A;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Platform <span style="color: #EF4444;">*</span>
                            </label>
                            <select id="edit_platform" name="platform" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                <option value="instagram">Instagram</option>
                                <option value="facebook">Facebook</option>
                                <option value="linkedin">LinkedIn</option>
                                <option value="twitter">X / Twitter</option>
                                <option value="youtube">YouTube</option>
                                <option value="other">Other</option>
                            </select>
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Associate Campaign
                            </label>
                            <select id="edit_campaign_id" name="campaign_id" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                <option value="">None (Organic)</option>
                                @foreach($campaigns as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Post Caption &amp; Content
                        </label>
                        <textarea id="edit_content" name="content" rows="4" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 10px 12px; font-size: 13px; resize: vertical; line-height: 1.5; color: #0F172A;"></textarea>
                    </div>

                    <div>
                        <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                            Media URL / Creative Asset
                        </label>
                        <input type="text" id="edit_media_url" name="media_url" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; color: #0F172A;">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Status <span style="color: #EF4444;">*</span>
                            </label>
                            <select id="edit_status" name="status" required style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 12px; font-size: 13px; background: #FFF; font-weight: 600;">
                                <option value="Draft">Draft</option>
                                <option value="Scheduled">Scheduled</option>
                                <option value="Published">Published</option>
                                <option value="Failed">Failed</option>
                                <option value="Cancelled">Cancelled</option>
                            </select>
                        </div>

                        <div>
                            <label style="font-size: 11.5px; font-weight: 700; color: #475569; display: block; margin-bottom: 5px; text-transform: uppercase;">
                                Schedule Date &amp; Time
                            </label>
                            <input type="datetime-local" id="edit_scheduled_at" name="scheduled_at" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 9px; padding: 8.5px 12px; font-size: 13px;">
                        </div>
                    </div>

                    <!-- Performance Metrics Tracking -->
                    <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 14px;">
                        <span style="font-size: 11px; font-weight: 800; color: #475569; text-transform: uppercase; display: block; margin-bottom: 10px;">
                            Engagement &amp; Reach Metrics
                        </span>
                        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px;">
                            <div>
                                <label style="font-size: 10.5px; font-weight: 700; color: #64748B;">Reach</label>
                                <input type="number" id="edit_reach" name="reach" min="0" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 6px 10px; font-size: 12px;">
                            </div>
                            <div>
                                <label style="font-size: 10.5px; font-weight: 700; color: #64748B;">Likes</label>
                                <input type="number" id="edit_likes" name="likes" min="0" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 6px 10px; font-size: 12px;">
                            </div>
                            <div>
                                <label style="font-size: 10.5px; font-weight: 700; color: #64748B;">Comments</label>
                                <input type="number" id="edit_comments" name="comments" min="0" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 6px 10px; font-size: 12px;">
                            </div>
                            <div>
                                <label style="font-size: 10.5px; font-weight: 700; color: #64748B;">Shares</label>
                                <input type="number" id="edit_shares" name="shares" min="0" style="width: 100%; border: 1px solid #CBD5E1; border-radius: 7px; padding: 6px 10px; font-size: 12px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="social-modal-footer">
                <button type="button" onclick="closeEditPostModal()" class="social-btn social-btn-secondary">Cancel</button>
                <button type="submit" class="social-btn social-btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Update Post
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================ -->
<!-- 6. MODAL INTERACTION SCRIPTS                                 -->
<!-- ============================================================ -->
<script>
function openCreatePostModal() {
    const modal = document.getElementById('createPostModal');
    if (!modal) return;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeCreatePostModal() {
    const modal = document.getElementById('createPostModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

function openEditPostModal(post) {
    const modal = document.getElementById('editPostModal');
    const form = document.getElementById('editPostForm');
    if (!modal || !form || !post) return;

    form.action = "{{ url('admin/social-media') }}/" + post.id;
    document.getElementById('edit_title').value = post.title || '';
    document.getElementById('edit_platform').value = post.platform || 'instagram';
    document.getElementById('edit_campaign_id').value = post.campaign_id || '';
    document.getElementById('edit_content').value = post.content || '';
    document.getElementById('edit_media_url').value = post.media_url || '';
    document.getElementById('edit_status').value = post.status || 'Draft';
    
    if (post.scheduled_at) {
        const dt = new Date(post.scheduled_at);
        const yyyy = dt.getFullYear();
        const mm = String(dt.getMonth() + 1).padStart(2, '0');
        const dd = String(dt.getDate()).padStart(2, '0');
        const hh = String(dt.getHours()).padStart(2, '0');
        const min = String(dt.getMinutes()).padStart(2, '0');
        document.getElementById('edit_scheduled_at').value = `${yyyy}-${mm}-${dd}T${hh}:${min}`;
    } else {
        document.getElementById('edit_scheduled_at').value = '';
    }

    document.getElementById('edit_reach').value = post.reach || 0;
    document.getElementById('edit_likes').value = post.likes || 0;
    document.getElementById('edit_comments').value = post.comments || 0;
    document.getElementById('edit_shares').value = post.shares || 0;

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeEditPostModal() {
    const modal = document.getElementById('editPostModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

function openViewPostModal(post) {
    if (!post) return;
    document.getElementById('view_title').innerText = post.title || 'Untitled Post';
    document.getElementById('view_platform').innerText = (post.platform || 'Social').toUpperCase();
    document.getElementById('view_status').innerText = post.status || 'Draft';
    document.getElementById('view_campaign').innerText = post.campaign ? post.campaign.name : (post.campaign_id ? 'Campaign #' + post.campaign_id : 'Organic Post');
    document.getElementById('view_content').innerText = post.content || 'No post content provided.';
    
    const mediaWrap = document.getElementById('view_media_wrap');
    if (post.media_url) {
        mediaWrap.style.display = 'block';
        document.getElementById('view_media_link').href = post.media_url;
    } else {
        mediaWrap.style.display = 'none';
    }

    document.getElementById('view_likes').innerText = post.likes || 0;
    document.getElementById('view_comments').innerText = post.comments || 0;
    document.getElementById('view_shares').innerText = post.shares || 0;
    document.getElementById('view_reach').innerText = post.reach ? Number(post.reach).toLocaleString() : '0';

    const modal = document.getElementById('viewPostModal');
    if (modal) {
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeViewPostModal() {
    const modal = document.getElementById('viewPostModal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

window.addEventListener('click', function(e) {
    const createModal = document.getElementById('createPostModal');
    const editModal = document.getElementById('editPostModal');
    const viewModal = document.getElementById('viewPostModal');
    if (e.target === createModal) closeCreatePostModal();
    if (e.target === editModal) closeEditPostModal();
    if (e.target === viewModal) closeViewPostModal();
});

window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeCreatePostModal();
        closeEditPostModal();
        closeViewPostModal();
    }
});
</script>

<!-- View Post Modal -->
<div id="viewPostModal" class="social-modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.65); z-index: 99999; backdrop-filter: blur(5px); align-items: center; justify-content: center; padding: 20px;">
    <div style="background: #FFFFFF; border-radius: 18px; max-width: 580px; width: 100%; padding: 24px; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25); border: 1px solid #E2E8F0;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #F1F5F9; padding-bottom: 14px; margin-bottom: 16px;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(99, 102, 241, 0.1); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-share-nodes"></i>
                </div>
                <div>
                    <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">Social Post Overview</h3>
                    <span id="view_platform" style="font-size: 11px; font-weight: 700; color: #6366F1;">PLATFORM</span>
                </div>
            </div>
            <button type="button" onclick="closeViewPostModal()" style="background: none; border: none; font-size: 20px; color: #94A3B8; cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div style="display: flex; flex-direction: column; gap: 14px;">
            <div>
                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Post Title</label>
                <div id="view_title" style="font-size: 15px; font-weight: 700; color: #0F172A; margin-top: 2px;"></div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px;">
                <div>
                    <span style="font-size: 11px; color: #64748B;">Campaign:</span>
                    <strong id="view_campaign" style="font-size: 12.5px; color: #0F172A; display: block; margin-top: 2px;">Organic</strong>
                </div>
                <div>
                    <span style="font-size: 11px; color: #64748B;">Status:</span>
                    <strong id="view_status" style="font-size: 12.5px; color: #10B981; display: block; margin-top: 2px;">Draft</strong>
                </div>
            </div>

            <div>
                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Content &amp; Copy</label>
                <div id="view_content" style="font-size: 13px; color: #334155; line-height: 1.5; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 12px; max-height: 180px; overflow-y: auto; white-space: pre-wrap; margin-top: 4px;"></div>
            </div>

            <div id="view_media_wrap" style="display: none;">
                <label style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase;">Creative Asset</label>
                <div style="margin-top: 4px;">
                    <a id="view_media_link" href="#" target="_blank" style="font-size: 12.5px; color: #8B5CF6; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-paperclip"></i> Open Attached Creative Link <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px;"></i>
                    </a>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; text-align: center; border-top: 1px solid #F1F5F9; padding-top: 12px;">
                <div style="background: rgba(236, 72, 153, 0.08); padding: 8px; border-radius: 8px;">
                    <div style="font-size: 10px; color: #EC4899; font-weight: 700;"><i class="fa-solid fa-heart"></i> LIKES</div>
                    <div id="view_likes" style="font-size: 14px; font-weight: 800; color: #0F172A; margin-top: 2px;">0</div>
                </div>
                <div style="background: rgba(14, 165, 233, 0.08); padding: 8px; border-radius: 8px;">
                    <div style="font-size: 10px; color: #0EA5E9; font-weight: 700;"><i class="fa-solid fa-comment"></i> COMMENTS</div>
                    <div id="view_comments" style="font-size: 14px; font-weight: 800; color: #0F172A; margin-top: 2px;">0</div>
                </div>
                <div style="background: rgba(16, 185, 129, 0.08); padding: 8px; border-radius: 8px;">
                    <div style="font-size: 10px; color: #10B981; font-weight: 700;"><i class="fa-solid fa-retweet"></i> SHARES</div>
                    <div id="view_shares" style="font-size: 14px; font-weight: 800; color: #0F172A; margin-top: 2px;">0</div>
                </div>
                <div style="background: rgba(99, 102, 241, 0.08); padding: 8px; border-radius: 8px;">
                    <div style="font-size: 10px; color: #6366F1; font-weight: 700;"><i class="fa-solid fa-chart-line"></i> REACH</div>
                    <div id="view_reach" style="font-size: 14px; font-weight: 800; color: #0F172A; margin-top: 2px;">0</div>
                </div>
            </div>
        </div>

        <div style="margin-top: 18px; display: flex; justify-content: flex-end;">
            <button type="button" onclick="closeViewPostModal()" class="btn-dark-pill" style="background: #F1F5F9; color: #334155; border: 1px solid #CBD5E1; cursor: pointer; padding: 7px 18px; border-radius: 8px; font-weight: 700; font-size: 12.5px;">Close</button>
        </div>
    </div>
</div>
@endsection
