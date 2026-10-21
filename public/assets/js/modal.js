/**
 * ==========================================================================
 * DOXA / NEXUS BUSINESS OS — MODAL & DIALOG CONTROLLER
 * ==========================================================================
 */

window.openModal = function (id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = 'flex';
        modal.style.setProperty('display', 'flex', 'important');
        document.body.classList.add('modal-open');
        document.body.style.overflow = 'hidden';
    }
};

window.closeModal = function (id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = 'none';
        modal.style.setProperty('display', 'none', 'important');
    }
    const anyModalOpen = Array.from(document.querySelectorAll('[id$="modal"], [id$="Modal"], .expense-modal-backdrop, .doxa-modal-backdrop')).some(m => {
        return m.style.display === 'flex' || window.getComputedStyle(m).display === 'flex';
    });
    if (!anyModalOpen) {
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
    }
};
