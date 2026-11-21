<!-- Real-Time Task & Priority Notification Popup Modal -->
<div id="doxaTaskPopupBackdrop" onclick="if(event.target===this)closeDoxaNotificationPopup()" style="display: none; position: fixed; inset: 0; z-index: 999999; background: rgba(15, 23, 42, 0.35); backdrop-filter: blur(2px); -webkit-backdrop-filter: blur(2px); align-items: center; justify-content: center; padding: 18px; animation: doxaFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1);">
    <div id="doxaTaskPopupCard" style="background: #FFFFFF; border-radius: 18px; max-width: 500px; width: 100%; box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.35), 0 0 0 1px rgba(99, 102, 241, 0.15); overflow: hidden; animation: doxaPopUp 0.3s cubic-bezier(0.16, 1, 0.3, 1); border: 1px solid #E0E7FF;">
        
        <!-- Header Banner -->
        <div style="background: linear-gradient(135deg, #4F46E5 0%, #6366F1 50%, #7C3AED 100%); padding: 18px 22px; color: #FFFFFF; display: flex; align-items: center; justify-content: space-between; position: relative;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 42px; height: 42px; border-radius: 12px; background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; font-size: 19px; color: #FFFFFF; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                    <i class="fa-solid fa-bell fa-shake" id="doxaPopupIcon"></i>
                </div>
                <div>
                    <div style="font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #E0E7FF;">Notification Alert</div>
                    <h3 id="doxaPopupTitle" style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; margin: 0; color: #FFFFFF; line-height: 1.25;">
                        New Task Assigned!
                    </h3>
                </div>
            </div>
            <button type="button" onclick="closeDoxaNotificationPopup()" style="background: rgba(255, 255, 255, 0.15); border: none; border-radius: 8px; width: 30px; height: 30px; color: #FFFFFF; font-size: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.15s ease;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Body Details -->
        <div style="padding: 22px;">
            <div id="doxaPopupBadge" style="display: inline-block; font-size: 10.5px; font-weight: 700; background: #EEF2FF; color: #4F46E5; padding: 3px 9px; border-radius: 9999px; border: 1px solid #C7D2FE; margin-bottom: 12px;">
                PRIORITY TASK
            </div>

            <div id="doxaPopupMessage" style="font-size: 13.5px; color: #334155; line-height: 1.6; margin-bottom: 20px; white-space: pre-line; font-weight: 500;">
                Task details will appear here.
            </div>

            <div style="display: flex; align-items: center; gap: 8px; font-size: 11px; color: #64748B; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 9px; padding: 8px 12px; margin-bottom: 20px;">
                <i class="fa-solid fa-clock" style="color: #6366F1;"></i>
                <span id="doxaPopupTime">Just now</span>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="dismissDoxaCurrentPopup()" style="background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; border-radius: 9px; padding: 9px 16px; font-size: 12.5px; font-weight: 600; cursor: pointer; transition: all 0.15s;">
                    Dismiss
                </button>
                <a id="doxaPopupActionBtn" href="{{ url('admin/staff/worklog/create') }}" onclick="handleDoxaPopupAction(event)" style="background: linear-gradient(135deg, #4F46E5, #6366F1); color: #FFFFFF; border: none; border-radius: 9px; padding: 9px 20px; font-size: 12.5px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.35); cursor: pointer;">
                    <span>View Task &amp; Worklog</span>
                    <i class="fa-solid fa-arrow-right" style="font-size: 11px;"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes doxaFadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}
@keyframes doxaPopUp {
    from { opacity: 0; transform: scale(0.92) translateY(12px); }
    to { opacity: 1; transform: scale(1) translateY(0); }
}
</style>

