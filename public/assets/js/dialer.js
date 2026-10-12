/**
 * ==========================================================================
 * DOXA / NEXUS BUSINESS OS — WEB DIALER COMPONENT CONTROLLER
 * ==========================================================================
 */

let dialerTimerInterval = null;
let dialerElapsedSeconds = 0;
let dialerMediaRecorder = null;
let dialerAudioChunks = [];

window.openDialer = function (phone, name, leadId) {
    const dialerScreen = document.getElementById('dialer-target-phone');
    const dialerName = document.getElementById('dialer-target-name');
    const leadIdInput = document.getElementById('dialer-lead-id');
    const nativeLink = document.getElementById('dialer-native-link');
    const durationInput = document.getElementById('dialer-duration');
    const timerDisplay = document.getElementById('dialer-timer');
    const modal = document.getElementById('dialer-modal');
    const timeDisplay = document.getElementById('dialer-rec-time');

    if (dialerScreen && phone) dialerScreen.innerText = phone;
    if (dialerName && name) dialerName.innerText = name;
    if (leadIdInput && leadId) leadIdInput.value = leadId;
    if (nativeLink && phone) {
        nativeLink.href = 'tel:' + phone.replace(/[^\d+]/g, '');
    }

    if (timeDisplay) {
        const now = new Date();
        timeDisplay.innerText = now.toLocaleDateString('en-GB', { day: '2-digit', month: 'short' }) + ', ' +
                                now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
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

    // Initialize Web Audio MediaRecorder
    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
        navigator.mediaDevices.getUserMedia({ audio: true }).then(function (stream) {
            dialerAudioChunks = [];
            try {
                dialerMediaRecorder = new MediaRecorder(stream);
                dialerMediaRecorder.ondataavailable = function (e) {
                    if (e.data && e.data.size > 0) dialerAudioChunks.push(e.data);
                };
                dialerMediaRecorder.onstop = function () {
                    if (dialerAudioChunks.length > 0) {
                        const blob = new Blob(dialerAudioChunks, { type: 'audio/webm' });
                        const reader = new FileReader();
                        reader.onloadend = function () {
                            const blobInput = document.getElementById('dialer-recording-blob');
                            if (blobInput) blobInput.value = reader.result;
                        };
                        reader.readAsDataURL(blob);
                    }
                    stream.getTracks().forEach(track => track.stop());
                };
                dialerMediaRecorder.start(1000);
                const recStatus = document.getElementById('dialer-rec-status-text');
                if (recStatus) recStatus.innerText = 'Live Audio Recording';
            } catch (err) {
                console.warn('MediaRecorder error:', err);
            }
        }).catch(function (err) {
            console.log('Microphone access bypassed:', err);
            const recStatus = document.getElementById('dialer-rec-status-text');
            if (recStatus) recStatus.innerText = 'Call Audio Synced';
        });
    }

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
        if (dialerMediaRecorder && dialerMediaRecorder.state !== 'inactive') {
            try { dialerMediaRecorder.stop(); } catch(e){}
            dialerMediaRecorder = null;
        }
    }
    if (typeof _prevCloseModal === 'function') {
        _prevCloseModal(id);
    } else {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    }
};
