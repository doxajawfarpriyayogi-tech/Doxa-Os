/**
 * DOXA OS — UNIVERSAL FRONTEND FORM VALIDATION SYSTEM
 * Automatically validates required fields, phones, emails, passwords, and numbers
 * with real-time visual feedback, shake animations, and red error messages below fields.
 */
(function() {
    'use strict';

    // Regex Rules
    const EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const GENERAL_PHONE_REGEX = /^[0-9+\s\-()]{7,18}$/;

    // Field Label Dictionary for common input names when <label> is absent
    const FIELD_LABEL_MAP = {
        'name': 'Full Name',
        'full_name': 'Full Name',
        'first_name': 'First Name',
        'last_name': 'Last Name',
        'email': 'Email Address',
        'phone': 'Phone Number',
        'mobile': 'Phone Number',
        'password': 'Password',
        'password_confirmation': 'Confirm Password',
        'current_password': 'Current Password',
        'new_password': 'New Password',
        'team_id': 'Operating Team',
        'role_id': 'RBAC Role',
        'department': 'Department',
        'designation': 'Designation',
        'company_name': 'Company Name',
        'title': 'Title',
        'description': 'Description',
        'amount': 'Amount',
        'date': 'Date',
        'start_date': 'Start Date',
        'end_date': 'End Date',
        'due_date': 'Due Date',
        'city': 'City',
        'state': 'State',
        'address': 'Address',
        'status': 'Status',
        'priority': 'Priority',
        'lead_source': 'Lead Source',
        'assigned_to': 'Assigned User'
    };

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

    // Helper: Is dual email or phone input? (e.g. unified login)
    function isDualEmailPhoneField(el) {
        const name = (el.getAttribute('name') || '').toLowerCase();
        const id = (el.getAttribute('id') || '').toLowerCase();
        return name === 'email_or_phone' || name === 'login' || id === 'loginfield' || id === 'otpphonefield';
    }

    // Clean extracted label text
    function cleanLabelText(text) {
        if (!text) return '';
        return text
            .replace(/\*/g, '')
            .replace(/\(required\)/gi, '')
            .replace(/\(optional\)/gi, '')
            .replace(/:$/, '')
            .trim();
    }

    // Intelligent Field Label Detection
    function getFieldLabel(input) {
        // 1. Explicit data-label attribute
        if (input.getAttribute('data-label')) {
            return cleanLabelText(input.getAttribute('data-label'));
        }

        // 2. Associated label via 'for' attribute
        if (input.id) {
            try {
                const labelFor = document.querySelector(`label[for="${input.id}"]`);
                if (labelFor && labelFor.innerText) {
                    const cleaned = cleanLabelText(labelFor.innerText);
                    if (cleaned) return cleaned;
                }
            } catch (e) {}
        }

        // 3. Label inside the direct parent element
        if (input.parentElement) {
            const labelInParent = input.parentElement.querySelector('label');
            if (labelInParent && labelInParent.innerText) {
                const cleaned = cleanLabelText(labelInParent.innerText);
                if (cleaned) return cleaned;
            }
        }

        // 4. Label in closest form-group, grid column, or wrapper
        const container = input.closest('.form-group-custom, .form-group, .col, [class*="col-"], div');
        if (container) {
            const label = container.querySelector('label');
            if (label && label.innerText) {
                // Ensure the label precedes or is related to this input
                const cleaned = cleanLabelText(label.innerText);
                if (cleaned) return cleaned;
            }
        }

        // 5. Placeholder (if not an example like 'e.g. Specialist')
        const placeholder = input.getAttribute('placeholder') || '';
        if (placeholder && !placeholder.toLowerCase().startsWith('e.g.') && !placeholder.toLowerCase().startsWith('enter ')) {
            const cleanPlaceholder = placeholder.replace(/min \d+ characters/i, '').trim();
            if (cleanPlaceholder && cleanPlaceholder.length < 30) {
                return cleanPlaceholder;
            }
        }

        // 6. Map from input name / id
        const rawName = (input.getAttribute('name') || input.id || '').toLowerCase().replace(/\[\]$/, '');
        if (rawName && FIELD_LABEL_MAP[rawName]) {
            return FIELD_LABEL_MAP[rawName];
        }

        // 7. Auto Title-Case from name
        if (rawName) {
            const words = rawName.replace(/_id$/i, '').replace(/[_\-\[\]]+/g, ' ').trim();
            if (words) {
                return words.split(' ').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ');
            }
        }

        return 'This field';
    }

    // Format human-friendly required message: e.g. "Full Name field is required."
    function formatRequiredMessage(label) {
        if (!label || label.toLowerCase() === 'this field') {
            return 'This field is required.';
        }
        const clean = label.trim();
        if (clean.toLowerCase().endsWith('field')) {
            return `${clean} is required.`;
        }
        return `${clean} field is required.`;
    }

    // Get the element below which error message should be anchored
    function getAnchorElement(input) {
        return input.closest('.input-with-icon-wrap, .select-with-icon-wrap, .phone-composite-wrap, .input-group') || input;
    }

    // Mark Field as Invalid
    function markInvalid(input, message) {
        const anchor = getAnchorElement(input);
        
        // Add styling classes
        input.classList.add('is-invalid-field');
        if (anchor !== input) {
            anchor.classList.add('is-invalid-field');
        }

        // Apply direct inline styles to guarantee red visuals regardless of inline styles
        input.style.setProperty('border-color', '#EF4444', 'important');
        input.style.setProperty('background-color', '#FEF2F2', 'important');
        input.style.setProperty('box-shadow', '0 0 0 3px rgba(239, 68, 68, 0.18)', 'important');
        if (anchor !== input) {
            anchor.style.setProperty('border-color', '#EF4444', 'important');
            anchor.style.setProperty('box-shadow', '0 0 0 3px rgba(239, 68, 68, 0.18)', 'important');
        }

        // Shake animation for tactile feedback
        anchor.classList.remove('shake-field');
        void anchor.offsetWidth; // Trigger reflow
        anchor.classList.add('shake-field');
        setTimeout(() => anchor.classList.remove('shake-field'), 400);

        // Remove previous error message
        clearErrorMsg(input);

        // Inject inline red error message directly below the field
        const errDiv = document.createElement('div');
        errDiv.className = 'field-validation-error';
        const fieldKey = input.getAttribute('name') || input.id || '';
        if (fieldKey) {
            errDiv.setAttribute('data-error-for', fieldKey);
        }
        errDiv.innerHTML = `
            <svg style="width:12px;height:12px;flex-shrink:0;fill:#DC2626;" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
            <span>${message}</span>
        `;
        anchor.insertAdjacentElement('afterend', errDiv);

        // Attach live re-validation listener
        attachLiveValidation(input);
    }

    // Clear Invalid State
    function clearInvalid(input) {
        const anchor = getAnchorElement(input);
        
        input.classList.remove('is-invalid-field');
        input.style.removeProperty('border-color');
        input.style.removeProperty('background-color');
        input.style.removeProperty('box-shadow');

        if (anchor !== input) {
            anchor.classList.remove('is-invalid-field');
            anchor.style.removeProperty('border-color');
            anchor.style.removeProperty('box-shadow');
        }

        clearErrorMsg(input);
    }

    // Remove existing error element for a field
    function clearErrorMsg(input) {
        const anchor = getAnchorElement(input);
        const fieldKey = input.getAttribute('name') || input.id || '';

        // Check if next sibling is the error
        if (anchor.nextElementSibling && anchor.nextElementSibling.classList.contains('field-validation-error')) {
            anchor.nextElementSibling.remove();
        }

        // Check by data-error-for inside parent or form
        if (fieldKey) {
            const scope = input.form || input.closest('form') || input.parentElement;
            if (scope) {
                const existing = scope.querySelector(`.field-validation-error[data-error-for="${fieldKey}"]`);
                if (existing) {
                    existing.remove();
                }
            }
        }
    }

    // Attach real-time listener to clear/revalidate as user types
    function attachLiveValidation(input) {
        if (input._hasLiveValidation) return;
        input._hasLiveValidation = true;

        const liveHandler = function() {
            const result = validateField(input);
            if (result.valid) {
                clearInvalid(input);
            }
        };

        input.addEventListener('input', liveHandler);
        input.addEventListener('change', liveHandler);
    }

    // Validate a single field
    function validateField(input) {
        // Skip disabled or hidden inputs or inputs inside hidden containers
        if (input.disabled || input.type === 'hidden' || input.offsetParent === null) {
            return { valid: true };
        }

        const val = input.value !== undefined ? String(input.value).trim() : '';
        const label = getFieldLabel(input);

        // Detect if field is required
        let isRequired = input.hasAttribute('required') || input.required;
        if (!isRequired) {
            const parent = input.closest('.form-group-custom, .form-group, div');
            if (parent && (parent.querySelector('.required-star') || (parent.querySelector('label') && parent.querySelector('label').innerText.includes('*')))) {
                isRequired = true;
            }
        }

        // 1. Required Check
        if (isRequired) {
            if (input.type === 'checkbox') {
                if (!input.checked) {
                    return { valid: false, message: `Please check ${label}.` };
                }
            } else if (input.tagName === 'SELECT') {
                if (!val || val === '' || input.selectedIndex === -1 || (input.selectedIndex === 0 && (input.options[0].value === '' || input.options[0].text.includes('-- Select')))) {
                    return { valid: false, message: formatRequiredMessage(label) };
                }
            } else if (!val) {
                return { valid: false, message: formatRequiredMessage(label) };
            }
        }

        // If field has value, validate formats
        if (val) {
            // Dual Email or Phone Field (e.g. Unified Login)
            if (isDualEmailPhoneField(input)) {
                if (val.includes('@')) {
                    if (!EMAIL_REGEX.test(val)) {
                        return { valid: false, message: 'Please enter a valid email address (e.g. name@company.com).' };
                    }
                } else {
                    const cleanDigits = val.replace(/\D/g, '');
                    if (cleanDigits.length < 10) {
                        return { valid: false, message: 'Mobile number must be at least 10 digits.' };
                    }
                    if (cleanDigits.length > 15) {
                        return { valid: false, message: 'Mobile number cannot exceed 15 digits.' };
                    }
                }
            } else if (isEmailField(input)) {
                // Email Format Validation
                if (!EMAIL_REGEX.test(val)) {
                    return { valid: false, message: 'Please enter a valid email address (e.g. name@company.com).' };
                }
            } else if (isPhoneField(input)) {
                // Phone Number Validation (Standard 10-15 digits)
                const cleanDigits = val.replace(/\D/g, '');
                if (cleanDigits.length > 0 && cleanDigits.length < 10) {
                    return { valid: false, message: 'Mobile number must be at least 10 digits.' };
                }
                if (cleanDigits.length > 15) {
                    return { valid: false, message: 'Mobile number cannot exceed 15 digits.' };
                }
            }

            // Password minimum length check (e.g. Min 6 characters)
            if (input.type === 'password' && input.name === 'password') {
                const placeholder = (input.getAttribute('placeholder') || '').toLowerCase();
                const minLenAttr = parseInt(input.getAttribute('minlength'), 10);
                const minRequired = !isNaN(minLenAttr) ? minLenAttr : (placeholder.includes('min 6') ? 6 : (placeholder.includes('min 8') ? 8 : 0));
                if (minRequired > 0 && val.length < minRequired) {
                    return { valid: false, message: `${label} must be at least ${minRequired} characters.` };
                }
            }

            // Password Confirmation Matching
            if (input.name === 'password_confirmation' || input.id === 'password_confirmation') {
                const form = input.form || input.closest('form');
                const passField = form?.querySelector('input[name="password"]') || form?.querySelector('input[type="password"]');
                if (passField && passField.value !== val) {
                    return { valid: false, message: 'Passwords do not match.' };
                }
            }

            // Number Min/Max Constraints
            if (input.type === 'number') {
                const num = parseFloat(val);
                if (input.hasAttribute('min') && num < parseFloat(input.getAttribute('min'))) {
                    return { valid: false, message: `Minimum allowed value is ${input.getAttribute('min')}.` };
                }
                if (input.hasAttribute('max') && num > parseFloat(input.getAttribute('max'))) {
                    return { valid: false, message: `Maximum allowed value is ${input.getAttribute('max')}.` };
                }
            }

            // URL Validation
            if (input.type === 'url') {
                try {
                    new URL(val);
                } catch (e) {
                    return { valid: false, message: 'Please enter a valid URL (e.g. https://example.com).' };
                }
            }
        }

        return { valid: true };
    }

    // Validate all inputs in a given form
    function validateForm(form) {
        if (!form) return true;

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
            try {
                firstInvalidInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } catch (e) {}

            if (window.showToast) {
                window.showToast('Please correct the highlighted fields before submitting.', 'warning', 3500);
            }
        }

        return isFormValid;
    }

    // Suppress Browser Native Validation & Tooltips
    function applyNoValidate(root = document) {
        const forms = root.querySelectorAll('form');
        forms.forEach(form => {
            if (!form.hasAttribute('data-native-validate')) {
                form.setAttribute('novalidate', 'novalidate');
                form.noValidate = true;
            }
        });
    }

    // Permanently suppress browser native constraint validation tooltips
    document.addEventListener('invalid', function(e) {
        e.preventDefault();
    }, true);

    // Global Form Submission Interceptor
    document.addEventListener('submit', function(e) {
        const form = e.target;
        if (!form || form.tagName !== 'FORM') return;

        // Skip search/filter GET forms or forms explicitly marked with data-no-validate
        if (form.getAttribute('method')?.toUpperCase() === 'GET' || form.hasAttribute('data-no-validate')) {
            return;
        }

        if (!validateForm(form)) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    }, true);

    // Intercept clicks on submit buttons
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('button[type="submit"], input[type="submit"], .btn-form-submit');
        if (!btn) return;

        const form = btn.form || btn.closest('form');
        if (!form) return;

        if (form.getAttribute('method')?.toUpperCase() === 'GET' || form.hasAttribute('data-no-validate')) {
            return;
        }

        // If form is not valid, stop click immediately
        if (!validateForm(form)) {
            e.preventDefault();
            e.stopPropagation();
            return false;
        }
    }, true);

    // Intercept programmatic form.submit() calls across the app
    if (typeof HTMLFormElement !== 'undefined') {
        const originalSubmit = HTMLFormElement.prototype.submit;
        HTMLFormElement.prototype.submit = function() {
            if (this.getAttribute('method')?.toUpperCase() === 'GET' || this.hasAttribute('data-no-validate')) {
                return originalSubmit.call(this);
            }
            if (!validateForm(this)) {
                return false;
            }
            return originalSubmit.call(this);
        };
    }

    // Blur listener: Highlight invalid field when user leaves it empty/invalid
    document.addEventListener('blur', function(e) {
        const input = e.target;
        if (!input || !['INPUT', 'SELECT', 'TEXTAREA'].includes(input.tagName)) return;
        if (input.type === 'hidden' || input.type === 'submit' || input.type === 'button') return;

        // Only validate on blur if field has been touched or is inside a submitted form
        const res = validateField(input);
        if (!res.valid) {
            // If field has a value or was marked invalid before, show error
            if (input.value || input.classList.contains('is-invalid-field')) {
                markInvalid(input, res.message);
            }
        } else {
            clearInvalid(input);
        }
    }, true);

    // Smart Phone Input Limiter (prevents typing 30 digits)
    document.addEventListener('input', function(e) {
        const input = e.target;
        if (!input || input.tagName !== 'INPUT') return;

        if (isPhoneField(input)) {
            const val = input.value;
            if (/^\d+$/.test(val) && val.length > 10) {
                input.value = val.slice(0, 10);
            }
        }
    });

    // Auto-apply novalidate to all present and future forms (modals, ajax renders)
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => applyNoValidate(document));
    } else {
        applyNoValidate(document);
    }

    // MutationObserver to catch dynamically injected forms / modals
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                if (node.nodeType === Node.ELEMENT_NODE) {
                    if (node.tagName === 'FORM') {
                        node.setAttribute('novalidate', 'novalidate');
                        node.noValidate = true;
                    } else if (node.querySelectorAll) {
                        applyNoValidate(node);
                    }
                }
            });
        });
    });

    if (document.body) {
        observer.observe(document.body, { childList: true, subtree: true });
    } else {
        window.addEventListener('DOMContentLoaded', () => {
            observer.observe(document.body, { childList: true, subtree: true });
        });
    }

    // Public API
    window.DoxaValidator = {
        validateForm,
        validateField,
        markInvalid,
        clearInvalid,
        formatRequiredMessage,
        getFieldLabel,
        isValidEmail: (val) => EMAIL_REGEX.test(val),
        isValidPhone: (val) => {
            const clean = (val || '').replace(/\D/g, '');
            return clean.length >= 10 && clean.length <= 15;
        }
    };
})();
