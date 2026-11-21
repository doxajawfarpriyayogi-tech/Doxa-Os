<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Doxa Business OS</title>
    
    <!-- Favicons & App Icons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="DoxaOS">
    <meta name="theme-color" content="#090D16">
    <meta name="pwa-sw-url" content="{{ asset('sw.js') }}">
    <meta name="pwa-icon-url" content="{{ asset('android-chrome-192x192.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/pwa.css') }}?v={{ time() }}">
    
    <!-- Master Typography & Fonts Partial -->
    @include('admin.partials.font')
    
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Master Stylesheets with Cache Buster -->
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/forms.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/mobile.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/form-validator.css') }}?v={{ time() }}">
</head>
<body class="auth-body">
    <div class="login-mesh-bg"></div>

    <div class="login-card-wrap">
        <div class="login-glass-card">
            <!-- Brand Logo & Header -->
            <div style="text-align: center;">
                <img src="{{ asset('assets/images/apple-touch-icon.png') }}?v={{ time() }}" alt="Doxa Infotech" class="login-brand-logo" width="64" height="64" style="width: 64px; height: 64px; max-width: 64px; max-height: 64px; border-radius: 14px; object-fit: cover;">
                <h1 class="login-title">DOXA BUSINESS OS</h1>
                <p class="login-subtitle">Zero-Trust Multi-Business Operating System</p>
            </div>

            <!-- Toast Notifications Partial (Auto-hides in 3s) -->
            @include('admin.partials.toast-container')

            <!-- Authentication Method Tabs -->
            <div style="display: flex; background: rgba(255, 255, 255, 0.06); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 10px; padding: 4px; margin-bottom: 16px;">
                <button type="button" id="tabOtpBtn" onclick="switchAuthTab('otp')"
                    style="flex: 1; padding: 9px 12px; border-radius: 7px; border: none; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.25s ease; background: #6366F1; color: #ffffff; display: flex; align-items: center; justify-content: center; gap: 7px;">
                    <i class="fa-solid fa-mobile-screen-button"></i> SMS OTP Sign-In
                </button>
                <button type="button" id="tabPassBtn" onclick="switchAuthTab('password')"
                    style="flex: 1; padding: 9px 12px; border-radius: 7px; border: none; font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.25s ease; background: transparent; color: #94A3B8; display: flex; align-items: center; justify-content: center; gap: 7px;">
                    <i class="fa-solid fa-key"></i> Password
                </button>
            </div>

            <!-- 1. SMS OTP LOGIN FORM -->
            <div id="otpLoginForm" style="display: flex; flex-direction: column; gap: 14px;">
                <!-- Phone or Email Field -->
                <div class="form-group-custom">
                    <label class="form-label-custom">Registered Mobile Number or Email <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap" style="position: relative;">
                        <i class="fa-solid fa-mobile-screen-button input-icon-left"></i>
                        <input type="text" id="otpPhoneField" class="form-control-custom"
                            placeholder="Enter 10-digit mobile number or email" value="{{ old('email_or_phone') }}" required autofocus autocomplete="off" maxlength="60" style="padding-right: 110px;">
                        <button type="button" id="sendOtpBtn" onclick="handleSendOtp()"
                            style="position: absolute; right: 5px; top: 50%; transform: translateY(-50%); background: #6366F1; color: white; border: none; padding: 6px 12px; border-radius: 6px; font-size: 11.5px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 4px; transition: background 0.2s ease;">
                            <span>Send OTP</span>
                        </button>
                    </div>
                </div>

                <!-- OTP Input (Visible after sending) -->
                <div id="otpInputBlock" style="display: none; animation: fadeIn 0.3s ease;">
                    <div class="form-group-custom">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                            <label class="form-label-custom" style="margin-bottom: 0;">6-Digit SMS OTP <span class="required-star">*</span></label>
                            <span id="otpCountdown" style="font-size: 11.5px; color: #818CF8; font-weight: 500;">Valid for 10:00</span>
                        </div>
                        <div class="input-with-icon-wrap">
                            <i class="fa-solid fa-shield-halved input-icon-left"></i>
                            <input type="text" id="otpCodeField" class="form-control-custom"
                                placeholder="Enter 6-digit OTP code" maxlength="6" pattern="[0-9]{6}" autocomplete="one-time-code"
                                style="letter-spacing: 4px; font-weight: 700; font-size: 16px;">
                        </div>
                    </div>
                    <!-- Simulator Demo Helper Notice -->
                    <div id="demoOtpBadge" style="display: none; background: rgba(99, 102, 241, 0.12); border: 1px dashed rgba(129, 140, 248, 0.4); border-radius: 6px; padding: 8px 12px; font-size: 12px; color: #CBD5E1; margin-top: 8px;">
                        <span style="color: #A5B4FC; font-weight: 600;">⚡ SMS Simulator OTP:</span> 
                        <strong id="demoOtpValue" style="color: #38BDF8; font-size: 13px; letter-spacing: 2px;"></strong>
                        <button type="button" onclick="autoFillDemoOtp()" style="margin-left: 8px; background: #4F46E5; border: none; color: white; padding: 2px 7px; border-radius: 4px; font-size: 11px; cursor: pointer;">Auto-fill</button>
                    </div>
                </div>

                <!-- Auto Punch-in Attendance Checkbox -->
                <div style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" id="otp_auto_punchin" value="1" checked
                        style="accent-color: #6366F1; width: 15px; height: 15px; border-radius: 4px; cursor: pointer;">
                    <label for="otp_auto_punchin" style="font-size: 12px; color: #CBD5E1; cursor: pointer; user-select: none;">
                        Auto Punch-in Attendance
                    </label>
                </div>

                <!-- Verify and Sign In Button -->
                <button type="button" id="verifyOtpBtn" onclick="handleVerifyOtp()" class="btn-form-submit" 
                    style="width: 100%; justify-content: center; padding: 11.5px 20px; font-size: 14px; margin-top: 2px;">
                    <i class="fa-solid fa-right-to-bracket" style="margin-right: 6px;"></i> Verify OTP & Sign In
                </button>
            </div>

            <!-- 2. TRADITIONAL PASSWORD LOGIN FORM (OPTIONAL FALLBACK) -->
            <form id="passwordLoginForm" method="POST" action="{{ route('login.post') }}" style="display: none; flex-direction: column; gap: 13px;">
                @csrf

                <!-- Email or Phone -->
                <div class="form-group-custom">
                    <label class="form-label-custom">Email or Phone Number <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-envelope input-icon-left"></i>
                        <input type="text" name="email_or_phone" id="loginField" class="form-control-custom"
                            placeholder="Enter your email or 10-digit phone" value="{{ old('email_or_phone', old('login')) }}" required autocomplete="off">
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group-custom">
                    <label class="form-label-custom">Password <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap" style="position: relative;">
                        <i class="fa-solid fa-lock input-icon-left"></i>
                        <input type="password" name="password" id="passwordField" class="form-control-custom"
                            placeholder="Enter your password" required minlength="4" autocomplete="current-password" style="padding-right: 40px;">
                        <button type="button" class="password-toggle-btn" onclick="togglePass('passwordField', 'toggleIcon')" tabindex="-1">
                            <i class="fa-regular fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Auto Punch-in Attendance Checkbox -->
                <div style="display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="auto_punchin" id="auto_punchin" value="1" checked
                        style="accent-color: #6366F1; width: 15px; height: 15px; border-radius: 4px; cursor: pointer;">
                    <label for="auto_punchin" style="font-size: 12px; color: #CBD5E1; cursor: pointer; user-select: none;">
                        Auto Punch-in Attendance
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-form-submit" style="width: 100%; justify-content: center; padding: 11.5px 20px; font-size: 14px; margin-top: 2px;">
                    <i class="fa-solid fa-right-to-bracket" style="margin-right: 6px;"></i> Sign In with Password
                </button>
            </form>

            <!-- Quick Role Select Dropdown Section -->
            <div style="margin-top: 14px; padding-top: 12px; border-top: 1px solid rgba(255, 255, 255, 0.1);">
                <div class="form-group-custom" style="margin-bottom: 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                        <label class="form-label-custom" for="quickRoleSelect" style="margin-bottom: 0;">
                            Role <span style="font-size: 11px; font-weight: 500; color: #818CF8;">(Quick Sign-In)</span>
                        </label>
                        <span style="font-size: 11px; color: #94A3B8;">Auto-fills credentials</span>
                    </div>
                    <div class="input-with-icon-wrap" style="position: relative;">
                        <i class="fa-solid fa-id-badge input-icon-left"></i>
                        <select id="quickRoleSelect" class="form-control-custom role-select-custom" onchange="handleRoleDropdown(this.value)">
                            <option value="" disabled selected>✨ Select a role to sign in...</option>

                            <optgroup label="👑 Super Admin & Owners">
                                <option value="9840000000|admin@doxaos.com|Admin123">👑 Super Admin (9840000000)</option>
                                <option value="9840000001|swethamary22022005@gmail.com|Admin123">👑 Doxa Owner (9840000001)</option>
                            </optgroup>

                            <optgroup label="👔 Department Heads (Team Leads)">
                                <option value="9840000002|developer@doxaos.local|Admin123">💻 Backend Dev Head - Selva kumar (9840000002)</option>
                                <option value="9840000009|frontend.head@doxaos.local|Admin123">🎨 Frontend Dev Head - Santhosh (9840000009)</option>
                                <option value="9840000006|head.marketing.867@doxaos.local|Admin123">📢 Digital Marketing Head - Saranya (9840000006)</option>
                                <option value="9840000003|telecaller@doxaos.local|Admin123">📞 Telecalling Head - Yogeshwari (9840000003)</option>
                                <option value="9840000004|accounts@doxaos.local|Admin123">💰 Accounts Head - Santhiya (9840000004)</option>
                                <option value="9840000010|sales@doxaos.local|Admin123">💼 Sales Head - Manoj (9840000010)</option>
                                <option value="9840000008|testing@doxaos.local|Admin123">🧪 Testing Head - Sathya (9840000008)</option>
                                <option value="9840000007|support@doxaos.local|Admin123">🎧 Customer Support Head - Karthik (9840000007)</option>
                            </optgroup>

                            <optgroup label="💼 Department Staff (Team Members)">
                                <option value="9840050101|naveen.dev@doxaos.local|password123456">💻 Backend Staff - Swetha (9840050101)</option>
                                <option value="9840050102|lavanya.dev@doxaos.local|password123456">🎨 Frontend Staff - Bavani (9840050102)</option>
                                <option value="9840050103|gokul.dev@doxaos.local|password123456">💻 Backend Staff - Gokulnath (9840050103)</option>
                                <option value="9840020101|siddharth.mkt@doxaos.local|password123456">📢 Digital Marketing Staff - Siddharth (9840020101)</option>
                                <option value="9840020102|keerthana.mkt@doxaos.local|password123456">📢 Digital Marketing Staff - Keerthana (9840020102)</option>
                                <option value="9840030101|malar.tele@doxaos.local|password123456">📞 Telecalling Staff - Malar (9840030101)</option>
                                <option value="9840040101|ramesh.acc@doxaos.local|password123456">💰 Accounts Staff - Ramesh (9840040101)</option>
                                <option value="9840070101|sanjay.sales@doxaos.local|password123456">💼 Sales Staff - Sanjay (9840070101)</option>
                                <option value="9840060101|vignesh.qa@doxaos.local|password123456">🧪 Testing Staff - Vignesh (9840060101)</option>
                            </optgroup>

                            <optgroup label="🎓 Interns">
                                <option value="9840050104|shalini.dev.intern@doxaos.local|password123456">💻 Backend Intern - Priya (9840050104)</option>
                                <option value="9840050105|ajith.dev.intern@doxaos.local|password123456">💻 Backend Intern - Jawfar (9840050105)</option>
                                <option value="9840050106|sneha.dev.intern@doxaos.local|password123456">🎨 Frontend Intern - Sathya (9840050106)</option>
                                <option value="9840050107|rinosa.dev.intern@doxaos.local|password123456">🎨 Frontend Intern - Rinosa Shafrin (9840050107)</option>
                                <option value="9840020104|nivetha.mkt.intern@doxaos.local|password123456">📢 Digital Marketing Intern - Nivetha (9840020104)</option>
                                <option value="9840020105|pradeep.mkt.intern@doxaos.local|password123456">📢 Digital Marketing Intern - Pradeep (9840020105)</option>
                                <option value="9840020106|swathi.mkt.intern@doxaos.local|password123456">📢 Digital Marketing Intern - Swathi (9840020106)</option>
                                <option value="9840030104|ashwin.tele.intern@doxaos.local|password123456">📞 Telecalling Intern - Aamina (9840030104)</option>
                                <option value="9840030105|janani.tele.intern@doxaos.local|password123456">📞 Telecalling Intern - Yasmine (9840030105)</option>
                                <option value="9840030106|vijay.tele.intern@doxaos.local|password123456">📞 Telecalling Intern - Helsi (9840030106)</option>
                                <option value="9840040104|pavithra.acc.intern@doxaos.local|password123456">💰 Accounts Intern - Pavithra (9840040104)</option>
                                <option value="9840040105|madhan.acc.intern@doxaos.local|password123456">💰 Accounts Intern - Madhan (9840040105)</option>
                                <option value="9840070104|surya.sales.intern@doxaos.local|password123456">💼 Sales Intern - Surya (9840070104)</option>
                                <option value="9840070105|monisha.sales.intern@doxaos.local|password123456">💼 Sales Intern - Monisha (9840070105)</option>
                                <option value="9840060104|rohit.qa.intern@doxaos.local|password123456">🧪 Testing Intern - Rohit (9840060104)</option>
                                <option value="9840060105|sandhya.qa.intern@doxaos.local|password123456">🧪 Testing Intern - Sandhya (9840060105)</option>
                                <option value="9840080104|abinaya.support.intern@doxaos.local|password123456">🎧 Support Intern - Abinaya (9840080104)</option>
                            </optgroup>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentAuthMode = 'otp';
        let latestReceivedOtp = '';

        function switchAuthTab(mode) {
            currentAuthMode = mode;
            const tabOtpBtn = document.getElementById('tabOtpBtn');
            const tabPassBtn = document.getElementById('tabPassBtn');
            const otpForm = document.getElementById('otpLoginForm');
            const passForm = document.getElementById('passwordLoginForm');

            if (mode === 'otp') {
                tabOtpBtn.style.background = '#6366F1';
                tabOtpBtn.style.color = '#ffffff';
                tabPassBtn.style.background = 'transparent';
                tabPassBtn.style.color = '#94A3B8';
                otpForm.style.display = 'flex';
                passForm.style.display = 'none';
            } else {
                tabPassBtn.style.background = '#6366F1';
                tabPassBtn.style.color = '#ffffff';
                tabOtpBtn.style.background = 'transparent';
                tabOtpBtn.style.color = '#94A3B8';
                passForm.style.display = 'flex';
                otpForm.style.display = 'none';
            }
        }

        // Real-time phone/email smart limiter (prevents entering 30 digits)
        document.addEventListener('DOMContentLoaded', () => {
            const phoneEl = document.getElementById('otpPhoneField');
            if (phoneEl) {
                phoneEl.addEventListener('input', function() {
                    const val = this.value;
                    // If user enters purely numbers, limit to exactly 10 digits
                    if (/^\d+$/.test(val)) {
                        if (val.length > 10) {
                            this.value = val.slice(0, 10);
                        }
                    }
                    if (window.DoxaValidator) window.DoxaValidator.clearInvalid(this);
                });
            }

            const otpField = document.getElementById('otpCodeField');
            if (otpField) {
                otpField.addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '').slice(0, 6);
                    if (window.DoxaValidator) window.DoxaValidator.clearInvalid(this);
                });
            }
        });

        async function handleSendOtp() {
            const inputEl = document.getElementById('otpPhoneField');
            const phoneInput = inputEl.value.trim();
            const sendBtn = document.getElementById('sendOtpBtn');

            // 1. Required Check
            if (!phoneInput) {
                if (window.DoxaValidator) window.DoxaValidator.markInvalid(inputEl, 'Registered mobile number or email is required.');
                if (window.showToast) window.showToast('Please enter your mobile number or email.', 'warning');
                inputEl.focus();
                return;
            }

            // 2. Format Validation (10-Digit Mobile or Valid Email)
            const isNumeric = /^\d+$/.test(phoneInput);
            if (isNumeric) {
                if (phoneInput.length !== 10) {
                    if (window.DoxaValidator) window.DoxaValidator.markInvalid(inputEl, 'Mobile number must be exactly 10 digits (e.g. 9840000000).');
                    if (window.showToast) window.showToast('Mobile number must be exactly 10 digits.', 'warning');
                    inputEl.focus();
                    return;
                }
            } else {
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(phoneInput)) {
                    if (window.DoxaValidator) window.DoxaValidator.markInvalid(inputEl, 'Please enter a valid email address (e.g. name@company.com).');
                    if (window.showToast) window.showToast('Invalid email address format.', 'warning');
                    inputEl.focus();
                    return;
                }
            }

            if (window.DoxaValidator) window.DoxaValidator.clearInvalid(inputEl);

            sendBtn.disabled = true;
            sendBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Sending...';

            try {
                const response = await fetch('{{ route("login.send-otp") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email_or_phone: phoneInput })
                });

                const data = await response.json();

                if (response.ok && data.status === 'success') {
                    if (window.showToast) window.showToast(data.message, 'success', 4000);
                    document.getElementById('otpInputBlock').style.display = 'block';
                    document.getElementById('otpCodeField').focus();

                    if (data.demo_otp) {
                        latestReceivedOtp = data.demo_otp;
                        document.getElementById('demoOtpBadge').style.display = 'block';
                        document.getElementById('demoOtpValue').innerText = data.demo_otp;
                        document.getElementById('otpCodeField').value = data.demo_otp;
                    }

                    sendBtn.innerHTML = '<i class="fa-solid fa-check"></i> Sent';
                    setTimeout(() => {
                        sendBtn.disabled = false;
                        sendBtn.innerHTML = 'Resend OTP';
                    }, 10000);
                } else {
                    if (window.showToast) window.showToast(data.message || 'Failed to send OTP.', 'error');
                    if (window.DoxaValidator) window.DoxaValidator.markInvalid(inputEl, data.message || 'Account not found with this mobile or email.');
                    sendBtn.disabled = false;
                    sendBtn.innerHTML = 'Send OTP';
                }
            } catch (err) {
                if (window.showToast) window.showToast('Connection error sending OTP.', 'error');
                sendBtn.disabled = false;
                sendBtn.innerHTML = 'Send OTP';
            }
        }

        async function handleVerifyOtp() {
            const phoneEl = document.getElementById('otpPhoneField');
            const phoneInput = phoneEl.value.trim();
            const otpEl = document.getElementById('otpCodeField');
            const otpCode = otpEl.value.trim();
            const autoPunchin = document.getElementById('otp_auto_punchin').checked;
            const verifyBtn = document.getElementById('verifyOtpBtn');

            if (!phoneInput) {
                if (window.DoxaValidator) window.DoxaValidator.markInvalid(phoneEl, 'Registered mobile number or email is required.');
                phoneEl.focus();
                return;
            }

            if (!otpCode || otpCode.length !== 6 || !/^\d{6}$/.test(otpCode)) {
                if (window.DoxaValidator) window.DoxaValidator.markInvalid(otpEl, 'Please enter the complete 6-digit OTP code.');
                if (window.showToast) window.showToast('Please enter the 6-digit OTP code.', 'warning');
                otpEl.focus();
                return;
            }

            if (window.DoxaValidator) {
                window.DoxaValidator.clearInvalid(phoneEl);
                window.DoxaValidator.clearInvalid(otpEl);
            }

            verifyBtn.disabled = true;
            verifyBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Verifying OTP...';

            try {
                const response = await fetch('{{ route("login.verify-otp") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email_or_phone: phoneInput,
                        otp: otpCode,
                        auto_punchin: autoPunchin
                    })
                });

                const data = await response.json();

                if (response.ok && data.status === 'success') {
                    if (window.showToast) window.showToast(data.message, 'success', 2000);
                    setTimeout(() => {
                        window.location.href = data.redirect || '{{ route("admin.dashboard") }}';
                    }, 500);
                } else {
                    if (window.showToast) window.showToast(data.message || 'Invalid OTP.', 'error');
                    verifyBtn.disabled = false;
                    verifyBtn.innerHTML = '<i class="fa-solid fa-right-to-bracket" style="margin-right: 6px;"></i> Verify OTP & Sign In';
                }
            } catch (err) {
                if (window.showToast) window.showToast('Verification failed. Please check connection.', 'error');
                verifyBtn.disabled = false;
                verifyBtn.innerHTML = '<i class="fa-solid fa-right-to-bracket" style="margin-right: 6px;"></i> Verify OTP & Sign In';
            }
        }

        function autoFillDemoOtp() {
            if (latestReceivedOtp) {
                document.getElementById('otpCodeField').value = latestReceivedOtp;
                if (window.showToast) window.showToast('OTP auto-filled!', 'info', 1500);
            }
        }

        function togglePass(fieldId, iconId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(iconId);
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        function handleRoleDropdown(val) {
            if (!val) return;
            const parts = val.split('|');
            const phone = parts[0];
            const email = parts[1] || parts[0];
            const pass = parts[2] || 'Admin123';

            // Fill OTP field
            const otpField = document.getElementById('otpPhoneField');
            if (otpField) otpField.value = phone;

            // Fill Password fields
            const loginField = document.getElementById('loginField');
            const passField = document.getElementById('passwordField');
            if (loginField) loginField.value = email;
            if (passField) passField.value = pass;

            if (window.showToast) {
                window.showToast('Role credentials loaded for: ' + phone, 'info', 2000);
            }
        }

        // Auto-reload if page was restored from back/forward cache to prevent expired CSRF tokens
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
    <script src="{{ asset('assets/js/pwa-installer.js') }}?v={{ time() }}"></script>
    <script src="{{ asset('assets/js/form-validator.js') }}?v={{ time() }}"></script>
</body>
</html>
