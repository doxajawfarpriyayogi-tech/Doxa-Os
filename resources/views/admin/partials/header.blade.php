<!-- Modern Crisp Glass Topbar / Header -->
<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="topbar-hamburger-btn" id="topbarHamburgerBtn" title="Toggle Navigation Menu">
            <i class="fa-solid fa-bars"></i>
        </button>
    </div>

    <div class="topbar-actions">
        <div class="user-profile-meta">
            <div>
                <div class="user-name-text">{{ Auth::user()->name }}</div>
                <div class="user-role-badge">
                    @if(Auth::user()->isSuperAdmin())
                        👑 Super Admin
                    @elseif(Auth::user()->isTeamHead())
                        👔 {{ ucwords(str_replace(['_', '-'], ' ', Auth::user()->role)) }}
                    @elseif(Auth::user()->isStaff())
                        💼 {{ ucwords(str_replace(['_', '-'], ' ', Auth::user()->role)) }}
                    @elseif(Auth::user()->isIntern())
                        🎓 Intern
                    @else
                        {{ ucwords(str_replace(['_', '-'], ' ', Auth::user()->role)) }}
                    @endif
                </div>
            </div>
            <div class="user-avatar-orb" title="{{ Auth::user()->name }}">
                <div class="user-avatar-orb-inner">
                    <img src="{{ asset('assets/images/apple-touch-icon.png') }}?v={{ time() }}" alt="User Avatar">
                </div>
            </div>
        </div>

        <!-- 💻 Desktop & Mobile PWA 1-Click Install Button -->
        <button type="button" class="btn-pwa-install" id="topbarInstallBtn" onclick="triggerPWAInstall()" title="Install DOXA OS as Desktop Application">
            <i class="fa-solid fa-laptop-code" id="topbarInstallIcon"></i>
            <span id="topbarInstallLabel">Desktop App</span>
        </button>

        <!-- ⚡ 1-Click Smart Cache Clear -->
        @if(Auth::user()->isSuperAdmin())
        <button type="button" class="theme-toggle-btn" id="topbarCacheBtn" onclick="doxaHeaderClearCache()" title="⚡ Smart Cache Clear (Instant Purge)" style="color: #818CF8; border-color: rgba(99, 102, 241, 0.3);">
            <i class="fa-solid fa-bolt" id="topbarCacheIcon"></i>
        </button>
        @endif

        <!-- 🌙 / ☀️ Dark / Light Mode Toggle -->
        <button type="button" class="theme-toggle-btn" id="themeToggleBtn" onclick="doxaToggleTheme()" title="Toggle Dark / Light Mode">
            <i class="fa-solid fa-moon" id="themeToggleIcon"></i>
        </button>

        <!-- Notification Bell with count -->
        <div class="notification-bell-btn" title="Notifications">
            <i class="fa-regular fa-bell"></i>
            <span class="notification-counter">3</span>
        </div>
        
        <!-- Logout Button -->
        <form method="POST" action="{{ route('admin.logout') }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn-glass-pill" style="padding: 6px 14px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;" title="End Session">
                <i class="fa-solid fa-arrow-right-from-bracket" style="color: #EF4444;"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</header>

<script>
function doxaHeaderClearCache() {
    var icon = document.getElementById('topbarCacheIcon');
    if (icon) icon.className = 'fa-solid fa-spinner fa-spin';

    fetch('{{ route('admin.smart-cache.clear') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ cache_type: 'all' })
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (icon) icon.className = 'fa-solid fa-bolt';
        if (window.showToast) {
            window.showToast(data.message || '⚡ Smart Cache Cleared!', 'success', 3000);
        } else {
            alert(data.message);
        }
    })
    .catch(function(err) {
        if (icon) icon.className = 'fa-solid fa-bolt';
        if (window.showToast) {
            window.showToast('Cache Purge Error: ' + err.message, 'error', 4000);
        }
    });
}
</script>

<script>
function doxaToggleTheme() {
    var html = document.documentElement;
    var current = html.getAttribute('data-theme') || 'light';
    var next = current === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    localStorage.setItem('doxa-theme', next);
    updateThemeIcon(next);
}

function updateThemeIcon(theme) {
    var icon = document.getElementById('themeToggleIcon');
    if (!icon) return;
    if (theme === 'dark') {
        icon.className = 'fa-solid fa-sun';
    } else {
        icon.className = 'fa-solid fa-moon';
    }
}

// Set correct icon on page load
(function() {
    var theme = localStorage.getItem('doxa-theme') || 'light';
    updateThemeIcon(theme);
})();
</script>

