@extends('layouts.admin')

@section('title', $isAdminView ? 'Office Feedback & Workplace Suggestions' : 'Office Feedback Portal')

@section('content')

<!-- Header Area -->
<div class="crm-header hr-page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; gap: 16px; flex-wrap: wrap;">
    <div style="display: flex; align-items: center; gap: 14px; flex: 1; min-width: 280px;">
        <div style="width: 48px; height: 48px; border-radius: 14px; background: linear-gradient(135deg, #EC4899 0%, #BE185D 100%); color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 22px; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.35); flex-shrink: 0;">
            <i class="fa-solid fa-comment-dots"></i>
        </div>
        <div>
            <h1 class="crm-title" style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; line-height: 1.2;">
                {{ $isAdminView ? 'Office Feedback & Suggestions Management' : 'Office Feedback & Suggestions Portal' }}
            </h1>
            <p class="crm-subtitle" style="color: #64748B; font-size: 13px; margin: 3px 0 0 0;">
                {{ $isAdminView 
                    ? 'Confidential workplace feedback, facility requests, and culture suggestions received from team members.' 
                    : 'Confidential direct communication channel to Executive Administration & Office Leadership.' }}
            </p>
        </div>
    </div>

    <div style="display: flex; gap: 10px; align-items: center; margin-left: auto; flex-wrap: wrap;">
        <button type="button" onclick="openFeedbackModal()" style="background: linear-gradient(135deg, #EC4899 0%, #DB2777 100%); color: #FFF; padding: 10px 18px; border-radius: 10px; border: none; cursor: pointer; font-weight: 700; font-size: 13px; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.3); display: inline-flex; align-items: center; gap: 8px; transition: transform 0.2s;">
            <i class="fa-solid fa-pen-to-square"></i> Give Office Feedback
        </button>
    </div>
</div>

