/**
 * DoxaOS Web Session Attendance Heartbeat & Tab-Close Tracker
 * Uses session-authenticated web routes from <meta name="heartbeat-url"> and <meta name="tab-close-url">
 * instead of unauthenticated Sanctum /api/v1/attendance/heartbeat calls.
 */
(function () {
    'use strict';

    const hbMeta = document.querySelector('meta[name="heartbeat-url"]');
    const closeMeta = document.querySelector('meta[name="tab-close-url"]');
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');

    if (!hbMeta || !hbMeta.content) {
        return;
    }

    const HEARTBEAT_URL = hbMeta.content;
    const TAB_CLOSE_URL = closeMeta ? closeMeta.content : null;
    const CSRF_TOKEN = csrfMeta ? csrfMeta.content : '';
    const IDLE_LIMIT_MS = 3 * 60 * 1000; // 3 minutes
    const PING_INTERVAL_MS = 30 * 1000;  // 30 seconds

    let lastInteraction = Date.now();
    const markActive = () => { lastInteraction = Date.now(); };

    ['mousemove', 'keydown', 'mousedown', 'scroll', 'touchstart'].forEach((evt) => {
        window.addEventListener(evt, markActive, { passive: true });
    });

    function sendHeartbeat() {
        if (document.visibilityState === 'hidden') return;
        const isActive = (Date.now() - lastInteraction) < IDLE_LIMIT_MS;

        fetch(HEARTBEAT_URL, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                is_active: isActive,
                window: document.title || 'DoxaOS Web'
            })
        }).catch(() => {});
    }

    // Initial ping after 5s, then every 30s
    setTimeout(sendHeartbeat, 5000);
    setInterval(sendHeartbeat, PING_INTERVAL_MS);

    // Record tab close via sendBeacon (CSRF-exempt web endpoint)
    if (TAB_CLOSE_URL) {
        window.addEventListener('pagehide', function () {
            try {
                const payload = new Blob([JSON.stringify({ reason: 'tab_close' })], { type: 'application/json' });
                navigator.sendBeacon(TAB_CLOSE_URL, payload);
            } catch (e) {}
        });
    }
})();
