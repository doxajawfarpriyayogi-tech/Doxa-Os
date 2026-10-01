@extends('layouts.admin')

@section('title', 'Social Media Management & Scheduler')

@section('content')
<style>
@keyframes modalFadeIn {
    from { opacity: 0; transform: translateY(-12px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.social-btn {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 13px;
    font-weight: 700;
    border-radius: 10px;
    padding: 9px 18px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    cursor: pointer;
    line-height: 1.2;
}
.social-btn:hover {
    transform: translateY(-1px);
}
.social-btn-primary {
    background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%) !important;
    color: #FFFFFF !important;
    border: 1px solid rgba(255, 255, 255, 0.25) !important;
    box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.2) !important;
}
.social-btn-primary:hover {
    box-shadow: 0 6px 18px rgba(37, 99, 235, 0.45) !important;
    background: linear-gradient(135deg, #1D4ED8 0%, #1E40AF 100%) !important;
    transform: translateY(-1.5px);
}
.social-btn-filter {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    background: #4F46E5 !important;
    color: #FFFFFF !important;
    border: none !important;
    border-radius: 9px;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 2px 6px rgba(79, 70, 229, 0.25);
    font-family: 'Plus Jakarta Sans', sans-serif;
    line-height: 1.2;
}
.social-btn-filter:hover {
    background: #4338CA !important;
    box-shadow: 0 4px 10px rgba(79, 70, 229, 0.35);
    transform: translateY(-1px);
}
.social-btn-secondary {
    background: #FFFFFF;
    color: #334155 !important;
    border: 1px solid #CBD5E1;
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
}
.social-btn-secondary:hover {
    background: #F8FAFC;
    border-color: #94A3B8;
    color: #0F172A !important;
}

.social-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
}
@media (max-width: 1024px) {
    .social-kpi-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
    .social-kpi-grid { grid-template-columns: 1fr; }
}

.social-kpi-card {
    background: #FFFFFF;
    border: 1px solid rgba(226, 232, 240, 0.9);
    border-radius: 16px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.social-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
}

.social-filter-bar {
    padding: 14px 20px;
    background: #FFFFFF;
    border-bottom: 1px solid rgba(226, 232, 240, 0.8);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}
.social-search-input {
    width: 260px;
    max-width: 100%;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    padding: 8px 12px 8px 34px;
    font-size: 12.5px;
    background: #F8FAFC;
    transition: all 0.2s ease;
}
.social-search-input:focus {
    outline: none;
    border-color: #2563EB;
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

/* Eliminate horizontal scrollbar on table container and wrapper */
.doxa-table-container {
    overflow: hidden !important;
}
.table-responsive-wrapper {
    overflow-x: hidden !important;
    overflow-y: hidden !important;
    width: 100% !important;
    -ms-overflow-style: none !important;
    scrollbar-width: none !important;
}
.table-responsive-wrapper::-webkit-scrollbar {
    display: none !important;
    height: 0 !important;
    width: 0 !important;
}
#social-posts-table {
    width: 100% !important;
    table-layout: auto !important;
    border-collapse: collapse !important;
    margin: 0 !important;
}
#social-posts-table th {
    padding: 12px 14px !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    color: #64748B !important;
    letter-spacing: 0.03em !important;
    white-space: nowrap !important;
}
#social-posts-table td {
    padding: 12px 14px !important;
}

/* Modal Overlay & Box */
.social-modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.65);
    z-index: 9999;
    backdrop-filter: blur(4px);
    align-items: center;
    justify-content: center;
    padding: 20px;
}
.social-modal-dialog {
    background: #FFFFFF;
    border-radius: 18px;
    width: 100%;
    max-height: 90vh;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35);
    display: flex;
    flex-direction: column;
    overflow: hidden;
    animation: modalFadeIn 0.22s ease-out;
}
.social-modal-header {
    padding: 18px 24px;
    border-bottom: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #FFFFFF;
    flex-shrink: 0;
}
.social-modal-body {
    padding: 24px;
    overflow-y: auto;
    flex-grow: 1;
}
.social-modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    background: #F8FAFC;
    flex-shrink: 0;
}
</style>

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
    <div class="social-kpi-card">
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
    </div>

    <!-- Metric 2: Scheduled Posts -->
    <div class="social-kpi-card">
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
    </div>

    <!-- Metric 3: Total Reach -->
    <div class="social-kpi-card">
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
    </div>

    <!-- Metric 4: Total Engagement -->
    <div class="social-kpi-card">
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
    </div>
</div>

