<!-- Modern Crisp Glass Topbar / Header -->
<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="topbar-hamburger-btn" id="topbarHamburgerBtn" title="Toggle Navigation Menu">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="topbar-v-divider"></div>

        <!-- 🚀 Super Admin & Executive Quick-Access Action Shortcuts -->
        <nav class="topbar-quick-dock" aria-label="Quick Access Shortcuts">
            <a href="{{ route('admin.dashboard') }}" class="topbar-quick-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" title="Executive Dashboard">
                <span class="quick-icon-box q-icon-dash">
                    <i class="fa-solid fa-gauge-high"></i>
                </span>
                <span class="quick-label">Dashboard</span>
            </a>

            @php
                $u = Auth::user();
                $isSuper = $u && $u->isSuperAdmin();
                $isHead = $u && $u->isTeamHead();
                $userRoleStr = strtolower((string)($u->role ?? ''));
                $userTeamSlugs = $u && $u->relationLoaded('roles') ? $u->roles->pluck('slug')->toArray() : ($u ? $u->roles()->pluck('roles.slug')->toArray() : []);

                $isAccounts = str_contains($userRoleStr, 'account') || collect($userTeamSlugs)->contains(fn($s) => str_starts_with($s, 'accounts'));
                $isDev = str_contains($userRoleStr, 'backend') || str_contains($userRoleStr, 'frontend') || str_contains($userRoleStr, 'dev') || collect($userTeamSlugs)->contains(fn($s) => str_starts_with($s, 'developer'));
                $isQA = str_contains($userRoleStr, 'test') || collect($userTeamSlugs)->contains(fn($s) => str_starts_with($s, 'testing'));
                $isTelecalling = str_contains($userRoleStr, 'telecall') || collect($userTeamSlugs)->contains(fn($s) => str_starts_with($s, 'telecalling'));
                $isMarketing = str_contains($userRoleStr, 'market') || collect($userTeamSlugs)->contains(fn($s) => str_starts_with($s, 'digital-marketing'));
                $isSales = str_contains($userRoleStr, 'sales') || collect($userTeamSlugs)->contains(fn($s) => str_starts_with($s, 'product-sales'));
                $isSupport = str_contains($userRoleStr, 'support') || collect($userTeamSlugs)->contains(fn($s) => str_starts_with($s, 'support'));

                $canManageFeedback = $u && $u->canManageOfficeFeedback();
                $pendingFeedbackCount = $canManageFeedback ? $u->pendingOfficeFeedbacksCount() : 0;
            @endphp

            @if($isSuper || ($isAccounts && $u->hasPermission('invoice.view')))
            <a href="{{ route('admin.invoices.index') }}" class="topbar-quick-item {{ request()->routeIs('admin.invoices.*') ? 'active' : '' }}" title="Accounts & Invoices">
                <span class="quick-icon-box q-icon-finance">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </span>
                <span class="quick-label">Invoices</span>
            </a>
            @endif

            @if($isSuper || (($isDev || $isQA) && $u->hasPermission('project.view')))
            <a href="{{ route('admin.projects.index') }}" class="topbar-quick-item {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" title="Projects Hub">
                <span class="quick-icon-box q-icon-projects">
                    <i class="fa-solid fa-diagram-project"></i>
                </span>
                <span class="quick-label">Projects</span>
            </a>
            @endif

            @if($isSuper || (($isTelecalling || $isMarketing) && $u->hasPermission('lead.view')))
            <a href="{{ route('admin.leads.index') }}" class="topbar-quick-item {{ request()->routeIs('admin.leads.*') ? 'active' : '' }}" title="Leads & Sales CRM">
                <span class="quick-icon-box q-icon-leads">
                    <i class="fa-solid fa-users-viewfinder"></i>
                </span>
                <span class="quick-label">Leads</span>
            </a>
            @endif

            @if(!$isSuper && ($isQA || $isDev) && $u->hasPermission('testing.view'))
            <a href="{{ route('admin.bugs.index') }}" class="topbar-quick-item {{ request()->routeIs('admin.bugs.*') ? 'active' : '' }}" title="Bug Tracker & Defect Management">
                <span class="quick-icon-box q-icon-bugs">
                    <i class="fa-solid fa-bug"></i>
                </span>
                <span class="quick-label">Bugs</span>
            </a>
            @endif

            @if(!$isSuper && $isSupport && $u->hasPermission('support.view'))
            <a href="{{ route('admin.tickets.index') }}" class="topbar-quick-item {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}" title="Client Support Tickets">
                <span class="quick-icon-box q-icon-support">
                    <i class="fa-solid fa-ticket-simple"></i>
                </span>
                <span class="quick-label">Tickets</span>
            </a>
            @endif

            @if(!$isSuper && $isSales && $u->hasPermission('client.view'))
            <a href="{{ route('admin.quotations.index') }}" class="topbar-quick-item {{ request()->routeIs('admin.quotations.*') ? 'active' : '' }}" title="Quotations & Sales Orders">
                <span class="quick-icon-box q-icon-sales">
                    <i class="fa-solid fa-building-user"></i>
                </span>
                <span class="quick-label">Sales</span>
            </a>
            @endif

            @if($isSuper || $isHead)
            <a href="{{ route('admin.tasks.approvals') }}" class="topbar-quick-item {{ request()->routeIs('admin.tasks.*') ? 'active' : '' }}" title="Daily Task Approvals">
                <span class="quick-icon-box q-icon-tasks">
                    <i class="fa-solid fa-list-check"></i>
                </span>
                <span class="quick-label">Approvals</span>
            </a>
            @endif

            @if(!$isSuper && (($isAccounts || $isSupport) && $isHead && $u->hasPermission('renewal.view')))
            <a href="{{ route('admin.renewals.index') }}" class="topbar-quick-item {{ request()->routeIs('admin.renewals.*') ? 'active' : '' }}" title="Domain & Asset Renewals">
                <span class="quick-icon-box q-icon-renewals">
                    <i class="fa-solid fa-arrows-rotate"></i>
                </span>
                <span class="quick-label">Renewals</span>
            </a>
            @endif

            @if(!$isSuper && ($isHead && $u->hasPermission('staff.view')))
            <a href="{{ route('admin.staff.index') }}" class="topbar-quick-item {{ request()->routeIs('admin.staff.*') ? 'active' : '' }}" title="Staff Directory & Attendance">
                <span class="quick-icon-box q-icon-staff">
                    <i class="fa-solid fa-users-gear"></i>
                </span>
                <span class="quick-label">Staff</span>
            </a>
            @endif

            <!-- 💬 Team Chat Quick Link -->
            @php
                $userUnreadChat = Auth::user() ? Auth::user()->unreadChatMessagesCount() : 0;
            @endphp
            <a href="{{ route('admin.chat.index') }}" class="topbar-quick-item {{ request()->routeIs('admin.chat.*') ? 'active' : '' }}" title="Team Chat & Direct Messaging" style="position: relative;">
                <span class="quick-icon-box q-icon-chat" style="position: relative;">
                    <i class="fa-solid fa-comments"></i>
                    <span class="chat-topbar-unread-badge" id="topbarChatUnreadBadge" style="{{ $userUnreadChat > 0 ? '' : 'display: none;' }} position: absolute; top: -4px; right: -6px; background: #EF4444; color: #FFFFFF; font-size: 9px; font-weight: 800; border-radius: 9999px; padding: 1px 5px; min-width: 15px; line-height: 1.2; text-align: center; border: 2px solid #FFFFFF;">
                        {{ $userUnreadChat > 99 ? '99+' : $userUnreadChat }}
                    </span>
                </span>
                <span class="quick-label">Chat</span>
            </a>

            <!-- 📋 Daily Work Report Quick Link (Staff & Interns) -->
            @if(!$isSuper)
            <a href="{{ route('admin.staff.worklog.create') }}" class="topbar-quick-item {{ request()->routeIs('admin.staff.worklog.*') ? 'active' : '' }}" title="Daily Work Report Submission">
                <span class="quick-icon-box q-icon-report">
                    <i class="fa-solid fa-business-time"></i>
                </span>
                <span class="quick-label">Daily Report</span>
            </a>
            @endif

            <!-- 💬 Office Feedback Quick Link -->
            <a href="{{ route('admin.office-feedback.index') }}" class="topbar-quick-item {{ request()->routeIs('admin.office-feedback.*') ? 'active' : '' }}" title="{{ $canManageFeedback ? 'Manage Office Feedbacks & Suggestions' : 'Submit Office Feedback & Workplace Suggestions' }}" style="position: relative;">
                <span class="quick-icon-box q-icon-feedback" style="position: relative;">
                    <i class="fa-solid fa-comment-dots"></i>
                    @if($pendingFeedbackCount > 0)
                    <span style="position: absolute; top: -4px; right: -6px; background: #EF4444; color: #FFFFFF; font-size: 9px; font-weight: 800; border-radius: 9999px; padding: 1px 5px; min-width: 15px; line-height: 1.2; text-align: center; border: 2px solid #FFFFFF;">
                        {{ $pendingFeedbackCount > 99 ? '99+' : $pendingFeedbackCount }}
                    </span>
                    @endif
                </span>
                <span class="quick-label">Feedback</span>
            </a>
        </nav>
    </div>

    <!-- 🔍 Universal Omni-Live Instant Search Engine -->
    <div class="topbar-omni-search-wrap" id="topbarOmniSearchWrap" data-search-url="{{ route('admin.global.search') }}">
        <div class="topbar-search-box">
            <i class="fa-solid fa-magnifying-glass search-leading-icon"></i>
            <input type="text" id="globalOmniSearchInput" class="global-search-input" placeholder="Search anything..." autocomplete="off" spellcheck="false">
            <span class="search-kbd-shortcut">/</span>
            <i class="fa-solid fa-spinner fa-spin search-spinner" id="globalSearchSpinner" style="display: none;"></i>
            <button type="button" class="search-clear-btn" id="globalSearchClearBtn" style="display: none;" title="Clear search">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="global-search-dropdown" id="globalSearchDropdown" style="display: none;">
            <div id="globalSearchDropdownInner"></div>
        </div>
    </div>

    <div class="topbar-actions">
        <!-- 💻 Desktop & Mobile PWA 1-Click Install Button -->
        <button type="button" class="btn-pwa-install" id="topbarInstallBtn" onclick="triggerPWAInstall()" title="Install DOXA OS as Desktop Application">
            <i class="fa-solid fa-laptop-code" id="topbarInstallIcon"></i>
            <span id="topbarInstallLabel">Desktop App</span>
        </button>

        <!-- 👤 User Profile Dropdown Pill -->
        <div class="profile-dropdown-wrapper" id="profileDropdownWrapper">
            <button type="button" class="profile-trigger-pill" id="profileTriggerBtn" onclick="doxaToggleProfileMenu(event)" aria-haspopup="true" aria-expanded="false" title="Account & Preferences">
                <div class="user-avatar-orb" title="{{ Auth::user()->name }}">
                    <div class="user-avatar-orb-inner">
                        <img src="{{ asset('assets/images/apple-touch-icon.png') }}?v={{ time() }}" alt="{{ Auth::user()->name }}" id="topbarAvatarImg">
                    </div>
                </div>
                <div class="user-profile-meta-text">
                    <div class="user-name-text" id="topbarUserNameDisplay">{{ Auth::user()->name }}</div>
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
                <i class="fa-solid fa-chevron-down profile-chevron-icon" id="profileChevronIcon"></i>
            </button>

            <!-- Dropdown Menu Card -->
            <div class="profile-dropdown-menu" id="profileDropdownMenu">
                <!-- User Profile Header -->
                <div class="profile-menu-header">
                    <div class="user-avatar-orb orb-menu-lg">
                        <div class="user-avatar-orb-inner">
                            <img src="{{ asset('assets/images/apple-touch-icon.png') }}?v={{ time() }}" alt="{{ Auth::user()->name }}">
                        </div>
                    </div>
                    <div class="profile-header-info">
                        <div class="profile-header-name" id="menuHeaderName">{{ Auth::user()->name }}</div>
                        <div class="profile-header-email" id="menuHeaderEmail">{{ Auth::user()->email }}</div>
                        <div class="profile-header-badge">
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
                </div>

                <div class="profile-menu-divider"></div>

                <!-- Action Items List -->
                <div class="profile-menu-items">
                    <!-- 1. Edit Profile Modal Trigger -->
                    <button type="button" class="profile-menu-row" onclick="doxaOpenEditProfileModal()">
                        <div class="profile-menu-row-icon icon-profile">
                            <i class="fa-solid fa-user-pen"></i>
                        </div>
                        <div class="profile-menu-row-content">
                            <div class="profile-row-title">Edit Profile</div>
                            <div class="profile-row-sub">Update info, email & password</div>
                        </div>
                        <i class="fa-solid fa-chevron-right profile-row-arrow"></i>
                    </button>

                    <!-- 2. Dark Mode Toggle Row -->
                    <div class="profile-menu-row theme-toggle-row" onclick="doxaToggleTheme()">
                        <div class="profile-menu-row-icon icon-theme" id="dropdownThemeIconContainer">
                            <i class="fa-solid fa-moon" id="dropdownThemeIcon"></i>
                        </div>
                        <div class="profile-menu-row-content">
                            <div class="profile-row-title">Dark Mode</div>
                            <div class="profile-row-sub" id="dropdownThemeStatus">Light Mode Active</div>
                        </div>
                        <div class="profile-theme-switch-wrapper" onclick="event.stopPropagation()">
                            <label class="profile-ios-switch">
                                <input type="checkbox" id="profileThemeCheckbox" onchange="doxaToggleTheme()">
                                <span class="profile-ios-slider"></span>
                            </label>
                        </div>
                    </div>

                    <!-- 3. Smart Cache Purge (Super Admin) -->
                    @if(Auth::user()->isSuperAdmin())
                    <button type="button" class="profile-menu-row" onclick="doxaHeaderClearCache()">
                        <div class="profile-menu-row-icon icon-cache">
                            <i class="fa-solid fa-bolt" id="topbarCacheIcon"></i>
                        </div>
                        <div class="profile-menu-row-content">
                            <div class="profile-row-title">Purge Cache</div>
                            <div class="profile-row-sub">Instant system cache clear</div>
                        </div>
                        <i class="fa-solid fa-rotate profile-row-arrow"></i>
                    </button>
                    @endif

                    <!-- 4. Notifications / Reminders Link -->
                    @php
                        $userUnreadNotifCount = Auth::user() ? Auth::user()->unreadNotificationsCount() : 0;
                    @endphp
                    <a href="{{ route('admin.notifications.index') }}" class="profile-menu-row">
                        <div class="profile-menu-row-icon icon-bell">
                            <i class="fa-regular fa-bell"></i>
                        </div>
                        <div class="profile-menu-row-content">
                            <div class="profile-row-title">Notifications</div>
                            <div class="profile-row-sub">System alerts & reminders</div>
                        </div>
                        <span class="profile-notif-badge" id="profileNotifBadge" data-count="{{ $userUnreadNotifCount }}" style="{{ $userUnreadNotifCount > 0 ? '' : 'display: none;' }}">
                            {{ $userUnreadNotifCount > 99 ? '99+' : $userUnreadNotifCount }}
                        </span>
                        <i class="fa-solid fa-chevron-right profile-row-arrow"></i>
                    </a>

                    <!-- 5. Team Chat / Messages Link -->
                    <a href="{{ route('admin.chat.index') }}" class="profile-menu-row">
                        <div class="profile-menu-row-icon" style="background: rgba(79, 70, 229, 0.1); color: #4F46E5;">
                            <i class="fa-solid fa-comments"></i>
                        </div>
                        <div class="profile-menu-row-content">
                            <div class="profile-row-title">Team Chat</div>
                            <div class="profile-row-sub">Direct messaging &amp; channels</div>
                        </div>
                        <span class="profile-notif-badge" id="profileChatBadge" style="{{ $userUnreadChat > 0 ? '' : 'display: none;' }}; background: #4F46E5;">
                            {{ $userUnreadChat > 99 ? '99+' : $userUnreadChat }}
                        </span>
                    </a>

                    <!-- 6. Daily Report Submission -->
                    <a href="{{ route('admin.staff.worklog.create') }}" class="profile-menu-row">
                        <div class="profile-menu-row-icon" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                            <i class="fa-solid fa-business-time"></i>
                        </div>
                        <div class="profile-menu-row-content">
                            <div class="profile-row-title">Daily Work Report</div>
                            <div class="profile-row-sub">Submit today's task report</div>
                        </div>
                        <i class="fa-solid fa-chevron-right profile-row-arrow"></i>
                    </a>

                    <!-- 7. Office Feedback & Suggestions -->
                    <a href="{{ route('admin.office-feedback.index') }}" class="profile-menu-row">
                        <div class="profile-menu-row-icon" style="background: rgba(236, 72, 153, 0.12); color: #DB2777;">
                            <i class="fa-solid fa-comment-dots"></i>
                        </div>
                        <div class="profile-menu-row-content">
                            <div class="profile-row-title">{{ $canManageFeedback ? 'Office Feedbacks' : 'Office Feedback' }}</div>
                            <div class="profile-row-sub">{{ $canManageFeedback ? 'Manage workplace feedback & requests' : 'Suggestions & facility feedback' }}</div>
                        </div>
                        @if($pendingFeedbackCount > 0)
                            <span class="profile-notif-badge" style="background: #EF4444; color: #FFF;">
                                {{ $pendingFeedbackCount > 99 ? '99+' : $pendingFeedbackCount }}
                            </span>
                        @else
                            <i class="fa-solid fa-chevron-right profile-row-arrow"></i>
                        @endif
                    </a>
                </div>

                <div class="profile-menu-divider"></div>

                <!-- 5. Logout Footer -->
                <div class="profile-menu-footer">
                    <form method="POST" action="{{ route('admin.logout') }}" style="width: 100%; margin: 0;">
                        @csrf
                        <button type="submit" class="profile-logout-submit" title="End Session">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            <span>Logout / Sign Out</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Modern Edit Profile Glass Modal -->
