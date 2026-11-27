/**
 * ==========================================================================
 * DOXA BUSINESS OS — STAFF HEARTBEAT, IDLE DETECTION & CHROME TAB-CLOSE LOGOUT
 * 30-Second Ping, 3-Minute Inactivity Detector & Precise Tab-Close Logout Tracking
 * ==========================================================================
 */

(function () {
    let userActive = true;
    let idleTimer = null;
    let isInternalNavigation = false;

    // Unique ID for this browser tab
    const tabId = 'tab_' + Math.random().toString(36).substring(2, 11) + '_' + Date.now();
    sessionStorage.setItem('doxa_active_tab_id', tabId);

    // Register this tab in localStorage
    function registerTab() {
        try {
            const tabs = JSON.parse(localStorage.getItem('doxa_open_tabs') || '{}');
            tabs[tabId] = Date.now();
            localStorage.setItem('doxa_open_tabs', JSON.stringify(tabs));
        } catch (e) {}
    }

    // Unregister this tab from localStorage and count remaining active tabs
    function unregisterTab() {
        try {
            const tabs = JSON.parse(localStorage.getItem('doxa_open_tabs') || '{}');
            delete tabs[tabId];

            // Prune stale tabs (no update in last 60 seconds)
            const now = Date.now();
            let remainingActiveCount = 0;
            for (const id in tabs) {
                if (now - tabs[id] < 60000) {
                    remainingActiveCount++;
                } else {
                    delete tabs[id];
                }
            }
            localStorage.setItem('doxa_open_tabs', JSON.stringify(tabs));
            return remainingActiveCount;
        } catch (e) {
            return 0;
        }
    }

    // Keep this tab's timestamp fresh
    registerTab();

    // 1. Activity Detection
    function resetActivity() {
        userActive = true;
        clearTimeout(idleTimer);
        idleTimer = setTimeout(() => {
            userActive = false;
        }, 180000); // 3 minutes without user action marks as idle
    }

    window.addEventListener('mousemove', resetActivity, { passive: true });
    window.addEventListener('keydown', resetActivity, { passive: true });
    window.addEventListener('scroll', resetActivity, { passive: true });
    window.addEventListener('click', resetActivity, { passive: true });

    resetActivity();

    // Helper to get CSRF token and URLs
    function getMeta(name) {
        const el = document.querySelector(`meta[name="${name}"]`);
        return el ? el.getAttribute('content') : '';
    }

    function getHeartbeatUrl() {
        const metaUrl = getMeta('heartbeat-url');
        if (metaUrl) return metaUrl;
        const appUrl = getMeta('app-url') || window.location.origin;
        return appUrl.replace(/\/+$/, '') + '/admin/staff/attendance/heartbeat';
    }

    function getTabCloseUrl() {
        const metaUrl = getMeta('tab-close-url');
        if (metaUrl) return metaUrl;
        const appUrl = getMeta('app-url') || window.location.origin;
        return appUrl.replace(/\/+$/, '') + '/admin/staff/attendance/tab-close';
    }

    // 2. 30-Second Heartbeat Ping
    setInterval(() => {
        const token = getMeta('csrf-token');
        if (!token) return;

        // Keep tab active in localStorage
        registerTab();

        const url = getHeartbeatUrl();

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                is_active: userActive,
                window: document.title || 'Doxa Business OS'
            })
        }).catch(() => {
            // Fails silently if offline or session ended
        });
    }, 30000);

    // 3. Distinguish internal link clicks / form submits from actual tab close
    document.addEventListener('click', function (e) {
        const anchor = e.target.closest('a');
        if (anchor && anchor.href) {
            const isSameOrigin = anchor.href.startsWith(window.location.origin);
            const isNotNewTab = !anchor.target || anchor.target === '_self';
            const isNotDownload = !anchor.hasAttribute('download');
            const isNotHashOnly = anchor.getAttribute('href') !== '#' && !anchor.href.endsWith('#');

            if (isSameOrigin && isNotNewTab && isNotDownload && isNotHashOnly) {
                isInternalNavigation = true;
                sessionStorage.setItem('doxa_internal_nav', 'true');
            }
        }
    }, true);

    document.addEventListener('submit', function () {
        isInternalNavigation = true;
        sessionStorage.setItem('doxa_internal_nav', 'true');
    }, true);

    // On page load, reset the internal navigation flag
    window.addEventListener('load', function () {
        sessionStorage.removeItem('doxa_internal_nav');
        isInternalNavigation = false;
    });

    // 4. Chrome Tab / Window Close Handler (Exact Logout Time Calculation)
    function handleTabClose() {
        // If navigating to another internal page, do not count as tab-close logout
        if (isInternalNavigation || sessionStorage.getItem('doxa_internal_nav') === 'true') {
            return;
        }

        const remainingTabs = unregisterTab();

        // If other tabs of DoxaOs are still open, don't close attendance logout time
        if (remainingTabs > 0) {
            return;
        }

        const token = getMeta('csrf-token');
        const tabCloseUrl = getTabCloseUrl();
        const closeTimestamp = new Date().toISOString();

        // Build Payload
        const payload = JSON.stringify({
            closed_at: closeTimestamp,
            tab_id: tabId,
            reason: 'tab_close'
        });

        // 1st Priority: navigator.sendBeacon with Blob
        if (navigator.sendBeacon) {
            const formData = new FormData();
            if (token) formData.append('_token', token);
            formData.append('closed_at', closeTimestamp);
            formData.append('tab_id', tabId);
            formData.append('reason', 'tab_close');

            const beaconSent = navigator.sendBeacon(tabCloseUrl, formData);
            if (beaconSent) return;
        }

        // 2nd Priority: fetch with keepalive: true
        if (window.fetch) {
            fetch(tabCloseUrl, {
                method: 'POST',
                keepalive: true,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: payload
            }).catch(() => {});
        }
    }

    // Modern browsers (Chrome, Edge, Firefox, Safari) support 'pagehide'
    window.addEventListener('pagehide', handleTabClose);
    window.addEventListener('beforeunload', handleTabClose);
})();
