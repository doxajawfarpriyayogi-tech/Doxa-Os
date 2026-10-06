@php
    $isWorker = in_array(Auth::user()->role ?? '', ['staff', 'intern']) || (method_exists(Auth::user(), 'isStaff') && Auth::user()->isStaff()) || (method_exists(Auth::user(), 'isIntern') && Auth::user()->isIntern());
@endphp
<!-- Floating Native-Feel Mobile Bottom Navigation Dock -->
<nav class="mobile-bottom-nav" id="mobileBottomNav" aria-label="Mobile Navigation">
    <!-- 1. Dashboard -->
    <a href="{{ route('admin.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
    </a>

    <!-- 2. Leads / Tasks -->
    @if($isWorker)
    <a href="{{ route('admin.staff.worklog.create') }}" class="mobile-nav-item {{ request()->routeIs('admin.staff.worklog*') ? 'active' : '' }}">
        <i class="fa-solid fa-file-pen"></i>
        <span>Worklog</span>
    </a>
    @else
    <a href="{{ route('admin.leads.index') }}" class="mobile-nav-item {{ request()->routeIs('admin.leads*') ? 'active' : '' }}">
        <i class="fa-solid fa-users-viewfinder"></i>
        <span>Leads</span>
    </a>
    @endif

    <!-- 3. Center Highlight Action (Quick Action / Dialer) -->
    <button type="button" class="mobile-nav-item highlight-nav" onclick="triggerMobileCenterAction()" title="Quick Action">
        <div class="highlight-orb">
            @if($isWorker)
                <i class="fa-solid fa-plus"></i>
            @else
                <i class="fa-solid fa-phone"></i>
            @endif
        </div>
        <span style="font-size: 9.5px; margin-top: 1px;">
            @if($isWorker) Add @else Call @endif
        </span>
    </button>

    <!-- 4. Reminders / Follow-ups -->
    <a href="{{ route('admin.reminders.index') }}" class="mobile-nav-item {{ request()->routeIs('admin.reminders*') ? 'active' : '' }}">
        <i class="fa-regular fa-bell"></i>
        <span>Alerts</span>
    </a>

    <!-- 5. Hamburger Menu Toggle (Opens Full Sidebar Drawer From Bottom Thumb) -->
    <button type="button" class="mobile-nav-item" onclick="toggleMobileSidebar()" title="Navigation Menu">
        <i class="fa-solid fa-bars"></i>
        <span>Menu</span>
    </button>
</nav>

<script>
function toggleMobileSidebar() {
    const btn = document.getElementById('topbarHamburgerBtn');
    if (btn) {
        btn.click();
    } else {
        const sidebar = document.querySelector('.sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        if (sidebar) sidebar.classList.toggle('mobile-open');
        if (backdrop) backdrop.classList.toggle('active');
    }
}

function triggerMobileCenterAction() {
    @if($isWorker)
        window.location.href = "{{ route('admin.staff.worklog.create') }}";
    @else
        if (typeof openDialerModal === 'function') {
            openDialerModal();
        } else {
            const dialerBtn = document.querySelector('[onclick*="openDialerModal"]');
            if (dialerBtn) dialerBtn.click();
            else window.location.href = "{{ route('admin.telecalling.index') }}";
        }
    @endif
}
</script>