<div class="edit-profile-modal-overlay" id="editProfileModal" style="display: none;" onclick="doxaCloseModalOnBackdrop(event)">
    <div class="edit-profile-modal-card" onclick="event.stopPropagation()">
        <!-- Modal Header -->
        <div class="modal-card-header">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div class="modal-header-icon">
                    <i class="fa-solid fa-user-gear"></i>
                </div>
                <div>
                    <h3 class="modal-card-title">Edit Profile</h3>
                    <p class="modal-card-subtitle">Manage personal information and account security</p>
                </div>
            </div>
            <button type="button" class="modal-close-button" onclick="doxaCloseEditProfileModal()" title="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Form Body -->
        <form id="editProfileForm" onsubmit="doxaSubmitProfileForm(event)">
            @csrf
            <div class="modal-card-body">
                <div id="profileFormAlert" class="modal-form-alert" style="display: none;"></div>

                <div class="form-grid-2">
                    <div class="form-group-item">
                        <label class="form-label-bold">Full Name <span style="color: #EF4444;">*</span></label>
                        <div class="input-with-icon">
                            <i class="fa-regular fa-user"></i>
                            <input type="text" name="name" id="profileInputName" class="form-input-styled" value="{{ Auth::user()->name }}" required>
                        </div>
                    </div>
                    <div class="form-group-item">
                        <label class="form-label-bold">Phone Number <span style="color: #EF4444;">*</span></label>
                        <div class="input-with-icon">
                            <i class="fa-solid fa-phone"></i>
                            <input type="text" name="phone" id="profileInputPhone" class="form-input-styled" value="{{ Auth::user()->phone }}" required>
                        </div>
                    </div>
                </div>

                <div class="form-grid-2" style="margin-top: 14px;">
                    <div class="form-group-item">
                        <label class="form-label-bold">Login Email <span style="color: #EF4444;">*</span></label>
                        <div class="input-with-icon">
                            <i class="fa-regular fa-envelope"></i>
                            <input type="email" name="email" id="profileInputEmail" class="form-input-styled" value="{{ Auth::user()->email }}" required>
                        </div>
                    </div>
                    <div class="form-group-item">
                        <label class="form-label-bold">Personal Email <span style="font-weight: 400; color: #94A3B8;">(Optional)</span></label>
                        <div class="input-with-icon">
                            <i class="fa-solid fa-at"></i>
                            <input type="email" name="personal_email" id="profileInputPersonalEmail" class="form-input-styled" value="{{ Auth::user()->personal_email ?? '' }}" placeholder="secondary@example.com">
                        </div>
                    </div>
                </div>

                <!-- Password Change Box -->
                <div class="modal-security-section">
                    <div class="security-section-title">
                        <i class="fa-solid fa-shield-halved"></i>
                        <span>Change Security Password</span>
                        <span class="security-hint">(Leave blank to keep unchanged)</span>
                    </div>

                    <div style="margin-top: 12px;">
                        <label class="form-label-bold">Current Password <span style="font-weight: 400; color: #94A3B8;">(required only if changing password)</span></label>
                        <div class="input-with-icon">
                            <i class="fa-solid fa-key"></i>
                            <input type="password" name="current_password" id="profileInputCurrentPassword" class="form-input-styled" placeholder="Enter current password" style="padding-right: 38px;">
                            <button type="button" class="btn-toggle-password" onclick="doxaTogglePasswordVisibility('profileInputCurrentPassword', this)" title="Show/Hide password" tabindex="-1">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-grid-2" style="margin-top: 12px;">
                        <div class="form-group-item">
                            <label class="form-label-bold">New Password</label>
                            <div class="input-with-icon">
                                <i class="fa-solid fa-lock"></i>
                                <input type="password" name="password" id="profileInputNewPassword" class="form-input-styled" placeholder="Min 6 characters" style="padding-right: 38px;">
                                <button type="button" class="btn-toggle-password" onclick="doxaTogglePasswordVisibility('profileInputNewPassword', this)" title="Show/Hide password" tabindex="-1">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group-item">
                            <label class="form-label-bold">Confirm Password</label>
                            <div class="input-with-icon">
                                <i class="fa-solid fa-lock-open"></i>
                                <input type="password" name="password_confirmation" id="profileInputPasswordConfirm" class="form-input-styled" placeholder="Re-enter new password" style="padding-right: 38px;">
                                <button type="button" class="btn-toggle-password" onclick="doxaTogglePasswordVisibility('profileInputPasswordConfirm', this)" title="Show/Hide password" tabindex="-1">
                                    <i class="fa-regular fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="modal-card-footer">
                <button type="button" class="btn-modal-cancel" onclick="doxaCloseEditProfileModal()">Cancel</button>
                <button type="submit" class="btn-modal-save" id="profileSaveBtn">
                    <i class="fa-solid fa-check" id="profileSaveIcon"></i>
                    <span id="profileSaveText">Save Changes</span>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* ==========================================================================
   TOPBAR QUICK ACCESS DOCK (EXECUTIVE SHORTCUTS) & SEARCH BAR
   ========================================================================== */