<script>
(function() {
    let activeNotificationId = null;
    let activeActionUrl = '{{ route('admin.staff.worklog.create') }}';
    let seenNotificationIds = new Set(JSON.parse(sessionStorage.getItem('doxa_seen_notifs') || '[]'));
    let isPollingActive = false;

    // Helper: Safely resolve relative/root URLs to current DoxaOS base
    function resolveAppUrl(urlPath) {
        if (!urlPath) return '{{ route('admin.staff.worklog.create') }}';
        if (urlPath.startsWith('http://') || urlPath.startsWith('https://')) {
            return urlPath;
        }
        const appPrefix = '{{ url('/') }}'.replace(/^https?:\/\/[^\/]+/, '');
        if (appPrefix && urlPath.startsWith(appPrefix)) {
            return window.location.origin + urlPath;
        }
        const cleanPath = urlPath.replace(/^\/+/, '');
        const baseUrl = '{{ url('/') }}'.replace(/\/+$/, '');
        return baseUrl + '/' + cleanPath;
    }

    // Web Audio API synthetic chime
    function playNotificationSound() {
        try {
            const AudioContext = window.AudioContext || window.webkitAudioContext;
            if (!AudioContext) return;
            const ctx = new AudioContext();
            
            const now = ctx.currentTime;
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();

            osc.type = 'sine';
            osc.frequency.setValueAtTime(587.33, now); // D5
            osc.frequency.setValueAtTime(880.00, now + 0.12); // A5

            gain.gain.setValueAtTime(0.2, now);
            gain.gain.exponentialRampToValueAtTime(0.001, now + 0.5);

            osc.connect(gain);
            gain.connect(ctx.destination);

            osc.start(now);
            osc.stop(now + 0.5);
        } catch (e) {
            // Audio policy might prevent autoplay before gesture
        }
    }

    // Trigger Native Browser Web Notification
    function showBrowserNotification(title, message, targetUrl) {
        if ("Notification" in window) {
            if (Notification.permission === "granted") {
                const notif = new Notification(title, {
                    body: message,
                    icon: "{{ asset('assets/images/apple-touch-icon.png') }}"
                });
                notif.onclick = function() {
                    window.focus();
                    if (targetUrl) {
                        window.location.href = targetUrl;
                    }
                };
            } else if (Notification.permission !== "denied") {
                Notification.requestPermission();
            }
        }
    }

    // Show the Popup UI
    window.showTaskPopupModal = function(notification) {
        if (!notification) return;

        activeNotificationId = notification.id;
        activeActionUrl = resolveAppUrl(notification.action_url);

        const titleEl = document.getElementById('doxaPopupTitle');
        const msgEl = document.getElementById('doxaPopupMessage');
        const badgeEl = document.getElementById('doxaPopupBadge');
        const timeEl = document.getElementById('doxaPopupTime');
        const actionBtn = document.getElementById('doxaPopupActionBtn');
        const backdrop = document.getElementById('doxaTaskPopupBackdrop');

        if (titleEl) titleEl.innerText = notification.title || 'Task Alert';
        if (msgEl) msgEl.innerText = notification.message || '';
        if (badgeEl) {
            if (notification.type === 'TASK_DUE_REMINDER') {
                badgeEl.innerText = '⏰ DEADLINE REMINDER';
                badgeEl.style.background = '#FEF3C7';
                badgeEl.style.color = '#B45309';
                badgeEl.style.borderColor = '#FCD34D';
            } else {
                badgeEl.innerText = '🎯 NEW TASK ASSIGNED';
                badgeEl.style.background = '#EEF2FF';
                badgeEl.style.color = '#4F46E5';
                badgeEl.style.borderColor = '#C7D2FE';
            }
        }
        if (timeEl) {
            timeEl.innerText = notification.created_at ? new Date(notification.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) : 'Just now';
        }
        if (actionBtn) {
            actionBtn.href = activeActionUrl;
        }

        if (backdrop) {
            backdrop.style.display = 'flex';
        }

        playNotificationSound();
        showBrowserNotification(notification.title, notification.message, activeActionUrl);
    };

    function updateProfileBadge(count) {
        const badge = document.getElementById('profileNotifBadge');
        const topbarBadge = document.getElementById('topbarNotifBadgePill');
        const num = parseInt(count, 10);
        if (isNaN(num)) return;
        const formatted = num > 99 ? '99+' : num;

        if (badge) {
            badge.textContent = formatted;
            badge.setAttribute('data-count', num);
            badge.style.display = num > 0 ? 'inline-block' : 'none';
        }
        if (topbarBadge) {
            topbarBadge.textContent = formatted;
            topbarBadge.style.display = num > 0 ? 'inline-block' : 'none';
        }
    }

    window.closeDoxaNotificationPopup = function() {
        const backdrop = document.getElementById('doxaTaskPopupBackdrop');
        if (backdrop) backdrop.style.display = 'none';
        if (activeNotificationId) {
            const currentNotifId = activeNotificationId;
            fetch(`{{ url('admin/notifications') }}/${currentNotifId}/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).catch(() => {});
        }
    };

    window.openDoxaNotificationCenter = function(e) {
        if (e && typeof e.preventDefault === 'function') {
            e.preventDefault();
            e.stopPropagation();
        }
        if (typeof doxaCloseProfileMenu === 'function') {
            doxaCloseProfileMenu();
        }
        window.location.href = "{{ route('admin.notifications.index') }}";
    };

    window.dismissDoxaCurrentPopup = function() {
        if (activeNotificationId) {
            const currentNotifId = activeNotificationId;
            fetch(`{{ url('admin/notifications') }}/${currentNotifId}/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).then(() => {
                // Fetch next unread if available
                fetch('{{ url('admin/notifications/unread-popup') }}', {
                    headers: { 'Accept': 'application/json' }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        updateProfileBadge(data.unread_count || 0);
                        if (data.notifications && data.notifications.length > 0) {
                            window.showTaskPopupModal(data.notifications[0]);
                        } else {
                            closeDoxaNotificationPopup();
                            if (window.showToast) {
                                window.showToast('All notifications cleared!', 'success', 3000);
                            }
                        }
                    } else {
                        closeDoxaNotificationPopup();
                    }
                })
                .catch(() => closeDoxaNotificationPopup());
            }).catch(() => {
                closeDoxaNotificationPopup();
            });
        } else {
            closeDoxaNotificationPopup();
        }
    };

    window.handleDoxaPopupAction = function(e) {
        if (activeNotificationId) {
            fetch(`{{ url('admin/notifications') }}/${activeNotificationId}/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }).then(() => {
                const badge = document.getElementById('profileNotifBadge');
                if (badge) {
                    const cur = parseInt(badge.getAttribute('data-count') || badge.textContent, 10) || 0;
                    if (cur > 0) updateProfileBadge(cur - 1);
                }
            }).catch(() => {});
        }
    };

    // Polling function
    function pollUnreadNotifications() {
        if (isPollingActive) return;
        isPollingActive = true;

        fetch('{{ url('admin/notifications/unread-popup') }}', {
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            isPollingActive = false;
            if (data.status === 'success') {
                if (typeof data.unread_count !== 'undefined') {
                    updateProfileBadge(data.unread_count);
                }
                if (data.notifications && data.notifications.length > 0) {
                    // Find latest notification not yet seen in this session
                    const unseen = data.notifications.find(n => !seenNotificationIds.has(n.id));
                    if (unseen) {
                        seenNotificationIds.add(unseen.id);
                        try {
                            sessionStorage.setItem('doxa_seen_notifs', JSON.stringify(Array.from(seenNotificationIds)));
                        } catch(e) {}
                        window.showTaskPopupModal(unseen);
                    }
                }
            }
        })
        .catch(() => {
            isPollingActive = false;
        });
    }

    function pollUnreadChatCount() {
        fetch('{{ url('admin/chat/unread-count') }}', {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success' && typeof data.unread_count !== 'undefined') {
                const count = parseInt(data.unread_count, 10) || 0;
                const topbarBadge = document.getElementById('topbarChatUnreadBadge');
                const profileBadge = document.getElementById('profileChatBadge');
                const formatted = count > 99 ? '99+' : count;

                if (topbarBadge) {
                    topbarBadge.innerText = formatted;
                    topbarBadge.style.display = count > 0 ? 'inline-block' : 'none';
                }
                if (profileBadge) {
                    profileBadge.innerText = formatted;
                    profileBadge.style.display = count > 0 ? 'inline-block' : 'none';
                }
            }
        })
        .catch(() => {});
    }

    // Initialize on page load and start periodic poll
    document.addEventListener('DOMContentLoaded', function() {
        // Request desktop notification permission on first interaction
        if ("Notification" in window && Notification.permission === "default") {
            setTimeout(() => {
                Notification.requestPermission();
            }, 3000);
        }

        // Initial check
        setTimeout(pollUnreadNotifications, 1200);
        setTimeout(pollUnreadChatCount, 1500);

        // Periodic poll every 10 seconds
        setInterval(() => {
            pollUnreadNotifications();
            pollUnreadChatCount();
        }, 10000);
    });
})();
</script>
