<!-- Pearlescent Holographic Glass Sidebar Navigation (~19-20% Desktop Width) -->
<aside class="sidebar" id="mainSidebar">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-wrapper">
            <div class="brand-icon-planet">
                <img src="{{ asset('assets/images/apple-touch-icon.png') }}?v=2.2.0" alt="Doxa Infotech">
            </div>
            <div>
                <div class="brand-name">DOXA OS</div>
                <div class="brand-tagline">INFOTECH PVT LTD</div>
            </div>
        </a>
    </div>

    @php
        $user = Auth::user();
        $sidebarGroups = config('admin_sidebar.groups', []);
    @endphp

    <nav class="sidebar-nav" id="sidebarNav">
        @foreach($sidebarGroups as $group)
            @if(!empty($group['is_standalone']))
                {{-- Standalone Top-Level Menu (e.g. Dashboard) --}}
                @php
                    $isAllowed = true;
                    if (!empty($group['super_admin_only']) && !$user->isSuperAdmin()) {
                        $isAllowed = false;
                    }
                    if ($isAllowed && !empty($group['head_only']) && !$user->isTeamHead() && !$user->isSuperAdmin()) {
                        $isAllowed = false;
                    }
                    if ($isAllowed && !empty($group['head_roles']) && !$user->isSuperAdmin()) {
                        $matchesRole = false;
                        foreach ($group['head_roles'] as $hr) {
                            if ($user->hasRole($hr) || $user->role === $hr || str_replace('_', '-', $user->role) === $hr) {
                                $matchesRole = true;
                                break;
                            }
                        }
                        if (!$matchesRole) {
                            $isAllowed = false;
                        }
                    }
                    if ($isAllowed && !empty($group['permission']) && !$user->hasPermission($group['permission'])) {
                        $isAllowed = false;
                    }
                @endphp
                @if($user && $isAllowed)
                    @php
                        $isItemActive = !empty($group['pattern']) && request()->routeIs($group['pattern']);
                        $routeUrl = Route::has($group['route']) ? route($group['route']) : '#';
                    @endphp
                    <a href="{{ $routeUrl }}" class="nav-item-top {{ $isItemActive ? 'active' : '' }}" title="{{ $group['title'] }}">
                        <i class="{{ $group['icon'] }} nav-icon"></i>
                        <span class="nav-label">{{ $group['title'] }}</span>
                        @if($group['id'] === 'office_feedback' && $user->canManageOfficeFeedback() && $user->pendingOfficeFeedbacksCount() > 0)
                            <span class="nav-badge nav-badge-danger">
                                {{ $user->pendingOfficeFeedbacksCount() > 99 ? '99+' : $user->pendingOfficeFeedbacksCount() }}
                            </span>
                        @elseif(!empty($group['badge']))
                            <span class="nav-badge nav-badge-gradient">
                                {{ $group['badge'] }}
                            </span>
                        @endif
                    </a>
                @endif
            @else
                {{-- Collapsible Group with Permission Checks --}}
                @php
                    $visibleItems = [];
                    $isGroupActive = false;

                    if ($user) {
                        // Strict Zero-Trust: Super Admin only groups
                        if (!empty($group['super_admin_only']) && !$user->isSuperAdmin()) {
                            continue;
                        }

                        // Strict Zero-Trust: Head only groups (e.g. Reports, Organization)
                        if (!empty($group['head_only']) && !$user->isTeamHead() && !$user->isSuperAdmin()) {
                            continue;
                        }

                        // Strict Zero-Trust: Enforce parent group permission if specified
                        if (!empty($group['permission']) && !$user->hasPermission($group['permission'])) {
                            continue;
                        }

                        foreach ($group['items'] ?? [] as $item) {
                            if (!empty($item['super_admin_only']) && !$user->isSuperAdmin()) {
                                continue;
                            }
                            if (!empty($item['head_only']) && !$user->isTeamHead() && !$user->isSuperAdmin()) {
                                continue;
                            }
                            if (!empty($item['head_roles']) && !$user->isSuperAdmin()) {
                                $matchesRole = false;
                                foreach ($item['head_roles'] as $hr) {
                                    if ($user->hasRole($hr) || $user->role === $hr || str_replace('_', '-', $user->role) === $hr) {
                                        $matchesRole = true;
                                        break;
                                    }
                                }
                                if (!$matchesRole) {
                                    continue;
                                }
                            }

                            if (empty($item['permission']) || $user->hasPermission($item['permission'])) {
                                $isActive = !empty($item['pattern']) && request()->routeIs($item['pattern']);
                                if ($isActive) {
                                    if (!empty($item['params'])) {
                                        foreach ($item['params'] as $pKey => $pVal) {
                                            if (request()->query($pKey) !== (string)$pVal) {
                                                $isActive = false;
                                                break;
                                            }
                                        }
                                    } else {
                                        if ($item['route'] === 'admin.staff.index' && request()->query('type') === 'intern') {
                                            $isActive = false;
                                        }
                                    }
                                }
                                if ($isActive) {
                                    $isGroupActive = true;
                                }
                                $visibleItems[] = array_merge($item, ['is_active' => $isActive]);
                            }
                        }
                    }
                @endphp

                @if(count($visibleItems) > 0)
                    <div class="nav-section-group {{ $isGroupActive ? 'open has-active-child' : '' }}" data-nav-group="{{ $group['id'] }}">
                        <button type="button" class="nav-section-header" aria-expanded="{{ $isGroupActive ? 'true' : 'false' }}" title="{{ $group['title'] }}">
                            <i class="{{ $group['icon'] }} nav-icon nav-group-icon"></i>
                            <span class="nav-label">{{ $group['title'] }}</span>
                            <i class="fa-solid fa-chevron-down nav-section-chevron"></i>
                        </button>
                        <div class="nav-section-body">
                            <div class="nav-section-content">
                                @foreach($visibleItems as $item)
                                    @php
                                        $url = '#';
                                        if (Route::has($item['route'])) {
                                            $url = route($item['route'], $item['params'] ?? []);
                                        }
                                    @endphp
                                    <a href="{{ $url }}" class="nav-menu-item {{ $item['is_active'] ? 'active' : '' }}" title="{{ $item['title'] }}">
                                        <i class="{{ $item['icon'] }} nav-icon nav-sub-icon"></i>
                                        <span class="nav-label">{{ $item['title'] }}</span>
                                        @if(!empty($item['badge']))
                                            <span class="nav-badge nav-badge-gradient">
                                                {{ $item['badge'] }}
                                            </span>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        @endforeach
    </nav>

    @if($user && $user->hasPermission('support.view'))
    <!-- Need Help? Support Card -->
    <div class="sidebar-help-card" style="margin: 16px 14px; padding: 16px; background: linear-gradient(135deg, rgba(238, 242, 255, 0.7), rgba(245, 243, 255, 0.7)); border: 1px solid rgba(224, 231, 255, 0.8); border-radius: 12px;">
        <h4 style="margin: 0 0 4px 0; font-size: 13px; font-weight: 700; color: #1E293B; font-family: 'Plus Jakarta Sans', sans-serif;">Need Help?</h4>
        <p style="margin: 0 0 12px 0; font-size: 11.5px; color: #64748B; line-height: 1.4;">Contact our support team for quick assistance.</p>
        <a href="{{ Route::has('admin.tickets.index') ? route('admin.tickets.index') : '#' }}" style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: 8px 12px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 12px; font-weight: 700; color: #4338CA; text-decoration: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
            <i class="fa-solid fa-headset"></i> Contact Support
        </a>
    </div>
    @endif

    <!-- Subtle Sacred Wireframe Watermark at Bottom -->
    <div class="sidebar-watermark-art">
        <svg viewBox="0 0 200 120" width="100%" height="70" style="opacity: 0.35;">
            <polygon points="100,10 180,90 20,90" fill="none" stroke="#8B5CF6" stroke-width="1"/>
            <polygon points="100,90 180,20 20,20" fill="none" stroke="#00D2FF" stroke-width="1"/>
            <circle cx="100" cy="55" r="45" fill="none" stroke="#EC4899" stroke-width="1" stroke-dasharray="3,3"/>
            <circle cx="100" cy="55" r="25" fill="none" stroke="#6366F1" stroke-width="1"/>
        </svg>
    </div>
</aside>
<script>
    (function () {
        var sb = document.getElementById('mainSidebar');
        if (sb) {
            var savedScroll = sessionStorage.getItem('doxa-sidebar-scroll');
            if (savedScroll !== null) {
                sb.scrollTop = parseInt(savedScroll, 10) || 0;
            }
        }
    })();
</script>
