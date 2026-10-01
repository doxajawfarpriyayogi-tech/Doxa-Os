/**
 * ==========================================================================
 * DOXA / NEXUS BUSINESS OS — MODAL & DIALOG CONTROLLER
 * ==========================================================================
 */

window.openModal = function (id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = 'flex';
    }
};

window.closeModal = function (id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.style.display = 'none';
    }
};
