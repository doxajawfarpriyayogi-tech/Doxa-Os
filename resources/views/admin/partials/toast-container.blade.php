<!-- Floating Toast Notification Center (Auto-hides in 3s) -->
<div id="doxaToastContainer" class="doxa-toast-container" aria-live="polite"></div>

<style>
.doxa-toast-container {
    position: fixed;
    top: 24px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 999999;
    display: flex;
    flex-direction: column;
    gap: 12px;
    align-items: center;
    pointer-events: none;
    width: 100%;
    max-width: 480px;
    padding: 0 16px;
    box-sizing: border-box;
}

.doxa-toast {
    pointer-events: auto;
    width: 100%;
    background: rgba(13, 17, 28, 0.92);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 16px;
    padding: 14px 18px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    position: relative;
    overflow: hidden;
    box-shadow: 
        0 15px 35px -5px rgba(0, 0, 0, 0.6),
        0 0 30px rgba(99, 102, 241, 0.2);
    border: 1.5px solid rgba(255, 255, 255, 0.12);
    color: #FFFFFF;
    font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
    animation: toastSlideIn 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    transition: all 0.3s ease;
}

.doxa-toast.hide-toast {
    opacity: 0 !important;
    transform: translateY(-20px) scale(0.92) !important;
}

@keyframes toastSlideIn {
    0% {
        opacity: 0;
        transform: translateY(-30px) scale(0.92);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Success Toast */
.doxa-toast-success {
    border-color: rgba(16, 185, 129, 0.5);
    background: linear-gradient(135deg, rgba(6, 78, 59, 0.94) 0%, rgba(13, 17, 28, 0.95) 100%);
    box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.6), 0 0 30px rgba(16, 185, 129, 0.35);
}
.doxa-toast-success .toast-icon { color: #34D399; }
.doxa-toast-success .toast-progress-bar { background: linear-gradient(90deg, #10B981, #34D399); }

/* Error / Danger Toast */
.doxa-toast-error {
    border-color: rgba(239, 68, 68, 0.5);
    background: linear-gradient(135deg, rgba(127, 29, 29, 0.94) 0%, rgba(13, 17, 28, 0.95) 100%);
    box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.6), 0 0 30px rgba(239, 68, 68, 0.35);
}
.doxa-toast-error .toast-icon { color: #F87171; }
.doxa-toast-error .toast-progress-bar { background: linear-gradient(90deg, #EF4444, #F87171); }

/* Warning Toast */
.doxa-toast-warning {
    border-color: rgba(245, 158, 11, 0.5);
    background: linear-gradient(135deg, rgba(120, 53, 15, 0.94) 0%, rgba(13, 17, 28, 0.95) 100%);
    box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.6), 0 0 30px rgba(245, 158, 11, 0.35);
}
.doxa-toast-warning .toast-icon { color: #FBBF24; }
.doxa-toast-warning .toast-progress-bar { background: linear-gradient(90deg, #F59E0B, #FBBF24); }

/* Info Toast */
.doxa-toast-info {
    border-color: rgba(99, 102, 241, 0.5);
    background: linear-gradient(135deg, rgba(30, 27, 75, 0.94) 0%, rgba(13, 17, 28, 0.95) 100%);
    box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.6), 0 0 30px rgba(99, 102, 241, 0.35);
}
.doxa-toast-info .toast-icon { color: #818CF8; }
.doxa-toast-info .toast-progress-bar { background: linear-gradient(90deg, #6366F1, #818CF8); }

.toast-icon {
    font-size: 20px;
    flex-shrink: 0;
    margin-top: 1px;
}

.toast-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.toast-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #FFFFFF;
    letter-spacing: -0.01em;
}

.toast-message {
    font-size: 12.5px;
    color: #E2E8F0;
    line-height: 1.45;
}

.toast-close-btn {
    background: transparent;
    border: none;
    color: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    font-size: 16px;
    padding: 2px;
    line-height: 1;
    transition: color 0.2s ease, transform 0.2s ease;
    flex-shrink: 0;
}
.toast-close-btn:hover {
    color: #FFFFFF;
    transform: scale(1.15);
}

.toast-progress-bar {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 3px;
    width: 100%;
    animation: toastProgress 3s linear forwards;
}

@keyframes toastProgress {
    0% { width: 100%; }
    100% { width: 0%; }
}
</style>

<script>
window.showToast = function(message, type = 'success', duration = 3000) {
    const container = document.getElementById('doxaToastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `doxa-toast doxa-toast-${type}`;

    let iconHtml = '<i class="fa-solid fa-circle-check toast-icon"></i>';
    let title = 'Success';

    if (type === 'error' || type === 'danger') {
        iconHtml = '<i class="fa-solid fa-circle-exclamation toast-icon"></i>';
        title = 'Notice';
    } else if (type === 'warning') {
        iconHtml = '<i class="fa-solid fa-triangle-exclamation toast-icon"></i>';
        title = 'Warning';
    } else if (type === 'info') {
        iconHtml = '<i class="fa-solid fa-circle-info toast-icon"></i>';
        title = 'Info';
    }

    toast.innerHTML = `
        ${iconHtml}
        <div class="toast-body">
            <div class="toast-title">${title}</div>
            <div class="toast-message">${message}</div>
        </div>
        <button type="button" class="toast-close-btn" aria-label="Close">&times;</button>
        <div class="toast-progress-bar" style="animation-duration: ${duration}ms;"></div>
    `;

    // Click to dismiss
    const closeBtn = toast.querySelector('.toast-close-btn');
    closeBtn.addEventListener('click', () => {
        dismissToast(toast);
    });

    container.appendChild(toast);

    // Auto dismiss after specified duration (default 3s)
    const timer = setTimeout(() => {
        dismissToast(toast);
    }, duration);

    function dismissToast(el) {
        clearTimeout(timer);
        el.classList.add('hide-toast');
        setTimeout(() => {
            if (el.parentNode) el.parentNode.removeChild(el);
        }, 300);
    }
};

// Automatically trigger toasts for Laravel Flash Sessions on page load
document.addEventListener('DOMContentLoaded', function() {
    @if(session('success'))
        window.showToast(@json(session('success')), 'success', 3000);
    @endif

    @if(session('error'))
        window.showToast(@json(session('error')), 'error', 4000);
    @endif

    @if(session('warning'))
        window.showToast(@json(session('warning')), 'warning', 3500);
    @endif

    @if(session('info'))
        window.showToast(@json(session('info')), 'info', 3000);
    @endif

    @if(isset($errors) && $errors->any())
        @foreach($errors->all() as $err)
            window.showToast(@json($err), 'error', 4000);
        @endforeach
    @endif
});
</script>
