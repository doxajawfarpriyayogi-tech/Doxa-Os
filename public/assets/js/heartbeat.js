/**
 * ==========================================================================
 * DOXA / NEXUS BUSINESS OS — STAFF HEARTBEAT & IDLE ACTIVITY TRACKER
 * 30-Second Ping & 3-Minute Inactivity Detector
 * ==========================================================================
 */

(function () {
    let userActive = true;
    let idleTimer = null;

    function resetActivity() {
        userActive = true;
        clearTimeout(idleTimer);
        idleTimer = setTimeout(() => {
            userActive = false;
        }, 180000); // 3 mins without user action marks as idle
    }

    window.addEventListener('mousemove', resetActivity);
    window.addEventListener('keydown', resetActivity);
    window.addEventListener('scroll', resetActivity);
    window.addEventListener('click', resetActivity);

    // Initial activity reset
    resetActivity();

    // 30-second heartbeat ping
    setInterval(() => {
        const tokenMeta = document.querySelector('meta[name="csrf-token"]');
        const token = tokenMeta ? tokenMeta.getAttribute('content') : '';

        // Only send heartbeat if csrf-token exists (i.e. authenticated layout)
        if (!token) return;

        fetch('/DoxaOS/public/api/v1/attendance/heartbeat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                is_active: userActive,
                window: document.title
            })
        }).catch(() => {
            // Heartbeat fails silently if offline or session expired
        });
    }, 30000);
})();
