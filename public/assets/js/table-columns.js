/**
 * ==========================================================================
 * DOXA BUSINESS OS — COLUMN VISIBILITY MANAGER (table-columns.js)
 * Real-time Show/Hide Table Columns with LocalStorage Persistence
 * ==========================================================================
 */

document.addEventListener('DOMContentLoaded', function () {
    initColumnManagers();
});

function initColumnManagers() {
    const dropdownWraps = document.querySelectorAll('.manage-cols-dropdown-wrap');
    
    dropdownWraps.forEach(wrap => {
        const btn = wrap.querySelector('.btn-manage-cols');
        const popover = wrap.querySelector('.manage-cols-popover');
        const tableId = wrap.getAttribute('data-table-id') || 'doxa-table';
        const table = document.getElementById(tableId) || document.querySelector('.' + tableId) || document.querySelector('.doxa-table');
        
        if (!btn || !popover || !table) return;

        // Toggle dropdown popover
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const isOpen = popover.classList.contains('show');
            // Close all other popovers
            document.querySelectorAll('.manage-cols-popover.show').forEach(p => p.classList.remove('show'));
            if (!isOpen) {
                popover.classList.add('show');
                btn.classList.add('active');
            } else {
                popover.classList.remove('show');
                btn.classList.remove('active');
            }
        });

        // Prevent closing when clicking inside popover
        popover.addEventListener('click', function (e) {
            e.stopPropagation();
        });

        // Load saved state from localStorage
        const storageKey = 'doxa_cols_v2_' + tableId;
        const savedState = JSON.parse(localStorage.getItem(storageKey) || '{}');

        // Checkboxes change event
        const checkboxes = popover.querySelectorAll('input[type="checkbox"][data-col]');
        checkboxes.forEach(cb => {
            const colKey = cb.getAttribute('data-col');
            
            // Apply saved state if exists, otherwise respect initial checkbox state
            if (savedState[colKey] !== undefined) {
                cb.checked = savedState[colKey];
            }
            toggleColumnVisibility(table, colKey, cb.checked);

            cb.addEventListener('change', function () {
                toggleColumnVisibility(table, colKey, this.checked);
                
                // Save to localStorage
                savedState[colKey] = this.checked;
                localStorage.setItem(storageKey, JSON.stringify(savedState));
            });
        });

        // Reset Columns button
        const resetBtn = popover.querySelector('.btn-reset-cols');
        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                localStorage.removeItem(storageKey);
                checkboxes.forEach(cb => {
                    const colKey = cb.getAttribute('data-col');
                    const defaultVisible = (colKey !== 'code' && colKey !== 'role');
                    cb.checked = defaultVisible;
                    toggleColumnVisibility(table, colKey, defaultVisible);
                });
            });
        }
    });

    // Close on outside click
    document.addEventListener('click', function () {
        document.querySelectorAll('.manage-cols-popover.show').forEach(p => p.classList.remove('show'));
        document.querySelectorAll('.btn-manage-cols.active').forEach(b => b.classList.remove('active'));
    });
}

function toggleColumnVisibility(table, colKey, isVisible) {
    if (!table) return;
    const cells = table.querySelectorAll(`[data-col="${colKey}"]`);
    cells.forEach(cell => {
        if (isVisible) {
            cell.classList.remove('col-hidden');
        } else {
            cell.classList.add('col-hidden');
        }
    });
}