.main-wrapper {
    min-width: 0 !important;
}

.topbar {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    height: 68px !important;
    padding: 0 14px !important;
    gap: 10px !important;
    box-sizing: border-box !important;
    width: 100% !important;
    max-width: 100% !important;
    overflow: visible !important;
    position: sticky !important;
    top: 0 !important;
    z-index: 1050 !important;
    background: rgba(255, 255, 255, 0.96) !important;
    border-bottom: 1px solid rgba(226, 232, 240, 0.85) !important;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05) !important;
}

.topbar-left {
    display: flex !important;
    align-items: center !important;
    gap: 6px !important;
    min-width: 0 !important;
    flex: 1 1 auto !important;
    overflow: hidden !important;
}

.topbar-omni-search-wrap {
    position: relative !important;
    flex: 0 1 200px !important;
    min-width: 120px !important;
    max-width: 240px !important;
    margin: 0 4px !important;
    z-index: 95 !important;
}

.topbar-search-box {
    position: relative;
    display: flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.92);
    border: 1px solid rgba(203, 213, 225, 0.85);
    border-radius: 9999px;
    padding: 0 12px;
    height: 36px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    box-sizing: border-box;
    width: 100%;
}

.topbar-search-box:focus-within {
    background: #FFFFFF;
    border-color: #6366F1;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15), 0 4px 12px rgba(99, 102, 241, 0.08);
}

