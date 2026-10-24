/**
 * DOXA OS — PROGRESSIVE WEB APP (PWA) INSTALL CONTROLLER
 * Auto-triggers centered Install App popup modal on Desktop & Mobile.
 */
(function() {
    let deferredPrompt = null;
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches ||
                         window.navigator.standalone === true ||
                         window.matchMedia('(display-mode: window-controls-overlay)').matches;

    const isMobile = /Android|iPhone|iPad|iPod|webOS|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || (window.innerWidth < 768);
    const isDesktop = !isMobile;

    // Check if already running as installed standalone desktop/mobile app
    if (isStandalone) {
        console.log('[DoxaOS PWA] Running as installed standalone app');
        const headerBtn = document.getElementById('topbarInstallBtn');
        if (headerBtn) headerBtn.style.display = 'none';
        return;
    }

    // Register Service Worker
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            const swUrl = window.DOXA_PWA_SW || (document.querySelector('meta[name="pwa-sw-url"]')?.content || '/sw.js');
            navigator.serviceWorker.register(swUrl, { scope: './' })
                .then(reg => {
                    console.log('[DoxaOS PWA] Service Worker registered:', reg.scope);
                })
                .catch(err => {
                    console.log('[DoxaOS PWA] Service Worker info:', err.message);
                });
        });
    }

    // Capture Chrome / Edge beforeinstallprompt event
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        window.deferredPWAInstallPrompt = e;
        console.log('[DoxaOS PWA] beforeinstallprompt captured');

        // Check if popup should auto-show
        checkAndAutoShowPopup();
    });

    // Auto-show popup on page load if not dismissed in this session
    window.addEventListener('DOMContentLoaded', () => {
        setTimeout(checkAndAutoShowPopup, 1200);
    });

    function checkAndAutoShowPopup() {
        if (isStandalone) return;
        const dismissed = sessionStorage.getItem('doxa_pwa_dismissed');
        if (!dismissed) {
            openInstallAppPopup();
        }
    }

    // Open Centered Install App Popup Modal
    window.openInstallAppPopup = function() {
        if (document.getElementById('pwaInstallPopupModal') || isStandalone) return;

        const iconUrl = document.querySelector('meta[name="pwa-icon-url"]')?.content || '/android-chrome-192x192.png';

        const modal = document.createElement('div');
        modal.id = 'pwaInstallPopupModal';
        modal.className = 'pwa-desktop-modal-overlay';
        modal.innerHTML = `
            <div class="pwa-desktop-modal-card" style="max-width: 480px;">
                <!-- Header with App Logo -->
                <div style="background: linear-gradient(135deg, #4F46E5 0%, #3730A3 100%); padding: 24px 24px 18px 24px; text-align: center; color: white; position: relative;">
                    <button type="button" class="pwa-desktop-modal-close" onclick="closeInstallPopup()" title="Close" style="position: absolute; top: 14px; right: 14px;">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                    <div style="width: 58px; height: 58px; margin: 0 auto 12px auto; border-radius: 14px; background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 24px rgba(0,0,0,0.25); overflow: hidden;">
                        <img src="${iconUrl}" alt="DOXA OS" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h3 style="font-size: 19px; font-weight: 800; margin: 0 0 5px 0; color: #FFFFFF; letter-spacing: -0.01em;">
                        Install DOXA OS ${isDesktop ? 'Desktop App' : ''}
                    </h3>
                    <p style="font-size: 12.5px; color: #E0E7FF; margin: 0; line-height: 1.4;">
                        ${isDesktop ? 'Run in a dedicated Windows app window with desktop shortcut' : 'Add to home screen for 1-tap mobile access'}
                    </p>
                </div>

                <!-- Body with benefits -->
                <div class="pwa-desktop-modal-body" style="padding: 22px 24px;">
                    <div style="display: flex; flex-direction: column; gap: 11px; margin-bottom: 20px;">
                        <div style="display: flex; align-items: flex-start; gap: 10px; font-size: 13px; color: #334155;">
                            <i class="fa-solid fa-circle-check" style="color: #10B981; font-size: 15px; margin-top: 2px;"></i>
                            <span><strong>1-Click Desktop Icon:</strong> Instant launch from your Windows Desktop &amp; Taskbar.</span>
                        </div>
                        <div style="display: flex; align-items: flex-start; gap: 10px; font-size: 13px; color: #334155;">
                            <i class="fa-solid fa-circle-check" style="color: #10B981; font-size: 15px; margin-top: 2px;"></i>
                            <span><strong>Borderless App Window:</strong> Clean experience without browser tabs or address bar.</span>
                        </div>
                        <div style="display: flex; align-items: flex-start; gap: 10px; font-size: 13px; color: #334155;">
                            <i class="fa-solid fa-circle-check" style="color: #10B981; font-size: 15px; margin-top: 2px;"></i>
                            <span><strong>Faster Speed:</strong> Instant caching and smooth navigation.</span>
                        </div>
                    </div>

                    <div id="pwaAddressBarHint" style="display: none; background: #EEF2FF; border: 1px solid #C7D2FE; border-radius: 10px; padding: 12px 14px; margin-bottom: 16px; font-size: 12px; color: #312E81; line-height: 1.45;">
                        <div style="display: flex; align-items: center; gap: 7px; margin-bottom: 4px; font-weight: 700;">
                            <i class="fa-solid fa-arrow-pointer" style="color: #4F46E5;"></i> Install from Browser Address Bar:
                        </div>
                        Click the <span class="pwa-highlight-kbd"><i class="fa-solid fa-download"></i> Install</span> or <span class="pwa-highlight-kbd">⊕</span> icon on the top-right of your Chrome / Edge address bar, or click Menu (⋮) &rarr; "Save and share" &rarr; "Install DOXA OS".
                    </div>

                    <!-- Action buttons -->
                    <div style="display: flex; gap: 8px; align-items: center; justify-content: flex-end; border-top: 1px solid #E2E8F0; padding-top: 16px; flex-wrap: wrap;">
                        <button type="button" onclick="closeInstallPopup()" style="background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; padding: 9px 14px; border-radius: 9px; font-size: 12.5px; font-weight: 600; cursor: pointer; transition: background 0.15s ease;">
                            Maybe Later
                        </button>
                        <a id="pwaDownloadExeLink" href="#" download="DoxaOS-Installer.exe" style="background: linear-gradient(135deg, #10B981 0%, #059669 100%); color: #FFF; padding: 9px 16px; border-radius: 9px; font-size: 12.5px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);">
                            <i class="fa-brands fa-windows"></i> Download Standalone .EXE
                        </a>
                        <button type="button" class="pwa-btn-primary" id="pwaPopupInstallBtn" onclick="executeInstallFromPopup()" style="padding: 9px 16px; font-size: 12.5px;">
                            <i class="fa-solid fa-download"></i> Install App
                        </button>
                    </div>
                </div>
            </div>
        `;

        const basePath = window.location.pathname.includes('/Project/DoxaOs') ? '/Project/DoxaOs' : (window.location.pathname.includes('/DoxaOs') ? '/DoxaOs' : '');
        const exeUrl = window.location.origin + basePath + '/downloads/DoxaOS-Installer.exe';
        setTimeout(() => {
            const link = document.getElementById('pwaDownloadExeLink');
            if (link) link.href = exeUrl;
        }, 50);

        document.body.appendChild(modal);

        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeInstallPopup();
        });
    };

    window.closeInstallPopup = function() {
        const m = document.getElementById('pwaInstallPopupModal');
        if (m) m.remove();
        sessionStorage.setItem('doxa_pwa_dismissed', 'true');
    };

    // Trigger installation from inside popup
    window.executeInstallFromPopup = function() {
        if (deferredPrompt) {
            deferredPrompt.prompt();
            deferredPrompt.userChoice.then((choiceResult) => {
                if (choiceResult.outcome === 'accepted') {
                    console.log('[DoxaOS PWA] User accepted install');
                    closeInstallPopup();
                    if (window.showToast) {
                        window.showToast('DOXA OS is installing on your computer!', 'success', 4000);
                    }
                }
                deferredPrompt = null;
            });
        } else {
            // Prompt not ready, show the visual hint in popup
            const hint = document.getElementById('pwaAddressBarHint');
            if (hint) {
                hint.style.display = 'block';
            }
            if (window.showToast) {
                window.showToast('Click the Install icon (⊕) on the right of your address bar!', 'info', 4000);
            }
        }
    };

    // Master trigger for topbar button
    window.triggerPWAInstall = function() {
        if (deferredPrompt) {
            deferredPrompt.prompt();
            deferredPrompt.userChoice.then((choiceResult) => {
                if (choiceResult.outcome === 'accepted') {
                    closeInstallPopup();
                }
                deferredPrompt = null;
            });
        } else {
            openInstallAppPopup();
        }
    };

    // App installed event listener
    window.addEventListener('appinstalled', () => {
        console.log('[DoxaOS PWA] Installed successfully!');
        closeInstallPopup();
        const headerBtn = document.getElementById('topbarInstallBtn');
        if (headerBtn) headerBtn.style.display = 'none';
        if (window.showToast) {
            window.showToast('🎉 DOXA OS installed successfully as Desktop App!', 'success', 4000);
        }
    });
})();
