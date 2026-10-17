<!-- Pearlescent Holographic Glass Sidebar Navigation (~19-20% Desktop Width) -->
<aside class="sidebar" id="mainSidebar">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-wrapper">
            <div class="brand-icon-planet">
                <img src="{{ asset('assets/images/apple-touch-icon.png') }}?v={{ time() }}" alt="Doxa Infotech">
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
                @if($user && (empty($group['permission']) || $user->hasPermission($group['permission'])))
                    @php
                        $isItemActive = !empty($group['pattern']) && request()->routeIs($group['pattern']);
                        $routeUrl = Route::has($group['route']) ? route($group['route']) : '#';
                    @endphp
                    <a href="{{ $routeUrl }}" class="nav-item-top {{ $isItemActive ? 'active' : '' }}" title="{{ $group['title'] }}">
                        <i class="{{ $group['icon'] }}"></i>
                        <span>{{ $group['title'] }}</span>
                    </a>
                @endif
            @else
                {{-- Collapsible Group with Permission Checks --}}
                @php
                    $visibleItems = [];
                    $isGroupActive = false;

                    if ($user) {
                        foreach ($group['items'] ?? [] as $item) {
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
                                        if ($item['route'] === 'admin.projects.index' && request()->filled('type')) {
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
                        <button type="button" class="nav-section-header" aria-expanded="{{ $isGroupActive ? 'true' : 'false' }}">
                            <span style="display: flex; align-items: center; gap: 8px;">
                                <i class="{{ $group['icon'] }}" style="font-size: 12px; width: 14px; opacity: 0.85;"></i>
                                <span>{{ $group['title'] }}</span>
                            </span>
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
                                    <a href="{{ $url }}" class="nav-menu-item {{ $item['is_active'] ? 'active' : '' }}" title="{{ $item['title'] }}" style="display: flex; align-items: center; justify-content: space-between;">
                                        <span style="display: flex; align-items: center; gap: 10px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <i class="{{ $item['icon'] }}" style="font-size: 12px; width: 14px;"></i>
                                            <span>{{ $item['title'] }}</span>
                                        </span>
                                        @if(!empty($item['badge']))
                                            <span style="font-size: 8.5px; font-weight: 800; background: linear-gradient(135deg, #4F46E5, #06B6D4); color: #fff; padding: 2px 6px; border-radius: 9999px; letter-spacing: 0.5px;">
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