.search-leading-icon {
    font-size: 13px;
    color: #94A3B8;
    margin-right: 8px;
    flex-shrink: 0;
    pointer-events: none;
    transition: color 0.2s ease;
}

.topbar-search-box:focus-within .search-leading-icon {
    color: #6366F1;
}

.global-search-input {
    width: 100%;
    border: none;
    outline: none;
    background: transparent;
    font-size: 12px;
    color: #0F172A;
    font-family: inherit;
    font-weight: 500;
}

.global-search-input::placeholder {
    color: #94A3B8;
    font-weight: 400;
}

.search-kbd-shortcut {
    font-size: 10px;
    font-weight: 700;
    color: #94A3B8;
    background: #F1F5F9;
    border: 1px solid #CBD5E1;
    border-radius: 4px;
    padding: 1px 6px;
    margin-left: 6px;
    pointer-events: none;
    flex-shrink: 0;
}

.search-clear-btn {
    background: transparent;
    border: none;
    color: #94A3B8;
    font-size: 12px;
    cursor: pointer;
    padding: 0 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color 0.2s ease;
}

.search-clear-btn:hover {
    color: #EF4444;
}

.search-spinner {
    color: #6366F1;
    font-size: 12px;
    margin-left: 6px;
}

.global-search-dropdown {
    position: absolute;
    top: calc(100% + 8px);
    left: 0;
    right: 0;
    background: #FFFFFF;
    border: 1px solid rgba(226, 232, 240, 0.95);
    border-radius: 14px;
    box-shadow: 0 20px 40px -8px rgba(15, 23, 42, 0.16);
    max-height: 420px;
    overflow-y: auto;
    z-index: 999999;
}

html[data-theme="dark"] .topbar-search-box {
    background: rgba(30, 41, 59, 0.85);
    border-color: rgba(51, 65, 85, 0.9);
}