@if($isAdminView)
    <!-- ========================================== -->
    <!-- 🏢 EXECUTIVE ADMIN & SUPER ADMIN VIEW -->
    <!-- ========================================== -->

    <!-- KPI Statistics Grid -->
    @php
        $currentStatus = request('status');
        $currentSort = request('sort');
        $baseQuery = request()->except(['status', 'sort', 'page']);
        $nextRatingSort = $currentSort === 'rating_desc' ? 'rating_asc' : 'rating_desc';
    @endphp
    <style>
        .fb-kpi-card {
            background: #FFFFFF;
            border: 1.5px solid #E2E8F0;
            border-radius: 14px;
            padding: 13px 14px;
            box-shadow: 0 1px 3px rgba(15,23,42,0.04);
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }
        .fb-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(15,23,42,0.08);
        }
        .fb-kpi-card.active-indigo { border-color: #6366F1; background: #EEF2FF; }
        .fb-kpi-card.active-amber  { border-color: #D97706; background: #FFFBEB; }
        .fb-kpi-card.active-sky    { border-color: #0284C7; background: #F0F9FF; }
        .fb-kpi-card.active-green  { border-color: #059669; background: #ECFDF5; }
        .fb-kpi-card.active-rose   { border-color: #E11D48; background: #FFF1F2; }
    </style>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(165px, 1fr)); gap: 12px; margin-bottom: 20px;">
        <!-- 1. Total Feedbacks -->
        <a href="{{ route('admin.office-feedback.index', $baseQuery) }}" class="fb-kpi-card {{ !$currentStatus && !$currentSort ? 'active-indigo' : '' }}" title="Show all feedback submissions">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.12); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                <i class="fa-solid fa-comments"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Total Received</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;">{{ $stats['total'] }}</div>
                <div style="font-size: 11px; color: #6366F1; font-weight: 600;">All submissions</div>
            </div>
        </a>

        <!-- 2. Pending Review -->
        <a href="{{ route('admin.office-feedback.index', array_merge($baseQuery, ['status' => 'pending'])) }}" class="fb-kpi-card {{ $currentStatus === 'pending' ? 'active-amber' : '' }}" title="Filter by Pending Review">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(245, 158, 11, 0.12); color: #D97706; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Pending Review</div>
                <div style="font-size: 22px; font-weight: 800; color: #D97706; line-height: 1.2;">{{ $stats['pending'] }}</div>
                <div style="font-size: 11px; color: #B45309; font-weight: 600;">Requires attention</div>
            </div>
        </a>

        <!-- 3. In Review -->
        <a href="{{ route('admin.office-feedback.index', array_merge($baseQuery, ['status' => 'under_review'])) }}" class="fb-kpi-card {{ $currentStatus === 'under_review' ? 'active-sky' : '' }}" title="Filter by In Progress">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(14, 165, 233, 0.12); color: #0284C7; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                <i class="fa-solid fa-spinner"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">In Progress</div>
                <div style="font-size: 22px; font-weight: 800; color: #0284C7; line-height: 1.2;">{{ $stats['under_review'] }}</div>
                <div style="font-size: 11px; color: #0369A1; font-weight: 600;">Under active review</div>
            </div>
        </a>

        <!-- 4. Resolved -->
        <a href="{{ route('admin.office-feedback.index', array_merge($baseQuery, ['status' => 'resolved'])) }}" class="fb-kpi-card {{ $currentStatus === 'resolved' ? 'active-green' : '' }}" title="Filter by Resolved / Addressed">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.12); color: #059669; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Resolved / Addressed</div>
                <div style="font-size: 22px; font-weight: 800; color: #059669; line-height: 1.2;">{{ $stats['resolved'] }}</div>
                <div style="font-size: 11px; color: #047857; font-weight: 600;">Action implemented</div>
            </div>
        </a>

        <!-- 5. Average Workplace Rating -->
        <a href="{{ route('admin.office-feedback.index', array_merge(request()->except(['page', 'sort']), ['sort' => $nextRatingSort])) }}" class="fb-kpi-card {{ in_array($currentSort, ['rating_desc', 'rating_asc']) ? 'active-rose' : '' }}" title="Sort by workplace rating (click to toggle high/low)">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(244, 63, 94, 0.12); color: #E11D48; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                <i class="fa-solid fa-star"></i>
            </div>
            <div>
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; letter-spacing: 0.04em;">Satisfaction Score</div>
                <div style="font-size: 22px; font-weight: 800; color: #0F172A; line-height: 1.2;">{{ $stats['avg_rating'] }} <span style="font-size: 13px; color: #94A3B8; font-weight: 600;">/ 5</span></div>
                <div style="font-size: 11px; color: #E11D48; font-weight: 600;">{{ $currentSort === 'rating_asc' ? 'Lowest rated first' : ($currentSort === 'rating_desc' ? 'Highest rated first' : 'Avg workplace rating') }}</div>
            </div>
        </a>
    </div>

    <!-- Filter & Search Bar -->
    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 16px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(15,23,42,0.03);">
        <form method="GET" action="{{ route('admin.office-feedback.index') }}" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
            <!-- Search -->
            <div style="flex: 2; min-width: 220px; position: relative;">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 13px;"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by subject, employee, or keywords..." autocomplete="off" style="width: 100%; padding: 9px 12px 9px 34px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; box-sizing: border-box;">
            </div>

            <!-- Status Filter -->
            <div style="flex: 1; min-width: 140px;">
                <select name="status" style="width: 100%; padding: 9px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; background: #FFF;">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Review</option>
                    <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>In Review</option>
                    <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="dismissed" {{ request('status') === 'dismissed' ? 'selected' : '' }}>Dismissed</option>
                </select>
            </div>

            <!-- Category Filter -->
            <div style="flex: 1; min-width: 160px;">
                <select name="category" style="width: 100%; padding: 9px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; background: #FFF;">
                    <option value="">All Categories</option>
                    <option value="facilities" {{ request('category') === 'facilities' ? 'selected' : '' }}>Facilities &amp; Infrastructure</option>
                    <option value="work_culture" {{ request('category') === 'work_culture' ? 'selected' : '' }}>Work Environment &amp; Culture</option>
                    <option value="equipment_tools" {{ request('category') === 'equipment_tools' ? 'selected' : '' }}>Equipment &amp; Tools</option>
                    <option value="cafeteria" {{ request('category') === 'cafeteria' ? 'selected' : '' }}>Cafeteria &amp; Pantry</option>
                    <option value="suggestions" {{ request('category') === 'suggestions' ? 'selected' : '' }}>General Suggestions</option>
                    <option value="grievances" {{ request('category') === 'grievances' ? 'selected' : '' }}>Grievances / Issues</option>
                    <option value="other" {{ request('category') === 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <!-- Department Filter -->
            @if(isset($departments) && $departments->isNotEmpty())
            <div style="flex: 1; min-width: 150px;">
                <select name="department" style="width: 100%; padding: 9px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; background: #FFF;">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <button type="submit" style="padding: 9px 16px; background: #0F172A; color: #FFF; border: none; border-radius: 8px; font-weight: 600; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
            @if(request()->anyFilled(['search', 'status', 'category', 'priority', 'department']))
                <a href="{{ route('admin.office-feedback.index') }}" style="padding: 9px 14px; background: #F1F5F9; color: #64748B; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none;">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Feedbacks Table Card -->
    <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 3px rgba(15,23,42,0.04);">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 12.5px; table-layout: auto;">
                <thead>
                    <tr style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0; color: #475569; font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; font-weight: 700;">
                        <th style="padding: 11px 10px; white-space: nowrap;">Date &amp; ID</th>
                        <th style="padding: 11px 10px; white-space: nowrap;">Category &amp; Rating</th>
                        <th style="padding: 11px 10px; white-space: nowrap;">Subject &amp; Details</th>
                        <th style="padding: 11px 10px; white-space: nowrap;">Submitted By</th>
                        <th style="padding: 11px 10px; white-space: nowrap;">Priority</th>
                        <th style="padding: 11px 10px; white-space: nowrap;">Status</th>
                        <th style="padding: 11px 12px 11px 8px; text-align: right; white-space: nowrap;">Action</th>
                    </tr>
                </thead>
                <tbody style="divide-y: 1px solid #F1F5F9;">
                    @forelse($feedbacks as $fb)
                        <tr style="border-bottom: 1px solid #F1F5F9; transition: background 0.15s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                            <!-- Date & ID -->
                            <td style="padding: 11px 10px;">
                                <div style="font-weight: 700; color: #0F172A;">#FB-{{ str_pad($fb->id, 4, '0', STR_PAD_LEFT) }}</div>
                                <div style="font-size: 11px; color: #94A3B8;">{{ $fb->created_at->format('d M Y, h:i A') }}</div>
                            </td>

                            <!-- Category & Rating -->
                            <td style="padding: 11px 10px;">
                                <div style="display: flex; align-items: center; gap: 6px; font-weight: 600; color: #334155;">
                                    <i class="{{ $fb->category_icon }}" style="color: #EC4899; width: 14px;"></i>
                                    <span>{{ $fb->category_label }}</span>
                                </div>
                                <div style="color: #F59E0B; font-size: 11px; margin-top: 3px;">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-{{ $i <= ($fb->rating ?? 5) ? 'solid' : 'regular' }} fa-star"></i>
                                    @endfor
                                </div>
                            </td>

                            <!-- Subject & Details -->
                            <td style="padding: 11px 10px; max-width: 210px; word-break: break-word;">
                                <div style="font-weight: 700; color: #0F172A; margin-bottom: 2px;">{{ $fb->subject }}</div>
                                <div style="font-size: 12px; color: #64748B; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                    {{ $fb->message }}
                                </div>
                                @if($fb->admin_notes)
                                    <div style="margin-top: 6px; font-size: 11px; background: #ECFDF5; color: #047857; padding: 4px 8px; border-radius: 6px; border: 1px solid #A7F3D0; display: inline-flex; align-items: center; gap: 4px;">
                                        <i class="fa-solid fa-reply"></i> <strong>Admin Note:</strong> {{ Str::limit($fb->admin_notes, 60) }}
                                    </div>
                                @endif
                            </td>

                            <!-- Submitted By -->
                            <td style="padding: 11px 10px;">
                                @if($fb->is_anonymous)
                                    <span style="display: inline-flex; align-items: center; gap: 6px; background: #F1F5F9; color: #475569; padding: 4px 10px; border-radius: 9999px; font-size: 11px; font-weight: 700; border: 1px solid #E2E8F0;">
                                        <i class="fa-solid fa-user-secret" style="color: #64748B;"></i> Anonymous Staff
                                    </span>
                                    <div style="font-size: 11px; color: #94A3B8; margin-top: 2px;">Dept: {{ $fb->department ?: 'Confidential' }}</div>
                                @else
                                    <div style="font-weight: 700; color: #0F172A;">{{ $fb->user?->name ?? 'Unknown Staff' }}</div>
                                    <div style="font-size: 11px; color: #64748B;">{{ $fb->department ?: ($fb->user?->role ?? 'Staff') }}</div>
                                @endif
                            </td>

                            <!-- Priority -->
                            <td style="padding: 11px 10px;">
                                @php
                                    $pBg = match($fb->priority) {
                                        'urgent' => '#FEE2E2',
                                        'high'   => '#FFEDD5',
                                        'medium' => '#E0F2FE',
                                        default  => '#F1F5F9',
                                    };
                                    $pColor = match($fb->priority) {
                                        'urgent' => '#991B1B',
                                        'high'   => '#9A3412',
                                        'medium' => '#075985',
                                        default  => '#475569',
                                    };
                                @endphp
                                <span style="background: {{ $pBg }}; color: {{ $pColor }}; padding: 3px 8px; border-radius: 6px; font-size: 10.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em;">
                                    {{ $fb->priority }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td style="padding: 11px 10px;">
                                @php
                                    $sBg = match($fb->status) {
                                        'pending'      => '#FEF3C7',
                                        'under_review' => '#E0F2FE',
                                        'resolved'     => '#D1FAE5',
                                        'dismissed'    => '#F1F5F9',
                                        default        => '#F1F5F9',
                                    };
                                    $sColor = match($fb->status) {
                                        'pending'      => '#92400E',
                                        'under_review' => '#0369A1',
                                        'resolved'     => '#065F46',
                                        'dismissed'    => '#64748B',
                                        default        => '#475569',
                                    };
                                @endphp
                                <span style="background: {{ $sBg }}; color: {{ $sColor }}; padding: 3px 8px; border-radius: 9999px; font-size: 11px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; white-space: nowrap;">
                                    <span style="width: 6px; height: 6px; border-radius: 50%; background: {{ $sColor }};"></span>
                                    {{ $fb->status_label }}
                                </span>
                            </td>

                            <!-- Action -->
                            <td style="padding: 11px 12px 11px 8px; text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; align-items: center; gap: 4px; justify-content: flex-end;">
                                    <button type="button" onclick="openReviewModal({{ $fb->id }})" style="background: #F1F5F9; border: 1px solid #CBD5E1; color: #0F172A; padding: 5px 10px; border-radius: 8px; font-size: 11.5px; font-weight: 700; cursor: pointer; transition: all 0.2s; white-space: nowrap;" onmouseover="this.style.background='#E2E8F0'" onmouseout="this.style.background='#F1F5F9'">
                                        <i class="fa-solid fa-sliders"></i> Review
                                    </button>
                                    <form method="POST" action="{{ route('admin.office-feedback.destroy', $fb->id) }}" style="display: inline-flex; margin: 0;" onsubmit="return confirm('Delete this feedback record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: transparent; border: none; color: #EF4444; padding: 5px 6px; border-radius: 6px; cursor: pointer; font-size: 13px;" title="Delete Record">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding: 48px 16px; text-align: center; color: #94A3B8;">
                                <div style="font-size: 40px; margin-bottom: 12px; color: #CBD5E1;">
                                    <i class="fa-solid fa-comment-slash"></i>
                                </div>
                                <div style="font-size: 15px; font-weight: 700; color: #475569;">No Office Feedbacks Found</div>
                                <div style="font-size: 12px; margin-top: 4px;">No feedback submissions match your filter criteria.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($feedbacks->hasPages())
            <div style="padding: 16px; border-top: 1px solid #E2E8F0; background: #FFF;">
                {{ $feedbacks->links() }}
            </div>
        @endif
    </div>

@else
    <!-- ========================================== -->
    <!-- 👤 STAFF / INTERN / TEAM HEAD PORTAL -->
    <!-- ========================================== -->
    <div style="display: grid; grid-template-columns: 1fr; gap: 24px; max-width: 900px; margin: 0 auto;">
        
        <!-- Welcome Card -->
        <div style="background: linear-gradient(135deg, #1E1B4B 0%, #312E81 100%); color: #FFF; border-radius: 16px; padding: 24px 28px; box-shadow: 0 4px 18px rgba(30, 27, 75, 0.2); position: relative; overflow: hidden;">
            <div style="position: absolute; right: -20px; bottom: -20px; font-size: 130px; color: rgba(255, 255, 255, 0.05); pointer-events: none;">
                <i class="fa-solid fa-comment-dots"></i>
            </div>
            <div style="max-width: 600px; position: relative; z-index: 1;">
                <span style="background: rgba(236, 72, 153, 0.25); color: #F472B6; padding: 4px 10px; border-radius: 9999px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; display: inline-block; margin-bottom: 10px;">
                    🛡️ Direct to Executive Management
                </span>
                <h2 style="font-size: 20px; font-weight: 800; margin: 0 0 8px 0; color: #FFF;">Your Voice Matters at DoxaOS</h2>
                <p style="font-size: 13px; color: #C7D2FE; margin: 0 0 16px 0; line-height: 1.5;">
                    Share your suggestions, workspace equipment needs, facility reports, or constructive workplace environment ideas. Submissions go directly to Executive Leadership and Office Admin. You can choose to remain 100% anonymous.
                </p>
                <button type="button" onclick="openFeedbackModal()" style="background: #EC4899; color: #FFF; padding: 10px 20px; border-radius: 10px; border: none; font-weight: 700; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(236, 72, 153, 0.4);">
                    <i class="fa-solid fa-plus"></i> Submit New Feedback
                </button>
            </div>
        </div>

        <!-- My Submissions Tracker -->
        <div class="feedback-card" style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 22px; box-shadow: 0 1px 3px rgba(15,23,42,0.03);">
            <div class="feedback-card-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; border-bottom: 1px solid #F1F5F9; padding-bottom: 12px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 32px; height: 32px; border-radius: 8px; background: rgba(99, 102, 241, 0.1); color: #6366F1; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <div>
                        <h3 class="feedback-card-title" style="font-size: 16px; font-weight: 800; color: #0F172A; margin: 0;">My Submitted Feedback &amp; Responses</h3>
                        <p class="feedback-card-subtitle" style="font-size: 12px; color: #64748B; margin: 2px 0 0 0;">Track the review status and admin action on your submissions.</p>
                    </div>
                </div>
            </div>

            @if($myFeedbacks->isEmpty())
                <div style="text-align: center; padding: 48px 16px; color: #94A3B8;">
                    <i class="fa-regular fa-comment-dots" style="font-size: 42px; color: #CBD5E1; margin-bottom: 12px;"></i>
                    <div class="feedback-empty-title" style="font-weight: 700; color: #475569; font-size: 14px;">You haven't submitted any office feedback yet</div>
                    <p class="feedback-empty-subtitle" style="font-size: 12px; color: #94A3B8; margin: 4px 0 16px 0;">Have an idea or need assistance with facilities/workplace? Submit your first feedback above!</p>
                    <button type="button" onclick="openFeedbackModal()" class="feedback-empty-btn" style="background: #F1F5F9; color: #0F172A; border: 1px solid #CBD5E1; padding: 8px 16px; border-radius: 8px; font-weight: 700; font-size: 12px; cursor: pointer;">
                        + Submit Feedback
                    </button>
                </div>
            @else
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    @foreach($myFeedbacks as $item)
                        <div class="feedback-submission-item" style="border: 1px solid #E2E8F0; border-radius: 12px; padding: 16px; background: #FAFAFC; transition: box-shadow 0.2s;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; flex-wrap: wrap;">
                                <div>
                                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                                        <span style="font-size: 11px; font-weight: 700; color: #EC4899; background: rgba(236, 72, 153, 0.1); padding: 2px 8px; border-radius: 6px;">
                                            <i class="{{ $item->category_icon }}"></i> {{ $item->category_label }}
                                        </span>
                                        @if($item->is_anonymous)
                                            <span style="font-size: 10px; font-weight: 700; color: #64748B; background: #E2E8F0; padding: 2px 6px; border-radius: 4px;">
                                                <i class="fa-solid fa-mask"></i> Anonymous
                                            </span>
                                        @endif
                                        <span style="font-size: 11px; color: #94A3B8;">{{ $item->created_at->format('d M Y, h:i A') }}</span>
                                    </div>
                                    <h4 style="font-size: 15px; font-weight: 800; color: #0F172A; margin: 0 0 6px 0;">{{ $item->subject }}</h4>
                                    <p style="font-size: 13px; color: #475569; margin: 0; line-height: 1.4;">{{ $item->message }}</p>
                                </div>

                                <div>
                                    @php
                                        $sBg = match($item->status) {
                                            'pending'      => '#FEF3C7',
                                            'under_review' => '#E0F2FE',
                                            'resolved'     => '#D1FAE5',
                                            'dismissed'    => '#F1F5F9',
                                            default        => '#F1F5F9',
                                        };
                                        $sColor = match($item->status) {
                                            'pending'      => '#92400E',
                                            'under_review' => '#0369A1',
                                            'resolved'     => '#065F46',
                                            'dismissed'    => '#64748B',
                                            default        => '#475569',
                                        };
                                    @endphp
                                    <span style="background: {{ $sBg }}; color: {{ $sColor }}; padding: 4px 10px; border-radius: 9999px; font-size: 11.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 5px;">
                                        <span style="width: 6px; height: 6px; border-radius: 50%; background: {{ $sColor }};"></span>
                                        {{ $item->status_label }}
                                    </span>
                                </div>
                            </div>

                            @if($item->admin_notes)
                                <div style="margin-top: 12px; padding: 12px; background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 8px;">
                                    <div style="font-size: 11px; font-weight: 800; color: #065F46; text-transform: uppercase; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-reply-all"></i> Executive Admin Response
                                        @if($item->resolver)
                                            <span style="font-weight: 600; color: #047857;">({{ $item->resolver->name }})</span>
                                        @endif
                                    </div>
                                    <div style="font-size: 12.5px; color: #064E3B; line-height: 1.4;">
                                        {{ $item->admin_notes }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach

                    @if($myFeedbacks->hasPages())
                        <div style="margin-top: 10px;">
                            {{ $myFeedbacks->links() }}
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endif

<!-- ============================================================== -->
<!-- 📝 MODAL: SUBMIT NEW OFFICE FEEDBACK (AVAILABLE TO ALL USERS) -->
<!-- ============================================================== -->
<div id="submitFeedbackModal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #FFFFFF; border-radius: 16px; max-width: 580px; width: 100%; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); overflow: hidden; animation: feedbackModalPop 0.2s ease-out;">
        <div style="padding: 20px 24px; background: linear-gradient(135deg, #EC4899 0%, #DB2777 100%); color: #FFF; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 36px; height: 36px; border-radius: 10px; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 16px;">
                    <i class="fa-solid fa-pen-nib"></i>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #FFF;">Submit Office Feedback</h3>
                    <p style="margin: 2px 0 0 0; font-size: 12px; color: #FCE7F3;">Directly to Executive Administration &amp; Super Admin</p>
                </div>
            </div>
            <button type="button" onclick="closeFeedbackModal()" style="background: rgba(255,255,255,0.2); border: none; color: #FFF; width: 28px; height: 28px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.office-feedback.store') }}" style="padding: 24px;">
            @csrf

            <!-- Category -->
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px; text-transform: uppercase;">
                    Feedback Category <span style="color: #EF4444;">*</span>
                </label>
                <select name="category" required style="width: 100%; padding: 10px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; background: #FFF;">
                    <option value="facilities">🏢 Facilities &amp; Infrastructure (AC, Cleanliness, Lighting, Desks)</option>
                    <option value="work_culture">🤝 Work Environment &amp; Culture (Team, Collaboration, Atmosphere)</option>
                    <option value="equipment_tools">💻 Equipment &amp; Tools (Laptops, Internet, Monitors, Software)</option>
                    <option value="cafeteria">☕ Cafeteria &amp; Pantry (Snacks, Water, Coffee/Tea, Hygiene)</option>
                    <option value="suggestions">💡 General Suggestions &amp; Improvements</option>
                    <option value="grievances">⚠️ Grievance / Workplace Issue</option>
                    <option value="other">💬 Other</option>
                </select>
            </div>

            <!-- Subject -->
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px; text-transform: uppercase;">
                    Subject / Short Title <span style="color: #EF4444;">*</span>
                </label>
                <input type="text" name="subject" required placeholder="e.g. Broken monitor cable on developer bay / Pantry hygiene suggestion" style="width: 100%; padding: 10px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; box-sizing: border-box;">
            </div>

            <!-- Priority & Rating in 2 Columns -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px;">
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px; text-transform: uppercase;">
                        Urgency Level <span style="color: #EF4444;">*</span>
                    </label>
                    <select name="priority" required style="width: 100%; padding: 10px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; background: #FFF;">
                        <option value="medium" selected>Medium (Standard)</option>
                        <option value="low">Low (Nice to have)</option>
                        <option value="high">High (Affecting work)</option>
                        <option value="urgent">Urgent (Immediate fix needed)</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px; text-transform: uppercase;">
                        Overall Office Rating
                    </label>
                    <select name="rating" style="width: 100%; padding: 10px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; background: #FFF;">
                        <option value="5">⭐⭐⭐⭐⭐ (5 - Excellent)</option>
                        <option value="4">⭐⭐⭐⭐ (4 - Good)</option>
                        <option value="3">⭐⭐⭐ (3 - Average)</option>
                        <option value="2">⭐⭐ (2 - Needs Improvement)</option>
                        <option value="1">⭐ (1 - Critical / Poor)</option>
                    </select>
                </div>
            </div>

            <!-- Message / Details -->
            <div style="margin-bottom: 16px;">
                <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px; text-transform: uppercase;">
                    Detailed Feedback / Proposal <span style="color: #EF4444;">*</span>
                </label>
                <textarea name="message" required rows="4" placeholder="Please provide specific details so executive management can understand and act on it..." style="width: 100%; padding: 10px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; box-sizing: border-box; resize: vertical;"></textarea>
            </div>

            <!-- Anonymous Toggle Box -->
            <div style="background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 10px; padding: 12px 14px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;">
                <input type="checkbox" id="anonCheck" name="is_anonymous" value="1" style="width: 18px; height: 18px; accent-color: #EC4899; cursor: pointer;">
                <label for="anonCheck" style="font-size: 13px; color: #334155; font-weight: 600; cursor: pointer; user-select: none;">
                    🔒 <strong>Submit Anonymously</strong> — Hide my name and email. Only show my department.
                </label>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="closeFeedbackModal()" style="padding: 10px 16px; background: #F1F5F9; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-weight: 600; color: #475569; cursor: pointer;">
                    Cancel
                </button>
                <button type="submit" style="padding: 10px 22px; background: linear-gradient(135deg, #EC4899 0%, #DB2777 100%); border: none; border-radius: 8px; font-size: 13px; font-weight: 700; color: #FFF; cursor: pointer; box-shadow: 0 4px 12px rgba(236, 72, 153, 0.35); display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-paper-plane"></i> Submit to Admin
                </button>
            </div>
        </form>
    </div>
</div>

@if($isAdminView)
<!-- ============================================================== -->
<!-- 🔍 MODAL: REVIEW FEEDBACK & TAKE ACTION (ADMIN / SUPER ADMIN) -->
<!-- ============================================================== -->
<div id="reviewFeedbackModal" style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 16px;">
    <div style="background: #FFFFFF; border-radius: 16px; max-width: 600px; width: 100%; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); overflow: hidden; animation: feedbackModalPop 0.2s ease-out;">
        <div style="padding: 18px 24px; background: #0F172A; color: #FFF; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <div style="width: 34px; height: 34px; border-radius: 8px; background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; font-size: 15px;">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 16px; font-weight: 800; color: #FFF;">Review Office Feedback</h3>
                    <p id="rfModalIdText" style="margin: 2px 0 0 0; font-size: 11px; color: #94A3B8;">Record details</p>
                </div>
            </div>
            <button type="button" onclick="closeReviewModal()" style="background: rgba(255,255,255,0.1); border: none; color: #FFF; width: 28px; height: 28px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div style="padding: 20px 24px; max-height: calc(85vh - 120px); overflow-y: auto;">
            <!-- Meta Bar -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; background: #F8FAFC; padding: 10px 14px; border-radius: 10px; border: 1px solid #E2E8F0;">
                <div>
                    <span id="rfSender" style="font-weight: 800; color: #0F172A; font-size: 13px;"></span>
                    <span id="rfDept" style="color: #64748B; font-size: 12px; margin-left: 6px;"></span>
                </div>
                <div id="rfDate" style="font-size: 11px; color: #94A3B8;"></div>
            </div>

            <!-- Subject & Category -->
            <div style="margin-bottom: 12px;">
                <span id="rfCategory" style="background: rgba(236, 72, 153, 0.1); color: #EC4899; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;"></span>
                <h4 id="rfSubject" style="font-size: 16px; font-weight: 800; color: #0F172A; margin: 8px 0 4px 0;"></h4>
            </div>

            <!-- Message Card -->
            <div style="background: #FAFAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 14px; margin-bottom: 20px;">
                <div style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; margin-bottom: 4px;">Staff Feedback Details:</div>
                <div id="rfMessage" style="font-size: 13px; color: #334155; line-height: 1.5; white-space: pre-wrap;"></div>
            </div>

            <!-- Action Form -->
            <form id="rfForm" method="POST" action="">
                @csrf
                @method('PATCH')

                <div style="margin-bottom: 14px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px; text-transform: uppercase;">
                        Update Resolution Status <span style="color: #EF4444;">*</span>
                    </label>
                    <select id="rfStatusSelect" name="status" required style="width: 100%; padding: 10px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; background: #FFF;">
                        <option value="pending">⏳ Pending Review</option>
                        <option value="under_review">🔍 In Review / Under Investigation</option>
                        <option value="resolved">✅ Action Taken / Resolved</option>
                        <option value="dismissed">❌ Dismissed / Closed</option>
                    </select>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px; text-transform: uppercase;">
                        Executive Admin Response / Action Notes
                    </label>
                    <textarea id="rfAdminNotes" name="admin_notes" rows="3" placeholder="Provide notes on actions taken (e.g., maintenance scheduled, new equipment ordered, policy updated)... Visible to the employee." style="width: 100%; padding: 10px 12px; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; outline: none; box-sizing: border-box;"></textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" onclick="closeReviewModal()" style="padding: 10px 16px; background: #F1F5F9; border: 1px solid #CBD5E1; border-radius: 8px; font-size: 13px; font-weight: 600; color: #475569; cursor: pointer;">
                        Cancel
                    </button>
                    <button type="submit" style="padding: 10px 20px; background: #0F172A; border: none; border-radius: 8px; font-size: 13px; font-weight: 700; color: #FFF; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-floppy-disk"></i> Save Status &amp; Reply
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<style>
@keyframes feedbackModalPop {
    from { opacity: 0; transform: scale(0.95); }
    to   { opacity: 1; transform: scale(1); }
}

html[data-theme="dark"] #submitFeedbackModal > div,
html[data-theme="dark"] #reviewFeedbackModal > div {
    background: #181D29 !important;
    color: #F1F5F9 !important;
}

html[data-theme="dark"] #submitFeedbackModal select,
html[data-theme="dark"] #submitFeedbackModal input,
html[data-theme="dark"] #submitFeedbackModal textarea,
html[data-theme="dark"] #reviewFeedbackModal select,
html[data-theme="dark"] #reviewFeedbackModal textarea {
    background: #0F131D !important;
    border-color: #334155 !important;
    color: #F1F5F9 !important;
}

/* Dark Mode Support for Office Feedback Cards & Text */
html[data-theme="dark"] .feedback-card {
    background: #181D29 !important;
    border-color: #232938 !important;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.35) !important;
}
html[data-theme="dark"] .feedback-card-header {
    border-bottom-color: #232938 !important;
}
html[data-theme="dark"] .feedback-card-title,
html[data-theme="dark"] .feedback-card h3,
html[data-theme="dark"] .feedback-card h4 {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .feedback-card-subtitle,
html[data-theme="dark"] .feedback-card p {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .feedback-empty-title {
    color: #F1F5F9 !important;
}
html[data-theme="dark"] .feedback-empty-subtitle {
    color: #94A3B8 !important;
}
html[data-theme="dark"] .feedback-empty-btn {
    background: #232938 !important;
    border-color: #334155 !important;
    color: #F1F5F9 !important;
}
html[data-theme="dark"] .feedback-submission-item {
    background: #121620 !important;
    border-color: #232938 !important;
}
html[data-theme="dark"] .feedback-submission-item h4 {
    color: #F8FAFC !important;
}
html[data-theme="dark"] .feedback-submission-item p {
    color: #CBD5E1 !important;
}

</style>

<script>
function openFeedbackModal() {
    const modal = document.getElementById('submitFeedbackModal');
    if (modal) {
        modal.style.display = 'flex';
    }
}

function closeFeedbackModal() {
    const modal = document.getElementById('submitFeedbackModal');
    if (modal) {
        modal.style.display = 'none';
    }
}

@if($isAdminView)
function openReviewModal(id) {
    const modal = document.getElementById('reviewFeedbackModal');
    if (!modal) return;

    fetch(`{{ url('admin/office-feedback') }}/${id}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('rfModalIdText').innerText = `Feedback #FB-${String(data.id).padStart(4, '0')}`;
            document.getElementById('rfSender').innerText = data.sender_name;
            document.getElementById('rfDept').innerText = data.department ? `(${data.department})` : '';
            document.getElementById('rfDate').innerText = data.created_at;
            document.getElementById('rfCategory').innerText = data.category_lbl;
            document.getElementById('rfSubject').innerText = data.subject;
            document.getElementById('rfMessage').innerText = data.message;
            document.getElementById('rfStatusSelect').value = data.status;
            document.getElementById('rfAdminNotes').value = data.admin_notes || '';

            const form = document.getElementById('rfForm');
            form.action = `{{ url('admin/office-feedback') }}/${data.id}/status`;

            modal.style.display = 'flex';
        })
        .catch(err => {
            alert('Failed to load feedback details.');
        });
}

function closeReviewModal() {
    const modal = document.getElementById('reviewFeedbackModal');
    if (modal) {
        modal.style.display = 'none';
    }
}
@endif

// Close on backdrop click
window.addEventListener('click', function(e) {
    const submitModal = document.getElementById('submitFeedbackModal');
    if (e.target === submitModal) {
        closeFeedbackModal();
    }
    const reviewModal = document.getElementById('reviewFeedbackModal');
    if (e.target === reviewModal) {
        closeReviewModal();
    }
});
</script>

@endsection