<!-- ============================================================ -->
<!-- 3. PRIMARY HERO: FULL-WIDTH TABLE VIEW                       -->
<!-- ============================================================ -->
<div class="doxa-table-container" style="margin-bottom: 24px;">
    <!-- Table Header with Quick Status Filters -->
    <div style="padding: 16px 20px; border-bottom: 1px solid rgba(226, 232, 240, 0.8); display: flex; align-items: center; justify-content: space-between; background: rgba(248, 250, 252, 0.6); flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 32px; height: 32px; border-radius: 8px; background: #EEF2FF; color: #6366F1; border: 1px solid rgba(99, 102, 241, 0.18); display: flex; align-items: center; justify-content: center; font-size: 15px;">
                <i class="fa-solid fa-table-list"></i>
            </div>
            <div>
                <h3 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 15px; font-weight: 800; color: #0F172A; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <span>Social Media Content Stream</span>
                    <span class="badge-pill badge-pill-slate" style="font-size: 11px;">
                        {{ $posts->total() ?? count($posts) }} Posts
                    </span>
                </h3>
            </div>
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

    <!-- Table Toolbar: Search & Select Filters -->
    <div class="social-filter-bar">
        <form method="GET" action="{{ route('admin.social-media.index') }}" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; width: 100%;">
            @if(!empty($status))
                <input type="hidden" name="status" value="{{ $status }}">
            @endif

            <!-- Search Input -->
            <div style="position: relative;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 12px;"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search post title, copy..." class="social-search-input">
            </div>

            <!-- Platform Filter -->
            <div>
                <select name="platform" onchange="this.form.submit()" style="border: 1px solid #CBD5E1; border-radius: 8px; padding: 7.5px 12px; font-size: 12.5px; background: #FFFFFF; font-weight: 600; color: #334155;">
                    <option value="">All Platforms</option>
                    @foreach($platforms as $p)
                        <option value="{{ $p }}" {{ ($platform ?? '') === $p ? 'selected' : '' }}>
                            {{ ucfirst($p) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Campaign Filter -->
            <div>
                <select name="campaign_id" onchange="this.form.submit()" style="border: 1px solid #CBD5E1; border-radius: 8px; padding: 7.5px 12px; font-size: 12.5px; background: #FFFFFF; font-weight: 600; color: #334155;">
                    <option value="">All Campaigns</option>
                    @foreach($campaigns as $c)
                        <option value="{{ $c->id }}" {{ ($campaignId ?? '') == $c->id ? 'selected' : '' }}>
                            {{ Str::limit($c->name, 26) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Filter Submit Button -->
            <button type="submit" class="social-btn-filter">
                <i class="fa-solid fa-filter"></i> Apply
            </button>

            @if(!empty($search) || !empty($platform) || !empty($campaignId) || !empty($status))
                <a href="{{ route('admin.social-media.index') }}" class="social-btn social-btn-secondary" style="padding: 7px 12px; font-size: 12px; color: #EF4444 !important; border-color: #FECACA;">
                    <i class="fa-solid fa-xmark"></i> Clear
                </a>
            @endif

            <!-- Right Toolbar Button: Add Post -->
            <div style="margin-left: auto;">
                <button type="button" onclick="openCreatePostModal()" class="social-btn social-btn-primary" style="padding: 7px 16px; font-size: 12.5px;">
                    <i class="fa-solid fa-plus"></i> Add Post
                </button>
            </div>
        </form>
    </div>

    <!-- Main Table -->
    <div class="table-responsive-wrapper" style="overflow-x: hidden !important; overflow-y: hidden; width: 100%;">
        <table class="doxa-table" id="social-posts-table" style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <th>POST &amp; COPY</th>
                    <th>PLATFORM</th>
                    <th>CAMPAIGN</th>
                    <th>SCHEDULE</th>
                    <th>ENGAGEMENT</th>
                    <th style="text-align: right;">STATUS &amp; ACTION</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                <tr>
                    <!-- Post Title & Content Preview -->
                    <td>
                        <strong style="color: #0F172A; font-family: 'Plus Jakarta Sans', sans-serif; font-size: 13.5px; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $post->title }}
                        </strong>
                        <div style="font-size: 12px; color: #64748B; margin-top: 3px; line-height: 1.4; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $post->content }}">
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
                    <td>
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
                    <td>
                        @if($post->campaign)
                            <div style="font-weight: 700; color: #1E293B; font-size: 12.5px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="{{ $post->campaign->name }}">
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
                    <td>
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
                    <td>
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

                    <!-- Status & Actions -->
                    <td style="text-align: right;">
                        <div style="margin-bottom: 6px;">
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
                        </div>

                        <div style="display: inline-flex; align-items: center; gap: 6px;">
                            <!-- Edit Button -->
                            <button type="button" 
                                onclick="openEditPostModal({{ json_encode($post) }})"
                                style="background: #F8FAFC; border: 1px solid #CBD5E1; color: #334155; font-size: 11.5px; font-weight: 600; border-radius: 6px; padding: 4px 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 4px;" 
                                title="Edit Post">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </button>

                            <!-- Delete Form -->
                            <form method="POST" action="{{ route('admin.social-media.destroy', $post) }}" style="display: inline;" onsubmit="return confirm('Delete this post permanently?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #FEF2F2; border: 1px solid #FCA5A5; color: #EF4444; border-radius: 6px; padding: 4px 8px; cursor: pointer; font-size: 11.5px;" title="Delete Post">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="table-empty-row" style="text-align: center; padding: 50px 20px; color: #64748B;">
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

        <form method="POST" action="{{ route('admin.social-media.store') }}">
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

        <form id="editPostForm" method="POST" action="">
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

window.addEventListener('click', function(e) {
    const createModal = document.getElementById('createPostModal');
    const editModal = document.getElementById('editPostModal');
    if (e.target === createModal) closeCreatePostModal();
    if (e.target === editModal) closeEditPostModal();
});

window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeCreatePostModal();
        closeEditPostModal();
    }
});
</script>
@endsection