html[data-theme="dark"] .topbar-search-box:focus-within {
    background: #1E293B;
    border-color: #818CF8;
}

html[data-theme="dark"] .global-search-input {
    color: #F8FAFC;
}

html[data-theme="dark"] .search-kbd-shortcut {
    background: #334155;
    border-color: #475569;
    color: #CBD5E1;
}

html[data-theme="dark"] .global-search-dropdown {
    background: #111827;
    border-color: #374151;
}

.topbar-actions {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    flex-shrink: 0 !important;
    margin-left: auto !important;
}

.topbar-v-divider {
    width: 1px;
    height: 22px;
    background: rgba(203, 213, 225, 0.7);
    margin: 0 3px;
    flex-shrink: 0;
}

.topbar-quick-dock {
    display: flex;
    align-items: center;
    gap: 3px;
    padding: 3px 6px;
    background: rgba(241, 245, 249, 0.85);
    border: 1px solid rgba(226, 232, 240, 0.95);
    border-radius: 9999px;
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.04);
    max-width: 100%;
    min-height: 34px;
    box-sizing: border-box;
    overflow-x: auto;
    overflow-y: hidden;
    scrollbar-width: none;
    -ms-overflow-style: none;
    scroll-behavior: smooth;
    flex: 0 1 auto !important;
    min-width: 0 !important;
}

.topbar-quick-dock::-webkit-scrollbar {
    display: none;
}

.topbar-quick-item {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2.5px 7.5px 2.5px 4px !important;
    height: 27px;
    box-sizing: border-box;
    border-radius: 9999px;
    text-decoration: none;
    color: #475569;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: -0.01em;
    font-family: inherit;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    white-space: nowrap;
    flex-shrink: 0;
    line-height: normal;
}

.topbar-quick-item:hover {
    background: #FFFFFF;
    color: #0F172A;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
    transform: translateY(-1px);
}

.topbar-quick-item.active {
    background: #FFFFFF;
    color: #4338CA;
    box-shadow: 0 3px 10px rgba(99, 102, 241, 0.18);
    border: 1px solid rgba(199, 210, 254, 0.8);
}

.quick-icon-box {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    transition: transform 0.2s ease;
    flex-shrink: 0;
}

.topbar-quick-item:hover .quick-icon-box {
    transform: scale(1.12);
}

