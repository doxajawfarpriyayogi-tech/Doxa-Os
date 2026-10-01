<!-- Reusable Action / Deletion Confirmation Modal -->
<div id="confirm-modal" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.75); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(6px);">
    <div style="background: var(--surface, #FFFFFF); border: 1px solid var(--border, #E8EEF5); border-radius: 14px; width: 100%; max-width: 440px; padding: 24px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2); position: relative;">
        <div style="display: flex; gap: 16px; align-items: flex-start;">
            <div style="width: 44px; height: 44px; border-radius: 50%; background: #FEE2E2; color: #DC2626; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0;">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div style="flex: 1;">
                <h4 id="confirm-modal-title" style="margin: 0 0 6px 0; font-size: 16px; font-weight: 700; color: var(--text-primary, #0F172A);">Confirm Action</h4>
                <p id="confirm-modal-message" style="margin: 0; font-size: 13px; color: var(--text-muted, #64748B); line-height: 1.5;">Are you sure you want to proceed with this operation? This action cannot be undone.</p>
            </div>
        </div>

        <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px;">
            <button type="button" class="btn btn-outline-white btn-sm" onclick="closeModal('confirm-modal')">
                Cancel
            </button>
            <form id="confirm-modal-form" method="POST" action="" style="display: inline;">
                @csrf
                <input type="hidden" name="_method" id="confirm-modal-method" value="POST">
                <button type="submit" id="confirm-modal-btn" class="btn btn-danger btn-sm" style="background: #DC2626; color: #FFF; border: none;">
                    Confirm &amp; Proceed
                </button>
            </form>
        </div>
    </div>
</div>

<script>
window.showConfirmModal = window.showConfirmModal || function (actionUrl, title, message, method = 'POST', btnText = 'Confirm') {
    const form = document.getElementById('confirm-modal-form');
    const titleEl = document.getElementById('confirm-modal-title');
    const msgEl = document.getElementById('confirm-modal-message');
    const methodEl = document.getElementById('confirm-modal-method');
    const btnEl = document.getElementById('confirm-modal-btn');

    if (form) form.action = actionUrl;
    if (titleEl && title) titleEl.innerText = title;
    if (msgEl && message) msgEl.innerText = message;
    if (methodEl) methodEl.value = method;
    if (btnEl && btnText) btnEl.innerText = btnText;

    openModal('confirm-modal');
};
</script>
