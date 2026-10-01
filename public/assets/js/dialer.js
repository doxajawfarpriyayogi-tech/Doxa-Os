/**
 * ==========================================================================
 * DOXA / NEXUS BUSINESS OS — WEB DIALER COMPONENT CONTROLLER
 * ==========================================================================
 */

let dialerTimerInterval = null;
let dialerElapsedSeconds = 0;

window.openDialer = function (phone, name, leadId) {
    const dialerScreen = document.getElementById('dialer-target-phone');
    const dialerName = document.getElementById('dialer-target-name');
    const leadIdInput = document.getElementById('dialer-lead-id');
    const nativeLink = document.getElementById('dialer-native-link');
    const durationInput = document.getElementById('dialer-duration');
    const timerDisplay = document.getElementById('dialer-timer');
    const modal = document.getElementById('dialer-modal');

    if (dialerScreen && phone) dialerScreen.innerText = phone;
    if (dialerName && name) dialerName.innerText = name;
    if (leadIdInput && leadId) leadIdInput.value = leadId;
    if (nativeLink && phone) {
        nativeLink.href = 'tel:' + phone.replace(/[^\d+]/g, '');
    }

    // Reset & Start Live Call Timer
    if (dialerTimerInterval) {
        clearInterval(dialerTimerInterval);
    }
    dialerElapsedSeconds = 0;
    if (timerDisplay) timerDisplay.innerText = '00:00';
    if (durationInput) durationInput.value = '0';

    dialerTimerInterval = setInterval(function () {
        dialerElapsedSeconds++;
        if (durationInput) durationInput.value = dialerElapsedSeconds;
        if (timerDisplay) {
            const mins = String(Math.floor(dialerElapsedSeconds / 60)).padStart(2, '0');
            const secs = String(dialerElapsedSeconds % 60).padStart(2, '0');
            timerDisplay.innerText = mins + ':' + secs;
        }
    }, 1000);

    if (modal) {
        modal.style.display = 'flex';
    }
};

const _prevCloseModal = window.closeModal;
window.closeModal = function (id) {
    if (id === 'dialer-modal') {
        if (dialerTimerInterval) {
            clearInterval(dialerTimerInterval);
            dialerTimerInterval = null;
        }
    }
    if (typeof _prevCloseModal === 'function') {
        _prevCloseModal(id);
    } else {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    }
};
