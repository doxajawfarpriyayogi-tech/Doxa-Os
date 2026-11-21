/**
 * ==========================================================================
 * DOXA OS — REAL-TIME DEADLINE ALARM & REMINDER ALERT ENGINE
 * Plays synthesized audio chime, requests OS desktop notification,
 * and displays an interactive deadline modal when a reminder reaches its due time.
 * ==========================================================================
 */
(function () {
    let checkInterval = null;
    let isChecking = false;
    const dismissedThisSession = {};

    // 1. Play Synthesized Chime Bell using Web Audio API
    function playDeadlineChime() {
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();
            const now = ctx.currentTime;

            // First Bell (Chime Up)
            const osc1 = ctx.createOscillator();
            const gain1 = ctx.createGain();
            osc1.type = 'sine';
            osc1.frequency.setValueAtTime(587.33, now); // D5
            osc1.frequency.setValueAtTime(880, now + 0.12); // A5
            gain1.gain.setValueAtTime(0.3, now);
            gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.5);
            osc1.connect(gain1);
            gain1.connect(ctx.destination);
            osc1.start(now);
            osc1.stop(now + 0.5);

            // Second Bell (Harmonic Echo)
            const osc2 = ctx.createOscillator();
            const gain2 = ctx.createGain();
            osc2.type = 'sine';
            osc2.frequency.setValueAtTime(1046.50, now + 0.28); // C6
            osc2.frequency.setValueAtTime(1318.51, now + 0.42); // E6
            gain2.gain.setValueAtTime(0.35, now + 0.28);
            gain2.gain.exponentialRampToValueAtTime(0.001, now + 0.95);
            osc2.connect(gain2);
            gain2.connect(ctx.destination);
            osc2.start(now + 0.28);
            osc2.stop(now + 0.95);
        } catch (e) {
            console.log('[DoxaAlarm] Audio chime not allowed yet:', e.message);
        }
    }

    // 2. Native OS Desktop Notification
    function showDesktopNotification(item) {
        if (!('Notification' in window)) return;

        if (Notification.permission === 'granted') {
            try {
                const n = new Notification('⏰ DOXA OS Deadline Alert!', {
                    body: `${item.title} (${item.type_label || 'Reminder'})\nAssigned to: ${item.user_name}\nDue: ${item.remind_at}`,
                    icon: '/Project/DoxaOs/public/assets/images/doxa_favicon.ico',
                    requireInteraction: true
                });
                n.onclick = function () {
                    window.focus();
                    window.location.href = '/Project/DoxaOs/admin/reminders';
                };
            } catch (e) {}
        } else if (Notification.permission !== 'denied') {
            Notification.requestPermission();
        }
    }

    // 3. Render Floating Modal Alert
    function triggerDeadlineModal(item) {
        if (document.getElementById(`deadlineModal_${item.id}`)) return;

        playDeadlineChime();
        showDesktopNotification(item);

        const modal = document.createElement('div');
        modal.id = `deadlineModal_${item.id}`;
        modal.className = 'doxa-deadline-overlay';
        modal.style.cssText = `
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            animation: fadeInDeadline 0.25s ease-out;
        `;

        modal.innerHTML = `
            <style>
                @keyframes fadeInDeadline { from { opacity: 0; transform: scale(0.96); } to { opacity: 1; transform: scale(1); } }
                @keyframes pulseGlowRed { 0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.5); } 70% { box-shadow: 0 0 0 16px rgba(239, 68, 68, 0); } 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); } }
            </style>
            <div style="background: #FFFFFF; border-radius: 20px; width: 100%; max-width: 520px; box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.4); overflow: hidden; border: 2px solid ${item.is_overdue ? '#EF4444' : '#F59E0B'};">
                <!-- Header with pulsating alarm icon -->
                <div style="background: ${item.is_overdue ? 'linear-gradient(135deg, #DC2626 0%, #991B1B 100%)' : 'linear-gradient(135deg, #4F46E5 0%, #3730A3 100%)'}; padding: 22px 24px; color: #FFFFFF; display: flex; align-items: center; gap: 14px; position: relative;">
                    <div style="width: 48px; height: 48px; border-radius: 14px; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 22px; animation: pulseGlowRed 1.8s infinite;">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <div>
                        <div style="font-size: 11px; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; color: #FEE2E2;">
                            ${item.is_overdue ? '⚠️ DEADLINE REACHED (OVERDUE ALERT)' : '⏰ UPCOMING DEADLINE ALERT'}
                        </div>
                        <h3 style="margin: 3px 0 0 0; font-size: 18px; font-weight: 800; font-family: 'Plus Jakarta Sans', sans-serif;">
                            ${escapeHtml(item.title)}
                        </h3>
                    </div>
                </div>

                <!-- Body -->
                <div style="padding: 22px 24px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
                        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 12px;">
                            <span style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block;">Assigned Staff / Head</span>
                            <strong style="font-size: 13.5px; color: #0F172A; display: block; margin-top: 2px;">${escapeHtml(item.user_name)}</strong>
                            <div style="font-size: 11px; color: #4F46E5; font-weight: 700; margin-top: 1px;">${escapeHtml(item.user_role)}</div>
                        </div>

                        <div style="background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 12px;">
                            <span style="font-size: 10.5px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block;">Deadline Schedule</span>
                            <strong style="font-size: 13px; color: ${item.is_overdue ? '#DC2626' : '#0F172A'}; display: block; margin-top: 2px;">
                                ${item.remind_at}
                            </strong>
                            <div style="font-size: 11px; color: #DC2626; font-weight: 700; margin-top: 1px;">
                                ${item.diff_human ? item.diff_human : ''}
                            </div>
                        </div>
                    </div>

                    ${item.lead_name ? `
                        <div style="background: #EEF2FF; border: 1px solid #C7D2FE; border-radius: 10px; padding: 10px 14px; margin-bottom: 12px; font-size: 12.5px; color: #312E81;">
                            <strong>Associated Prospect / Lead:</strong> ${escapeHtml(item.lead_name)} ${item.lead_phone ? '(' + escapeHtml(item.lead_phone) + ')' : ''}
                        </div>
                    ` : ''}

                    ${item.notes ? `
                        <div style="background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 10px; padding: 10px 14px; margin-bottom: 16px; font-size: 12.5px; color: #92400E; line-height: 1.45;">
                            <strong>Notes / Checklist:</strong> ${escapeHtml(item.notes)}
                        </div>
                    ` : ''}

                    <!-- Actions -->
                    <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; border-top: 1px solid #F1F5F9; padding-top: 16px; flex-wrap: wrap;">
                        <button type="button" onclick="dismissDeadlineModal(${item.id})" style="background: #F1F5F9; border: 1px solid #CBD5E1; color: #475569; padding: 9px 15px; border-radius: 9px; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                            Dismiss
                        </button>
                        <button type="button" onclick="snoozeDeadlineModal(${item.id}, '${item.snooze_url}', 10)" style="background: #EEF2FF; border: 1px solid #C7D2FE; color: #4F46E5; padding: 9px 15px; border-radius: 9px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px;">
                            <i class="fa-solid fa-clock-rotate-left"></i> Snooze 10m
                        </button>
                        <button type="button" onclick="completeDeadlineModal(${item.id}, '${item.complete_url}')" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%); border: none; color: #FFFFFF; padding: 9px 18px; border-radius: 9px; font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);">
                            <i class="fa-solid fa-check"></i> Complete Now
                        </button>
                    </div>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
    }

    window.dismissDeadlineModal = function(id) {
        const m = document.getElementById(`deadlineModal_${id}`);
        if (m) m.remove();
        dismissedThisSession[id] = Date.now() + (5 * 60 * 1000); // 5 min delay before alerting again
    };

    window.snoozeDeadlineModal = function(id, snoozeUrl, minutes) {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        fetch(snoozeUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ minutes: minutes })
        })
        .then(res => res.json())
        .then(data => {
            dismissDeadlineModal(id);
            if (window.showToast) {
                window.showToast(`⏰ Snoozed for ${minutes} minutes.`, 'info');
            }
        })
        .catch(() => {
            dismissDeadlineModal(id);
        });
    };

    window.completeDeadlineModal = function(id, completeUrl) {
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        fetch(completeUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                _method: 'PUT',
                status: 'completed'
            })
        })
        .then(() => {
            const m = document.getElementById(`deadlineModal_${id}`);
            if (m) m.remove();
            if (window.showToast) {
                window.showToast('🎉 Reminder marked as completed!', 'success');
            }
            setTimeout(() => {
                if (window.location.pathname.includes('/reminders')) {
                    window.location.reload();
                }
            }, 800);
        })
        .catch(() => {
            dismissDeadlineModal(id);
        });
    };

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // 4. Poller Function
    function checkDueReminders() {
        if (isChecking) return;
        isChecking = true;

        const basePath = window.location.pathname.includes('/Project/DoxaOs') ? '/Project/DoxaOs' : (window.location.pathname.includes('/DoxaOs') ? '/DoxaOs' : '');
        const checkUrl = window.location.origin + basePath + '/admin/reminders/check-due';

        fetch(checkUrl, {
            headers: { 'Accept': 'application/json' }
        })
        .then(res => res.json())
        .then(data => {
            isChecking = false;
            if (data && data.items && data.items.length > 0) {
                const now = Date.now();
                data.items.forEach(item => {
                    const dismissedUntil = dismissedThisSession[item.id] || 0;
                    if (now > dismissedUntil) {
                        triggerDeadlineModal(item);
                    }
                });
            }
        })
        .catch(() => {
            isChecking = false;
        });
    }

    // Start Real-time Monitoring on Page Load
    window.addEventListener('DOMContentLoaded', () => {
        // First check after 1.5 seconds
        setTimeout(checkDueReminders, 1500);

        // Request browser desktop notification permission on first user click
        document.addEventListener('click', function requestPermOnce() {
            if ('Notification' in window && Notification.permission === 'default') {
                Notification.requestPermission();
            }
            document.removeEventListener('click', requestPermOnce);
        }, { once: true });

        // Poll every 20 seconds
        if (!checkInterval) {
            checkInterval = setInterval(checkDueReminders, 20000);
        }
    });
})();
