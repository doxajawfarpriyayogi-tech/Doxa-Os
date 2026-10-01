/**
 * ==========================================================================
 * DOXA / NEXUS BUSINESS OS — UNIFIED MASTER JAVASCRIPT APPLICATION SCRIPT
 * Zero-Trust Multi-Business Operating System
 * ==========================================================================
 */

(function () {
    'use strict';

    // --------------------------------------------------------------------------
    // 1. Modal & Dialog Controller
    // --------------------------------------------------------------------------
    window.openModal = window.openModal || function (id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'flex';
        }
    };

    window.closeModal = window.closeModal || function (id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.style.display = 'none';
        }
    };

    // --------------------------------------------------------------------------
    // 2. Authentication & Demo Quick-Login Helper
    // --------------------------------------------------------------------------
    window.setCredentials = window.setCredentials || function (user, pass) {
        const emailInput = document.getElementById('email_input');
        const passwordInput = document.getElementById('password_input');

        if (emailInput) emailInput.value = user;
        if (passwordInput) passwordInput.value = pass;
    };

    // --------------------------------------------------------------------------
    // 3. Web Dialer Simulator & Telephony
    // --------------------------------------------------------------------------
    window.openDialer = window.openDialer || function (phone, name, leadId) {
        const dialerScreen = document.getElementById('dialer-target-phone');
        const dialerName = document.getElementById('dialer-target-name');
        const leadIdInput = document.getElementById('dialer-lead-id');
        const modal = document.getElementById('dialer-modal');

        if (dialerScreen && phone) dialerScreen.innerText = phone;
        if (dialerName && name) dialerName.innerText = name;
        if (leadIdInput && leadId) leadIdInput.value = leadId;
        if (modal) modal.style.display = 'flex';
    };

    // --------------------------------------------------------------------------
    // 4. Dynamic Quotation & Invoice Item Row Calculator
    // --------------------------------------------------------------------------
    window.recalculateTotals = window.recalculateTotals || function () {
        let subtotal = 0;
        let cgst = 0;
        let sgst = 0;
        let igst = 0;

        const rows = document.querySelectorAll('.item-row');
        const isInterState = document.getElementById('is_interstate')?.checked || false;

        rows.forEach(row => {
            const qty = parseFloat(row.querySelector('.item-qty')?.value || 0);
            const price = parseFloat(row.querySelector('.item-price')?.value || 0);
            const disc = parseFloat(row.querySelector('.item-disc')?.value || 0);
            const gstRate = parseFloat(row.querySelector('.item-gst')?.value || 18);

            const gross = qty * price;
            const taxable = gross - (gross * (disc / 100));
            subtotal += taxable;

            if (isInterState) {
                igst += taxable * (gstRate / 100);
            } else {
                cgst += taxable * ((gstRate / 2) / 100);
                sgst += taxable * ((gstRate / 2) / 100);
            }

            const totalField = row.querySelector('.item-row-total');
            if (totalField) {
                totalField.innerText = '₹' + (taxable + (taxable * (gstRate / 100))).toFixed(2);
            }
        });

        const discAmount = parseFloat(document.getElementById('overall_discount')?.value || 0);
        const taxableTotal = Math.max(0, subtotal - discAmount);
        const grandTotal = taxableTotal + cgst + sgst + igst;

        if (document.getElementById('calc-subtotal')) {
            document.getElementById('calc-subtotal').innerText = '₹' + subtotal.toFixed(2);
        }
        if (document.getElementById('calc-cgst')) {
            document.getElementById('calc-cgst').innerText = '₹' + cgst.toFixed(2);
        }
        if (document.getElementById('calc-sgst')) {
            document.getElementById('calc-sgst').innerText = '₹' + sgst.toFixed(2);
        }
        if (document.getElementById('calc-igst')) {
            document.getElementById('calc-igst').innerText = '₹' + igst.toFixed(2);
        }
        if (document.getElementById('calc-grand-total')) {
            document.getElementById('calc-grand-total').innerText = '₹' + grandTotal.toFixed(2);
        }
    };

    // --------------------------------------------------------------------------
    // 5. Staff Heartbeat & Live Idle Activity Tracker
    // --------------------------------------------------------------------------
    document.addEventListener('DOMContentLoaded', () => {
        let userActive = true;
        let idleTimer = null;

        function resetActivity() {
            userActive = true;
            clearTimeout(idleTimer);
            idleTimer = setTimeout(() => {
                userActive = false;
            }, 180000); // 3 minutes of inactivity marks user as idle
        }

        window.addEventListener('mousemove', resetActivity);
        window.addEventListener('keydown', resetActivity);
        window.addEventListener('scroll', resetActivity);
        window.addEventListener('click', resetActivity);

        // Initial setup
        resetActivity();

        // 30-Second Attendance Ping to backend
        setInterval(() => {
            const tokenMeta = document.querySelector('meta[name="csrf-token"]');
            const token = tokenMeta ? tokenMeta.getAttribute('content') : '';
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
                // Silently ignore if network drop or session closed
            });
        }, 30000);

        // --------------------------------------------------------------------------
        // 6. Sidebar Accordion Navigation Controller & Toggle System
        // --------------------------------------------------------------------------
        const sidebar = document.getElementById('mainSidebar') || document.querySelector('.sidebar');
        const sidebarCollapseBtn = document.getElementById('sidebarCollapseBtn') || document.querySelector('.sidebar-collapse-btn');
        const topbarHamburgerBtn = document.getElementById('topbarHamburgerBtn');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        // Restore saved desktop collapsed state
        if (sidebar && window.innerWidth > 991) {
            const isSavedCollapsed = localStorage.getItem('doxa-sidebar-collapsed') === 'true';
            if (isSavedCollapsed) {
                sidebar.classList.add('collapsed');
            }
        }

        function toggleSidebarNavigation() {
            if (!sidebar) return;
            if (window.innerWidth <= 991) {
                // Mobile: toggle slide-in drawer
                const isOpen = sidebar.classList.toggle('mobile-open');
                if (sidebarBackdrop) {
                    sidebarBackdrop.classList.toggle('active', isOpen);
                }
            } else {
                // Desktop: toggle compact icon mode
                const isNowCollapsed = sidebar.classList.toggle('collapsed');
                localStorage.setItem('doxa-sidebar-collapsed', isNowCollapsed ? 'true' : 'false');
            }
        }

        function closeMobileSidebarNavigation() {
            if (sidebar) {
                sidebar.classList.remove('mobile-open');
            }
            if (sidebarBackdrop) {
                sidebarBackdrop.classList.remove('active');
            }
        }

        if (sidebarCollapseBtn) {
            sidebarCollapseBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                toggleSidebarNavigation();
            });
        }

        if (topbarHamburgerBtn) {
            topbarHamburgerBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                toggleSidebarNavigation();
            });
        }

        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', () => {
                closeMobileSidebarNavigation();
            });
        }

        // Accordion headers
        const navHeaders = document.querySelectorAll('.nav-section-header, .nav-group-header');
        navHeaders.forEach(header => {
            header.addEventListener('click', (e) => {
                e.preventDefault();

                // If sidebar was collapsed on desktop, auto-expand so user can see sub-items
                if (sidebar && sidebar.classList.contains('collapsed') && window.innerWidth > 991) {
                    sidebar.classList.remove('collapsed');
                    localStorage.setItem('doxa-sidebar-collapsed', 'false');
                }

                const currentGroup = header.closest('.nav-section-group, .nav-group');
                if (!currentGroup) return;

                const isAlreadyOpen = currentGroup.classList.contains('open');

                // Accordion behavior: collapse all other open groups
                document.querySelectorAll('.nav-section-group.open, .nav-group.open').forEach(group => {
                    if (group !== currentGroup) {
                        group.classList.remove('open');
                        const btn = group.querySelector('.nav-section-header, .nav-group-header');
                        if (btn) btn.setAttribute('aria-expanded', 'false');
                    }
                });

                // Toggle current group
                if (isAlreadyOpen) {
                    currentGroup.classList.remove('open');
                    header.setAttribute('aria-expanded', 'false');
                } else {
                    currentGroup.classList.add('open');
                    header.setAttribute('aria-expanded', 'true');
                }
            });
        });

        // Auto-close mobile drawer when navigation link is clicked
        document.querySelectorAll('.sidebar .nav-item-top, .sidebar a.nav-menu-item').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 991) {
                    closeMobileSidebarNavigation();
                }
            });
        });
    });
})();
