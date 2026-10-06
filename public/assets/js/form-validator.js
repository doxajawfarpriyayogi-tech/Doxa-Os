/**
 * DOXA OS — UNIVERSAL FRONTEND FORM VALIDATION SYSTEM
 * Automatically validates required fields, phones, emails, numbers, and dates
 * with instant visual feedback, shake animations, and error messages.
 */
(function() {
    'use strict';

    // Regex Rules
    const EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const PHONE_REGEX = /^(?:(?:\+|0{0,2})91(\s*[\-]\s*)?|[0]?)?[6789]\d{9}$/; // Standard Indian 10-digit mobile
    const GENERAL_PHONE_REGEX = /^[0-9+\s\-()]{7,15}$/;

    // Helper: Is phone input?
    function isPhoneField(el) {
        const type = el.getAttribute('type') || '';
        const name = (el.getAttribute('name') || '').toLowerCase();
        const id = (el.getAttribute('id') || '').toLowerCase();
        return type === 'tel' || name.includes('phone') || name.includes('mobile') || id.includes('phone') || id.includes('mobile');
    }

    // Helper: Is email input?
    function isEmailField(el) {
        const type = el.getAttribute('type') || '';
        const name = (el.getAttribute('name') || '').toLowerCase();
        const id = (el.getAttribute('id') || '').toLowerCase();
        return type === 'email' || name.includes('email') || id.includes('email');
    }

    // Mark field as Invalid
    function markInvalid(input, message) {
        const wrap = input.closest('.input-with-icon-wrap') || input.closest('.select-with-icon-wrap') || input.closest('.phone-composite-wrap') || input;
        wrap.classList.add('is-invalid-field');
        input.classList.add('is-invalid-field');

        // Shake animation
        wrap.classList.add('shake-field');
        setTimeout(() => wrap.classList.remove('shake-field'), 400);

        // Remove existing error if any
        clearErrorMsg(input);

        // Inject inline error message
        const parentGroup = input.closest('.form-group-custom') || input.parentElement;
        const errDiv = document.createElement('div');
        errDiv.className = 'field-validation-error';
        errDiv.innerHTML = `<i class="fa-solid fa-circle-exclamation"></i> <span>${message}</span>`;
        parentGroup.appendChild(errDiv);

        // Realtime auto-clear on user input
        const clearHandler = function() {
            clearInvalid(input);
            input.removeEventListener('input', clearHandler);
            input.removeEventListener('change', clearHandler);
        };
        input.addEventListener('input', clearHandler);
        input.addEventListener('change', clearHandler);
    }

    // Clear Invalid State
    function clearInvalid(input) {
        const wrap = input.closest('.input-with-icon-wrap') || input.closest('.select-with-icon-wrap') || input.closest('.phone-composite-wrap') || input;
        wrap.classList.remove('is-invalid-field');
        input.classList.remove('is-invalid-field');
        clearErrorMsg(input);
    }

    function clearErrorMsg(input) {
        const parentGroup = input.closest('.form-group-custom') || input.parentElement;
        if (parentGroup) {
            const errs = parentGroup.querySelectorAll('.field-validation-error');
            errs.forEach(e => e.remove());
        }
    }

    // Validate a single field
    function validateField(input) {
        // Skip disabled or hidden inputs
        if (input.disabled || input.type === 'hidden' || input.offsetParent === null) {
            return { valid: true };
        }

        const val = input.value ? input.value.trim() : '';
        const isRequired = input.hasAttribute('required') || 
            (input.closest('.form-group-custom') && input.closest('.form-group-custom').querySelector('.required-star'));

        // 1. Required Check
        if (isRequired && !val) {
            let label = 'This field';
            const labelEl = input.closest('.form-group-custom')?.querySelector('label');
            if (labelEl) {
                label = labelEl.innerText.replace('*', '').trim() || 'This field';
            }
            return { valid: false, message: `${label} is required.` };
        }

        // If field has value, check specific formatting
        if (val) {
            // 2. Email Validation
            if (isEmailField(input)) {
                if (!EMAIL_REGEX.test(val)) {
                    return { valid: false, message: 'Please enter a valid email address (e.g. name@company.com).' };
                }
            }

            // 3. Phone Validation
            if (isPhoneField(input)) {
                const cleanDigits = val.replace(/\D/g, '');
                // Check if user entered numbers
                if (cleanDigits.length > 0) {
                    if (cleanDigits.length < 10) {
                        return { valid: false, message: 'Mobile number must be at least 10 digits.' };
                    }
                    if (cleanDigits.length > 15) {
                        return { valid: false, message: 'Mobile number is too long (maximum 15 digits).' };
                    }
                }
            }

            // 4. Number Min/Max
            if (input.type === 'number') {
                const num = parseFloat(val);
                if (input.hasAttribute('min') && num < parseFloat(input.getAttribute('min'))) {
                    return { valid: false, message: `Minimum value allowed is ${input.getAttribute('min')}.` };
                }
                if (input.hasAttribute('max') && num > parseFloat(input.getAttribute('max'))) {
                    return { valid: false, message: `Maximum value allowed is ${input.getAttribute('max')}.` };
                }
            }

            // 5. Password Confirmation Matching
            if (input.name === 'password_confirmation' || input.id === 'password_confirmation') {
                const form = input.closest('form');
                const passField = form?.querySelector('input[name="password"]') || form?.querySelector('input[type="password"]');
                if (passField && passField.value !== val) {
                    return { valid: false, message: 'Passwords do not match.' };
                }
            }
        }

        return { valid: true };
    }

    // Validate entire form
    function validateForm(form) {
        let isFormValid = true;
        let firstInvalidInput = null;

        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            const res = validateField(input);
            if (!res.valid) {
                isFormValid = false;
                markInvalid(input, res.message);
                if (!firstInvalidInput) {
                    firstInvalidInput = input;
                }
            } else {
                clearInvalid(input);
            }
        });

        if (!isFormValid && firstInvalidInput) {
            firstInvalidInput.focus();
            firstInvalidInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            if (window.showToast) {
                window.showToast('Please correct the highlighted fields before submitting.', 'warning', 3500);
            }
        }

        return isFormValid;
    }

    // Global Form Submission Interceptor
    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (form.tagName !== 'FORM') return;

        // Skip search or opt-out forms
        if (form.getAttribute('method')?.toUpperCase() === 'GET' || form.hasAttribute('data-no-validate')) {
            return;
        }

        if (!validateForm(form)) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    }, true);

    // Smart Phone Input Limiter (prevents typing 30 digits)
    document.addEventListener('input', function(e) {
        const input = e.target;
        if (!input || input.tagName !== 'INPUT') return;

        if (isPhoneField(input)) {
            const val = input.value;
            // If purely digits, cap at 10 digits (or 13 if starts with +91)
            if (/^\d+$/.test(val) && val.length > 10) {
                input.value = val.slice(0, 10);
            }
        }
    });

    // Public API
    window.DoxaValidator = {
        validateForm,
        validateField,
        markInvalid,
        clearInvalid,
        isValidEmail: (val) => EMAIL_REGEX.test(val),
        isValidPhone: (val) => {
            const clean = (val || '').replace(/\D/g, '');
            return clean.length >= 10 && clean.length <= 13;
        }
    };
})();