.q-icon-dash     { background: rgba(99, 102, 241, 0.12); color: #6366F1; }
.q-icon-finance  { background: rgba(16, 185, 129, 0.14); color: #059669; }
.q-icon-projects { background: rgba(139, 92, 246, 0.14); color: #7C3AED; }
.q-icon-leads    { background: rgba(245, 158, 11, 0.14); color: #D97706; }
.q-icon-tasks    { background: rgba(6, 182, 212, 0.14);  color: #0891B2; }
.q-icon-renewals { background: rgba(244, 63, 94, 0.14);  color: #E11D48; }
.q-icon-staff    { background: rgba(59, 130, 246, 0.14); color: #2563EB; }
.q-icon-chat     { background: rgba(79, 70, 229, 0.14);  color: #4F46E5; }
.q-icon-report   { background: rgba(5, 150, 105, 0.14);  color: #059669; }
.q-icon-bugs     { background: rgba(239, 68, 68, 0.14);  color: #DC2626; }
.q-icon-support  { background: rgba(14, 165, 233, 0.14); color: #0284C7; }
.q-icon-sales    { background: rgba(249, 115, 22, 0.14); color: #EA580C; }
.q-icon-feedback { background: rgba(236, 72, 153, 0.14); color: #DB2777; }

.quick-label {
    line-height: 1;
}

/* Dark Mode support for Quick Access Dock */
html[data-theme="dark"] .topbar-v-divider {
    background: rgba(51, 65, 85, 0.7);
}

html[data-theme="dark"] .topbar-quick-dock {
    background: rgba(24, 29, 41, 0.8);
    border-color: rgba(51, 65, 85, 0.6);
    box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.3);
}

html[data-theme="dark"] .topbar-quick-item {
    color: #94A3B8;
}

html[data-theme="dark"] .topbar-quick-item:hover {
    background: #1E2433;
    color: #F1F5F9;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
}

html[data-theme="dark"] .topbar-quick-item.active {
    background: #1E2433;
    color: #818CF8;
    border-color: rgba(99, 102, 241, 0.4);
    box-shadow: 0 4px 14px rgba(99, 102, 241, 0.2);
}

/* Dynamic Quick Access Shortcut Labels */
.topbar-quick-item .quick-label {
    display: inline-block;
    white-space: nowrap;
    transition: max-width 0.25s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.2s ease, margin 0.2s ease;
}

@media (max-width: 1440px) {
    .topbar-quick-dock {
        gap: 3px;
        padding: 2.5px 5px;
        min-height: 32px;
        overflow-y: hidden;
        overflow-x: auto;
    }
    .topbar-quick-item {
        padding: 2.5px 4.5px !important;
        gap: 0;
        font-size: 11px;
        height: 26px;
    }
    .topbar-quick-item .quick-label {
        max-width: 0;
        opacity: 0;
        overflow: hidden;
        margin-left: 0;
    }
    .topbar-quick-item.active,
    .topbar-quick-item:hover {
        padding: 2.5px 7.5px 2.5px 4px !important;
        gap: 4px;
    }
    .topbar-quick-item.active .quick-label,
    .topbar-quick-item:hover .quick-label {
        max-width: 120px;
        opacity: 1;
        margin-left: 3px;
    }
    .quick-icon-box {
        width: 20px;
        height: 20px;
        font-size: 10px;
    }
    .topbar-actions {
        gap: 8px !important;
    }
    .topbar-omni-search-wrap {
        flex: 0 1 190px !important;
        min-width: 130px !important;
    }
    .btn-pwa-install {
        padding: 5px 10px !important;
        font-size: 11px !important;
    }
}

@media (max-width: 1100px) {
    .btn-pwa-install span {
        display: none !important;
    }
    .btn-pwa-install {
        padding: 5px 9px !important;
    }
    .user-role-badge {
        display: none !important;
    }
    .topbar-omni-search-wrap {
        flex: 0 1 160px !important;
        min-width: 110px !important;
    }
}

@media (max-width: 860px) {
    .topbar-quick-dock,
    .topbar-v-divider {
        display: none !important;
    }
    .topbar-omni-search-wrap {
        flex: 1 1 auto !important;
        margin: 0 6px !important;
    }
}

/* ==========================================================================
   DOXA OS - TOPBAR PROFILE DROPDOWN & MODERN MODAL COMPONENT
   ========================================================================== */
.profile-dropdown-wrapper {
    position: relative;
    display: inline-block;
    flex-shrink: 0;
}

.profile-trigger-pill {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 3px 10px 3px 4px;
    background: rgba(255, 255, 255, 0.75);
    border: 1px solid rgba(226, 232, 240, 0.9);
    border-radius: 9999px;
    cursor: pointer;
    transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    font-family: inherit;
    text-align: left;
    flex-shrink: 0;
}

.profile-trigger-pill:hover,
.profile-trigger-pill.active {
    background: #FFFFFF;
    border-color: #C7D2FE;
    transform: translateY(-1px);
    box-shadow: 0 6px 18px -2px rgba(99, 102, 241, 0.16);
}

.user-profile-meta-text {
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-width: 0;
}

.profile-chevron-icon {
    font-size: 11px;
    color: #94A3B8;
    margin-left: 2px;
    transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), color 0.2s ease;
}

.profile-trigger-pill.active .profile-chevron-icon {
    transform: rotate(180deg);
    color: #6366F1;
}

/* DROPDOWN MENU CARD */
.profile-dropdown-menu {
    position: absolute !important;
    top: calc(100% + 10px) !important;
    right: 0 !important;
    width: 300px !important;
    background: #FFFFFF !important;
    color: #0F172A !important;
    border: 1px solid rgba(226, 232, 240, 0.95) !important;
    border-radius: 18px !important;
    box-shadow: 0 20px 45px -8px rgba(15, 23, 42, 0.22), 0 0 0 1px rgba(99, 102, 241, 0.08) !important;
    z-index: 99999 !important;
    display: none;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translateY(-8px) scale(0.97);
    transition: opacity 0.18s ease, transform 0.18s ease;
    overflow: hidden !important;
}

.profile-dropdown-menu.show {
    display: block !important;
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    transform: translateY(0) scale(1) !important;
}

/* HEADER INSIDE MENU */
.profile-menu-header {
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.06) 0%, rgba(236, 72, 153, 0.04) 100%);
}

.orb-menu-lg {
    width: 44px !important;
    height: 44px !important;
    flex-shrink: 0;
}

.profile-header-info {
    min-width: 0;
    flex: 1;
}

.profile-header-name {
    font-size: 14px;
    font-weight: 700;
    color: #0F172A;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.25;
}

.profile-header-email {
    font-size: 11.5px;
    color: #64748B;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-top: 1px;
}

.profile-header-badge {
    display: inline-block;
    margin-top: 5px;
    font-size: 9.5px;
    font-weight: 700;
    color: #4F46E5;
    background: rgba(99, 102, 241, 0.1);
    padding: 2px 7px;
    border-radius: 9999px;
    letter-spacing: 0.02em;
}

.profile-menu-divider {
    height: 1px;
    background: rgba(226, 232, 240, 0.8);
    margin: 0;
}

/* MENU ROWS */
.profile-menu-items {
    padding: 8px 10px;
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.profile-menu-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 9px 12px;
    border-radius: 12px;
    background: transparent;
    border: none;
    width: 100%;
    cursor: pointer;
    text-align: left;
    text-decoration: none;
    transition: all 0.16s ease;
    font-family: inherit;
}

.profile-menu-row:hover {
    background: #F1F5F9;
}

.profile-menu-row-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
    transition: transform 0.2s ease;
}

.profile-menu-row:hover .profile-menu-row-icon {
    transform: scale(1.08);
}

.icon-profile { background: rgba(99, 102, 241, 0.12); color: #6366F1; }
.icon-theme   { background: rgba(245, 158, 11, 0.12); color: #F59E0B; }
.icon-cache   { background: rgba(16, 185, 129, 0.12); color: #10B981; }
.icon-bell    { background: rgba(239, 68, 68, 0.12);  color: #EF4444; }

.profile-menu-row-content {
    flex: 1;
    min-width: 0;
}

.profile-row-title {
    font-size: 13px;
    font-weight: 600;
    color: #1E293B;
    line-height: 1.25;
}

.profile-row-sub {
    font-size: 11px;
    color: #64748B;
    margin-top: 1px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.profile-row-arrow {
    font-size: 11px;
    color: #94A3B8;
}

.profile-notif-badge {
    background: #EF4444;
    color: #FFFFFF;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 9999px;
}

/* THEME IOS TOGGLE SWITCH */
.profile-theme-switch-wrapper {
    display: flex;
    align-items: center;
}

.profile-ios-switch {
    position: relative;
    display: inline-block;
    width: 40px;
    height: 22px;
    cursor: pointer;
    margin: 0;
}

.profile-ios-switch input {
    opacity: 0;
    width: 0;
    height: 0;
}

.profile-ios-slider {
    position: absolute;
    cursor: pointer;
    inset: 0;
    background-color: #CBD5E1;
    transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    border-radius: 9999px;
}

.profile-ios-slider:before {
    position: absolute;
    content: "";
    height: 16px;
    width: 16px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    border-radius: 50%;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.25);
}

.profile-ios-switch input:checked + .profile-ios-slider {
    background: linear-gradient(135deg, #6366F1 0%, #4F46E5 100%);
}

.profile-ios-switch input:checked + .profile-ios-slider:before {
    transform: translateX(18px);
}

/* FOOTER LOGOUT */
.profile-menu-footer {
    padding: 10px 12px;
    background: rgba(248, 250, 252, 0.7);
}

.profile-logout-submit {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 9px 16px;
    background: rgba(239, 68, 68, 0.08);
    border: 1px solid rgba(239, 68, 68, 0.2);
    border-radius: 12px;
    color: #DC2626;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
    font-family: inherit;
}

.profile-logout-submit:hover {
    background: #EF4444;
    color: #FFFFFF;
    border-color: #EF4444;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

/* DARK MODE OVERRIDES FOR DROPDOWN */
html[data-theme="dark"] .profile-trigger-pill {
    background: rgba(30, 36, 50, 0.85);
    border-color: #2D3448;
    color: #E8EAED;
}
html[data-theme="dark"] .profile-trigger-pill:hover,
html[data-theme="dark"] .profile-trigger-pill.active {
    background: #181D29;
    border-color: rgba(99, 102, 241, 0.5);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
}
html[data-theme="dark"] .profile-dropdown-menu {
    background: rgba(18, 22, 31, 0.98);
    border-color: #2D3448;
    box-shadow: 0 24px 50px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(255, 255, 255, 0.06);
}
html[data-theme="dark"] .profile-menu-header {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.12) 0%, rgba(236, 72, 153, 0.06) 100%);
}
html[data-theme="dark"] .profile-header-name { color: #F1F5F9; }
html[data-theme="dark"] .profile-header-email { color: #94A3B8; }
html[data-theme="dark"] .profile-menu-divider { background: #232938; }
html[data-theme="dark"] .profile-menu-row:hover { background: rgba(255, 255, 255, 0.05); }
html[data-theme="dark"] .profile-row-title { color: #F1F5F9; }
html[data-theme="dark"] .profile-row-sub { color: #8A93A6; }
html[data-theme="dark"] .profile-menu-footer { background: rgba(15, 19, 27, 0.8); }
html[data-theme="dark"] .profile-ios-slider { background-color: #334155; }

/* MODAL STYLES */
.edit-profile-modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.65);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    animation: doxaFadeIn 0.2s ease-out;
}

.edit-profile-modal-card {
    background: #FFFFFF;
    border-radius: 20px;
    width: 100%;
    max-width: 580px;
    box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.35);
    border: 1px solid rgba(226, 232, 240, 0.9);
    overflow: hidden;
    animation: doxaSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

.modal-card-header {
    padding: 20px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid rgba(226, 232, 240, 0.8);
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.04) 0%, rgba(248, 250, 252, 0.8) 100%);
}

.modal-header-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    background: linear-gradient(135deg, #6366F1 0%, #4F46E5 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
}

.modal-card-title {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    color: #0F172A;
}

.modal-card-subtitle {
    margin: 2px 0 0 0;
    font-size: 12px;
    color: #64748B;
}

.modal-close-button {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid rgba(226, 232, 240, 0.8);
    background: #FFFFFF;
    color: #64748B;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
}

.modal-close-button:hover {
    background: #F1F5F9;
    color: #0F172A;
}

.modal-card-body {
    padding: 22px 24px;
    max-height: calc(85vh - 140px);
    overflow-y: auto;
}

.form-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.form-label-bold {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 6px;
}

.input-with-icon {
    position: relative;
    display: flex;
    align-items: center;
}

.input-with-icon > i {
    position: absolute;
    left: 12px;
    color: #94A3B8;
    font-size: 13px;
    pointer-events: none;
}

.btn-toggle-password {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    background: transparent;
    border: none;
    color: #94A3B8;
    cursor: pointer;
    padding: 6px 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    border-radius: 6px;
    transition: all 0.15s ease;
    z-index: 2;
}
.btn-toggle-password:hover {
    color: #4F46E5;
    background: rgba(99, 102, 241, 0.08);
}

.form-input-styled {
    width: 100%;
    height: 40px;
    padding: 8px 12px 8px 36px;
    border-radius: 10px;
    border: 1px solid #CBD5E1;
    background: #F8FAFC;
    color: #0F172A;
    font-size: 13px;
    font-weight: 500;
    font-family: inherit;
    transition: all 0.2s ease;
    outline: none;
}

.form-input-styled:focus {
    background: #FFFFFF;
    border-color: #6366F1;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
}

.modal-security-section {
    margin-top: 18px;
    padding: 16px 18px;
    border-radius: 14px;
    background: rgba(99, 102, 241, 0.04);
    border: 1px dashed rgba(99, 102, 241, 0.3);
}

.security-section-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 700;
    color: #4F46E5;
}

.security-hint {
    font-size: 11px;
    color: #64748B;
    font-weight: 400;
    margin-left: auto;
}

.modal-card-footer {
    padding: 14px 24px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    border-top: 1px solid rgba(226, 232, 240, 0.8);
    background: #F8FAFC;
}

.btn-modal-cancel {
    padding: 9px 18px;
    border-radius: 10px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.2s ease;
}

.btn-modal-cancel:hover {
    background: #F1F5F9;
    color: #0F172A;
}

.btn-modal-save {
    padding: 9px 22px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg, #6366F1 0%, #4F46E5 100%);
    color: #FFFFFF;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-family: inherit;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    transition: all 0.2s ease;
}

.btn-modal-save:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px rgba(99, 102, 241, 0.4);
}

.modal-form-alert {
    padding: 10px 14px;
    border-radius: 10px;
    font-size: 12.5px;
    font-weight: 600;
    margin-bottom: 14px;
}

.modal-form-alert.alert-error {
    background: #FEE2E2;
    color: #B91C1C;
    border: 1px solid #FCA5A5;
}

.modal-form-alert.alert-success {
    background: #DCFCE7;
    color: #15803D;
    border: 1px solid #86EFAC;
}

/* DARK MODE FOR MODAL */
html[data-theme="dark"] .edit-profile-modal-card {
    background: #12161F;
    border-color: #232938;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.7);
}
html[data-theme="dark"] .modal-card-header {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(18, 22, 31, 0.8) 100%);
    border-color: #232938;
}
html[data-theme="dark"] .modal-card-title { color: #F1F5F9; }
html[data-theme="dark"] .modal-card-subtitle { color: #8A93A6; }
html[data-theme="dark"] .modal-close-button {
    background: #181D29;
    border-color: #2D3448;
    color: #94A3B8;
}
html[data-theme="dark"] .form-label-bold { color: #E2E8F0; }
html[data-theme="dark"] .form-input-styled {
    background: #181D29;
    border-color: #2D3448;
    color: #F1F5F9;
}
html[data-theme="dark"] .form-input-styled:focus {
    background: #1E2433;
    border-color: #6366F1;
}
html[data-theme="dark"] .modal-security-section {
    background: rgba(99, 102, 241, 0.08);
    border-color: rgba(99, 102, 241, 0.35);
}
html[data-theme="dark"] .security-section-title { color: #A5B4FC; }
html[data-theme="dark"] .security-hint { color: #94A3B8; }
html[data-theme="dark"] .modal-card-footer {
    background: #0F131B;
    border-color: #232938;
}
html[data-theme="dark"] .btn-modal-cancel {
    background: #181D29;
    border-color: #2D3448;
    color: #CBD5E1;
}

@keyframes doxaFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes doxaSlideUp {
    from { opacity: 0; transform: translateY(20px) scale(0.97); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

@media (max-width: 640px) {
    .form-grid-2 {
        grid-template-columns: 1fr !important;
        gap: 12px !important;
    }
    .user-profile-meta-text {
        display: none !important;
    }
}
</style>

<script>
/* ==========================================================================
   DROPDOWN & INTERACTION SCRIPTS
   ========================================================================== */
function doxaToggleProfileMenu(e) {
    if (e) e.stopPropagation();
    var menu = document.getElementById('profileDropdownMenu');
    var btn = document.getElementById('profileTriggerBtn');
    if (!menu || !btn) return;

    var isOpen = menu.classList.contains('show');
    if (isOpen) {
        menu.classList.remove('show');
        btn.classList.remove('active');
        btn.setAttribute('aria-expanded', 'false');
    } else {
        menu.classList.add('show');
        btn.classList.add('active');
        btn.setAttribute('aria-expanded', 'true');
    }
}

function doxaCloseProfileMenu() {
    var menu = document.getElementById('profileDropdownMenu');
    var btn = document.getElementById('profileTriggerBtn');
    if (menu) menu.classList.remove('show');
    if (btn) {
        btn.classList.remove('active');
        btn.setAttribute('aria-expanded', 'false');
    }
}

// Global click & Escape listener
document.addEventListener('click', function(e) {
    var wrapper = document.getElementById('profileDropdownWrapper');
    if (wrapper && !wrapper.contains(e.target)) {
        doxaCloseProfileMenu();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        doxaCloseProfileMenu();
        doxaCloseEditProfileModal();
    }
});

/* ==========================================================================
   EDIT PROFILE MODAL
   ========================================================================== */
function doxaOpenEditProfileModal() {
    doxaCloseProfileMenu();
    var modal = document.getElementById('editProfileModal');
    var alertBox = document.getElementById('profileFormAlert');
    if (alertBox) alertBox.style.display = 'none';
    if (modal) {
        modal.style.display = 'flex';
        var nameInput = document.getElementById('profileInputName');
        if (nameInput) setTimeout(function() { nameInput.focus(); }, 100);
    }
}

function doxaCloseEditProfileModal() {
    var modal = document.getElementById('editProfileModal');
    if (modal) modal.style.display = 'none';
}

function doxaCloseModalOnBackdrop(e) {
    if (e.target === document.getElementById('editProfileModal')) {
        doxaCloseEditProfileModal();
    }
}

function doxaTogglePasswordVisibility(inputId, btn) {
    var input = document.getElementById(inputId);
    if (!input) return;
    var icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) {
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        }
    } else {
        input.type = 'password';
        if (icon) {
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
}

function doxaSubmitProfileForm(e) {
    e.preventDefault();
    var form = document.getElementById('editProfileForm');
    var btn = document.getElementById('profileSaveBtn');
    var icon = document.getElementById('profileSaveIcon');
    var text = document.getElementById('profileSaveText');
    var alertBox = document.getElementById('profileFormAlert');

    if (!form || !btn) return;

    // Loading state
    btn.disabled = true;
    if (icon) icon.className = 'fa-solid fa-spinner fa-spin';
    if (text) text.textContent = 'Saving...';
    if (alertBox) alertBox.style.display = 'none';

    var formData = new FormData(form);

    fetch('{{ route('admin.profile.update') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(function(res) {
        return res.json().then(function(data) {
            return { ok: res.ok, status: res.status, data: data };
        });
    })
    .then(function(result) {
        btn.disabled = false;
        if (icon) icon.className = 'fa-solid fa-check';
        if (text) text.textContent = 'Save Changes';

        if (result.ok && result.data.status === 'success') {
            // Update displayed profile elements dynamically
            var newName = result.data.user.name;
            var newEmail = result.data.user.email;

            var topbarName = document.getElementById('topbarUserNameDisplay');
            if (topbarName) topbarName.textContent = newName;

            var menuName = document.getElementById('menuHeaderName');
            if (menuName) menuName.textContent = newName;

            var menuEmail = document.getElementById('menuHeaderEmail');
            if (menuEmail) menuEmail.textContent = newEmail;

            // Clear sensitive password inputs
            var curPass = document.getElementById('profileInputCurrentPassword');
            var newPass = document.getElementById('profileInputNewPassword');
            var confPass = document.getElementById('profileInputPasswordConfirm');
            if (curPass) curPass.value = '';
            if (newPass) newPass.value = '';
            if (confPass) confPass.value = '';

            if (window.showToast) {
                window.showToast(result.data.message || 'Profile updated successfully!', 'success', 3500);
            }

            doxaCloseEditProfileModal();
        } else {
            var errMsg = result.data.message || 'An error occurred while updating profile.';
            if (result.data.errors) {
                var firstKey = Object.keys(result.data.errors)[0];
                if (firstKey && result.data.errors[firstKey].length) {
                    errMsg = result.data.errors[firstKey][0];
                }
            }
            if (alertBox) {
                alertBox.className = 'modal-form-alert alert-error';
                alertBox.textContent = errMsg;
                alertBox.style.display = 'block';
            }
            if (window.showToast) {
                window.showToast(errMsg, 'error', 4000);
            }
        }
    })
    .catch(function(err) {
        btn.disabled = false;
        if (icon) icon.className = 'fa-solid fa-check';
        if (text) text.textContent = 'Save Changes';
        if (alertBox) {
            alertBox.className = 'modal-form-alert alert-error';
            alertBox.textContent = 'Connection error: ' + err.message;
            alertBox.style.display = 'block';
        }
    });
}

/* ==========================================================================
   SMART CACHE CLEAR
   ========================================================================== */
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

/* ==========================================================================
   THEME TOGGLE SYSTEM (DARK / LIGHT)
   ========================================================================== */
function doxaToggleTheme() {
    var html = document.documentElement;
    var current = html.getAttribute('data-theme') || 'light';
    var next = current === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', next);
    localStorage.setItem('doxa-theme', next);
    updateThemeIcon(next);
}

function updateThemeIcon(theme) {
    var icon = document.getElementById('dropdownThemeIcon');
    var statusLabel = document.getElementById('dropdownThemeStatus');
    var checkbox = document.getElementById('profileThemeCheckbox');
    var iconBox = document.getElementById('dropdownThemeIconContainer');

    var isDark = (theme === 'dark');

    if (checkbox) checkbox.checked = isDark;

    if (icon) {
        icon.className = isDark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    }

    if (statusLabel) {
        statusLabel.textContent = isDark ? 'Dark Mode Active' : 'Light Mode Active';
    }

    if (iconBox) {
        if (isDark) {
            iconBox.style.background = 'rgba(245, 158, 11, 0.2)';
            iconBox.style.color = '#F59E0B';
        } else {
            iconBox.style.background = 'rgba(99, 102, 241, 0.12)';
            iconBox.style.color = '#6366F1';
        }
    }
}

// Initialize theme state on document load
(function() {
    var theme = localStorage.getItem('doxa-theme') || 'light';
    updateThemeIcon(theme);

    // Smooth horizontal scrolling on mouse wheel for topbar dock
    var quickDock = document.querySelector('.topbar-quick-dock');
    if (quickDock) {
        quickDock.addEventListener('wheel', function(e) {
            if (e.deltaY !== 0 && quickDock.scrollWidth > quickDock.clientWidth) {
                e.preventDefault();
                quickDock.scrollLeft += e.deltaY;
            }
        }, { passive: false });
    }
})();
</script>
