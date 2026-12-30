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
                document.documentElement.classList.add('sidebar-is-collapsed');
            } else {
                sidebar.classList.remove('collapsed');
                document.documentElement.classList.remove('sidebar-is-collapsed');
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
                document.documentElement.classList.toggle('sidebar-is-collapsed', isNowCollapsed);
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

        // Preserve sidebar scroll position across page navigation
        if (sidebar) {
            const savedSidebarScroll = sessionStorage.getItem('doxa-sidebar-scroll');
            if (savedSidebarScroll !== null) {
                sidebar.scrollTop = parseInt(savedSidebarScroll, 10) || 0;
            } else {
                const activeNavItem = sidebar.querySelector('.nav-menu-item.active, .nav-item-top.active');
                if (activeNavItem) {
                    activeNavItem.scrollIntoView({ block: 'nearest' });
                }
            }

            sidebar.addEventListener('scroll', () => {
                sessionStorage.setItem('doxa-sidebar-scroll', String(sidebar.scrollTop));
            }, { passive: true });
        }

        // Auto-close mobile drawer & save scroll position when navigation link is clicked
        document.querySelectorAll('.sidebar .nav-item-top, .sidebar a.nav-menu-item, .sidebar .sidebar-help-card a').forEach(link => {
            link.addEventListener('click', () => {
                if (sidebar) {
                    sessionStorage.setItem('doxa-sidebar-scroll', String(sidebar.scrollTop));
                }
                if (window.innerWidth <= 991) {
                    closeMobileSidebarNavigation();
                }
            });
        });

        // ----------------------------------------------------------------------
        // Universal Instant Live Table Search Engine
        // ----------------------------------------------------------------------
        initUniversalLiveSearch();

        // ----------------------------------------------------------------------
        // Global Omni-Live Topbar Search Engine ("keela list aaganum")
        // ----------------------------------------------------------------------
        initGlobalOmniSearch();
    });

    function initGlobalOmniSearch() {
        const wrap = document.getElementById('topbarOmniSearchWrap');
        if (!wrap) return;

        const input = document.getElementById('globalOmniSearchInput');
        const dropdown = document.getElementById('globalSearchDropdown');
        const inner = document.getElementById('globalSearchDropdownInner');
        const clearBtn = document.getElementById('globalSearchClearBtn');
        const spinner = document.getElementById('globalSearchSpinner');
        const searchUrl = wrap.getAttribute('data-search-url') || '/admin/global-search';

        if (!input || !dropdown || !inner) return;

        let debounceTimer = null;
        let selectedIndex = -1;
        let currentAbort = null;

        // Keyboard shortcut: '/' or 'Ctrl+K' / 'Cmd+K' to focus
        document.addEventListener('keydown', function (e) {
            if ((e.key === '/' || ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k')) &&
                document.activeElement !== input &&
                !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
                e.preventDefault();
                input.focus();
                input.select();
            } else if (e.key === 'Escape' && dropdown.style.display !== 'none') {
                closeDropdown();
            }
        });

        // Typing in the input
        input.addEventListener('input', function () {
            const query = this.value.trim();
            if (clearBtn) clearBtn.style.display = query ? 'flex' : 'none';

            if (query.length < 1) {
                closeDropdown();
                return;
            }

            clearTimeout(debounceTimer);
            if (spinner) spinner.style.display = 'block';

            debounceTimer = setTimeout(() => {
                fetchResults(query);
            }, 180);
        });

        // Clear button
        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                input.value = '';
                clearBtn.style.display = 'none';
                closeDropdown();
                input.focus();
            });
        }

        // Click outside to close
        document.addEventListener('click', function (e) {
            if (!wrap.contains(e.target)) {
                closeDropdown();
            }
        });

        // Focus again if input has value
        input.addEventListener('focus', function () {
            if (this.value.trim().length >= 1 && inner.children.length > 0) {
                dropdown.style.display = 'block';
            }
        });

        // Keyboard navigation (ArrowDown, ArrowUp, Enter)
        input.addEventListener('keydown', function (e) {
            const items = dropdown.querySelectorAll('.search-result-item');
            if (dropdown.style.display === 'none' || items.length === 0) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                selectedIndex = (selectedIndex + 1) % items.length;
                updateSelection(items);
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                selectedIndex = (selectedIndex - 1 + items.length) % items.length;
                updateSelection(items);
            } else if (e.key === 'Enter') {
                if (selectedIndex >= 0 && items[selectedIndex]) {
                    e.preventDefault();
                    window.location.href = items[selectedIndex].href;
                }
            }
        });

        function updateSelection(items) {
            items.forEach((item, idx) => {
                if (idx === selectedIndex) {
                    item.classList.add('selected');
                    item.scrollIntoView({ block: 'nearest' });
                } else {
                    item.classList.remove('selected');
                }
            });
        }

        function closeDropdown() {
            dropdown.style.display = 'none';
            selectedIndex = -1;
            if (spinner) spinner.style.display = 'none';
        }

        function fetchResults(query) {
            if (currentAbort) {
                currentAbort.abort();
            }
            currentAbort = new AbortController();

            const url = searchUrl + '?q=' + encodeURIComponent(query);

            fetch(url, {
                signal: currentAbort.signal,
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (spinner) spinner.style.display = 'none';
                renderDropdown(data, query);
            })
            .catch(err => {
                if (err.name !== 'AbortError') {
                    if (spinner) spinner.style.display = 'none';
                }
            });
        }

        function renderDropdown(data, query) {
            selectedIndex = -1;
            const categories = data.categories || {};
            const keys = Object.keys(categories);

            if (keys.length === 0 || data.total === 0) {
                inner.innerHTML = `
                    <div style="text-align: center; padding: 28px 16px; color: #94A3B8;">
                        <i class="fa-solid fa-magnifying-glass" style="font-size: 26px; margin-bottom: 8px; opacity: 0.4; display: block;"></i>
                        <div style="font-weight: 700; font-size: 13px; color: #475569;">No results found for "${escapeHtml(query)}"</div>
                        <div style="font-size: 11.5px; margin-top: 4px;">Try searching by project, staff name, lead, task or invoice number.</div>
                    </div>
                `;
                dropdown.style.display = 'block';
                return;
            }

            let html = '';
            keys.forEach(catName => {
                const list = categories[catName];
                if (!list || list.length === 0) return;

                html += `<div class="search-category-group">`;
                html += `<div class="search-category-title"><i class="fa-solid fa-folder-open" style="font-size: 10px;"></i> ${escapeHtml(catName)} <span style="font-size: 9px; opacity: 0.7;">(${list.length})</span></div>`;

                list.forEach(item => {
                    const icon = item.icon || 'fa-solid fa-arrow-up-right-from-square';
                    const badge = item.badge ? `<span class="search-item-badge" style="background: rgba(99, 102, 241, 0.12); color: ${item.badge_color || '#6366F1'};">${escapeHtml(item.badge)}</span>` : '';

                    html += `
                        <a href="${item.url}" class="search-result-item" title="${escapeHtml(item.title)}">
                            <div class="search-item-icon-box" style="background: rgba(99, 102, 241, 0.1); color: ${item.badge_color || '#6366F1'};">
                                <i class="${icon}"></i>
                            </div>
                            <div class="search-item-content">
                                <div class="search-item-title">${escapeHtml(item.title)}</div>
                                <div class="search-item-sub">${escapeHtml(item.subtitle)}</div>
                            </div>
                            ${badge}
                        </a>
                    `;
                });

                html += `</div>`;
            });

            html += `
                <div class="search-dropdown-footer">
                    <span>${data.total} results found</span>
                    <span style="font-size: 10px; opacity: 0.8;">Navigate: <strong style="font-family: monospace;">↑ ↓</strong> Select: <strong style="font-family: monospace;">↵</strong> Close: <strong style="font-family: monospace;">ESC</strong></span>
                </div>
            `;

            inner.innerHTML = html;
            dropdown.style.display = 'block';
        }
    }

    function initUniversalLiveSearch() {
        const searchInputs = document.querySelectorAll('.table-search-input, input[name="search"], input[type="search"], #hrTableSearch, input[id*="tableSearch" i], input[id*="TableSearch" i]');

        searchInputs.forEach(input => {
            if (input.id === 'globalOmniSearchInput') return; // Do not process global topbar input here

            input.setAttribute('autocomplete', 'off');
            input.setAttribute('autocorrect', 'off');
            input.setAttribute('spellcheck', 'false');

            input.addEventListener('input', function () {
                const query = this.value.toLowerCase().trim();
                
                // Find associated table in the current card, wrapper, or page
                let container = this.closest('.doxa-table-toolbar')?.parentElement || 
                                this.closest('.table-container') || 
                                this.closest('.glass-panel') ||
                                this.closest('.doxa-table-container') ||
                                this.closest('form')?.parentElement ||
                                document;
                let table = container.querySelector('.doxa-table, .glass-table, .table, table');
                if (!table) return;

                const tbody = table.querySelector('tbody');
                if (!tbody) return;

                const rows = tbody.querySelectorAll('tr:not(.live-search-empty-row):not(.table-empty-row)');
                let visibleCount = 0;

                rows.forEach(row => {
                    const rowText = (row.innerText || row.textContent).toLowerCase();
                    if (!query || rowText.includes(query)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Check or toggle empty row
                let emptyRow = tbody.querySelector('.live-search-empty-row');
                if (query && visibleCount === 0) {
                    if (!emptyRow) {
                        emptyRow = document.createElement('tr');
                        emptyRow.className = 'live-search-empty-row';
                        const colCount = table.querySelectorAll('thead th').length || 7;
                        emptyRow.innerHTML = `<td colspan="${colCount}" style="text-align: center; padding: 32px 16px; color: #94A3B8; font-size: 13px;">
                            <i class="fa-solid fa-magnifying-glass" style="font-size: 24px; margin-bottom: 8px; display: block; opacity: 0.5;"></i>
                            No matching records found for "<strong style="color: #475569;">${escapeHtml(query)}</strong>"
                        </td>`;
                        tbody.appendChild(emptyRow);
                    } else {
                        emptyRow.style.display = '';
                        emptyRow.querySelector('strong').innerText = query;
                    }
                } else if (emptyRow) {
                    emptyRow.style.display = 'none';
                }
            });

            // Enter key submits the parent form if full server-side search across all paginated pages is wanted
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    const form = this.closest('form');
                    if (form) {
                        form.submit();
                    }
                }
            });
        });
    }

    function escapeHtml(str) {
        if (!str) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    // --------------------------------------------------------------------------
    // Remove Anti-FOUC preload transition suppression smoothly on load
    // --------------------------------------------------------------------------
    function removePreload() {
        if (document.documentElement.classList.contains('preload')) {
            requestAnimationFrame(function() {
                document.documentElement.classList.remove('preload');
            });
        }
    }
    if (document.readyState === 'complete') {
        removePreload();
    } else {
        window.addEventListener('load', removePreload);
        setTimeout(removePreload, 800);
    }
})();
