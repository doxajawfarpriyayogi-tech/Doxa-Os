<!-- Floating Toast Notification Center (Auto-hides in 3s) -->
<div id="doxaToastContainer" class="doxa-toast-container" aria-live="polite"></div>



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
