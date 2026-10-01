/**
 * ==========================================================================
 * DOXA / NEXUS BUSINESS OS — DYNAMIC TAX & TOTALS CALCULATOR
 * Used in Quotation Builder & GST Invoicing Modules
 * ==========================================================================
 */

window.recalculateTotals = function () {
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
