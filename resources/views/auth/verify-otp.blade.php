<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP (Step 2 of 3) — Doxa Business OS</title>

    <!-- Favicons & App Icons -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <!-- Master Typography & Fonts Partial -->
    @include('admin.partials.font')
    
    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Master Stylesheets with Cache Buster -->
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/buttons.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/forms.css') }}?v={{ time() }}">

    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}?v={{ time() }}">
    <link rel="stylesheet" href="{{ asset('assets/css/form-validator.css') }}?v={{ time() }}">
</head>
<body class="auth-body">
<div class="login-mesh-bg"></div>

<div class="card-wrap">
    <div class="glass-card">
        <!-- Header -->
        <div style="text-align: center; margin-bottom: 20px;">
            <img src="{{ asset('assets/images/apple-touch-icon.png') }}?v={{ time() }}" alt="Doxa Infotech" class="login-brand-logo">
            <div>
                <span class="step-progress-badge"><i class="fa-solid fa-shield-halved"></i> Step 2 of 3 · Verify Code</span>
            </div>
            <h1 class="login-title">Enter 6-Digit OTP</h1>
            <p class="login-subtitle">We sent a 6-digit verification code to your email.</p>
        </div>

        <!-- Toast Notifications Partial (Auto-hides in 3s) -->
        @include('admin.partials.toast-container')

        <!-- Email Badge with Change Option -->
        <div class="email-sent-badge">
            <div style="display: flex; align-items: center; gap: 8px; overflow: hidden;">
                <i class="fa-regular fa-envelope" style="color: #818CF8; font-size: 15px;"></i>
                <span style="font-size: 12.5px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">
                    Sent to: <strong>{{ $email }}</strong>
                </span>
            </div>
            <a href="{{ route('password.forgot') }}" style="color: #818CF8; font-size: 12px; font-weight: 700; text-decoration: none; white-space: nowrap; margin-left: 8px;">
                Change
            </a>
        </div>

        <!-- Dedicated OTP Verification Form -->
        <form method="POST" action="{{ route('password.otp.verify') }}" id="otpForm" style="display: flex; flex-direction: column; gap: 18px;">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">

            <div>
                <label style="color: #E2E8F0; font-size: 13px; font-weight: 600; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center;">
                    <span>Security Code <span style="color: #F87171;">*</span></span>
                    <span style="font-size: 11px; color: #94A3B8; font-weight: 500;">Expires in 10 mins</span>
                </label>

                <!-- 6 Separate Input Boxes -->
                <div class="otp-inputs" id="otpBoxes">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d0" autocomplete="off" autofocus>
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d1" autocomplete="off">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d2" autocomplete="off">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d3" autocomplete="off">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d4" autocomplete="off">
                    <input type="text" class="otp-digit" maxlength="1" inputmode="numeric" pattern="[0-9]" id="d5" autocomplete="off">
                </div>

                <!-- Hidden combined 6-digit OTP -->
                <input type="hidden" name="otp" id="otpHidden" value="">

                <!-- Resend Timer & Button -->
                <div style="text-align: center; margin-top: 12px; font-size: 12.5px; color: #94A3B8;">
                    <span id="resendTimerText">
                        Didn't receive code? Resend in <strong id="resendCountdown" style="color: #818CF8;">60</strong>s
                    </span>
                    <a href="javascript:void(0)" id="resendLink" onclick="document.getElementById('resendForm').submit();" style="display: none; color: #818CF8; font-weight: 700; text-decoration: none;">
                        <i class="fa-solid fa-rotate-right"></i> Resend OTP Code
                    </a>
                </div>
            </div>

            <button type="submit" class="btn-form-submit" id="verifyBtn" style="width: 100%; justify-content: center; padding: 13px 20px; font-size: 14.5px;">
                Verify Code & Proceed <i class="fa-solid fa-arrow-right" style="margin-left: 6px;"></i>
            </button>
        </form>

        <!-- Hidden form for Resend OTP action -->
        <form method="POST" action="{{ route('password.send-otp') }}" id="resendForm" style="display: none;">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
        </form>

        <!-- Back to Sign In -->
        <div style="margin-top: 22px; text-align: center; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 16px;">
            <a href="{{ route('login') }}" style="font-size: 13px; color: #818CF8; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-arrow-left" style="font-size: 11px;"></i> Back to Sign In
            </a>
        </div>
    </div>
</div>

<script>
// ---- OTP Box Auto-Advance & Sync ----
const digits = [0,1,2,3,4,5].map(i => document.getElementById('d' + i));
const otpHidden = document.getElementById('otpHidden');
const otpForm = document.getElementById('otpForm');

digits.forEach((el, i) => {
    el.addEventListener('input', function() {
        const val = this.value.replace(/\D/g, '');
        this.value = val;
        if (val) {
            this.classList.add('filled');
            if (i < 5) {
                digits[i + 1].focus();
            }
        } else {
            this.classList.remove('filled');
        }
        syncOtp();
        
        if (otpHidden.value.length === 6) {
            setTimeout(() => {
                otpForm.submit();
            }, 150);
        }
    });

    el.addEventListener('keydown', function(e) {
        if (e.key === 'Backspace' && !this.value && i > 0) {
            digits[i - 1].focus();
            digits[i - 1].value = '';
            digits[i - 1].classList.remove('filled');
            syncOtp();
        }
    });

    el.addEventListener('paste', function(e) {
        e.preventDefault();
        const pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
        pasted.split('').forEach((ch, idx) => {
            if (digits[idx]) {
                digits[idx].value = ch;
                digits[idx].classList.add('filled');
            }
        });
        syncOtp();
        if (pasted.length >= 6) {
            digits[5].focus();
            setTimeout(() => { otpForm.submit(); }, 150);
        } else if (pasted.length > 0) {
            digits[Math.min(pasted.length, 5)].focus();
        }
    });
});

function syncOtp() {
    otpHidden.value = digits.map(d => d.value).join('');
}

otpForm.addEventListener('submit', function(e) {
    syncOtp();
    if (otpHidden.value.length < 6) {
        e.preventDefault();
        alert('Please enter all 6 digits of the OTP code.');
        const emptyIdx = digits.findIndex(d => !d.value);
        if (emptyIdx !== -1) digits[emptyIdx].focus();
    }
});

// ---- Resend OTP 60s Countdown ----
let seconds = 60;
const countdownEl = document.getElementById('resendCountdown');
const timerText = document.getElementById('resendTimerText');
const resendLink = document.getElementById('resendLink');

const timer = setInterval(() => {
    seconds--;
    if (countdownEl) countdownEl.textContent = seconds;
    if (seconds <= 0) {
        clearInterval(timer);
        if (timerText) timerText.style.display = 'none';
        if (resendLink) resendLink.style.display = 'inline-block';
    }
}, 1000);

if (digits[0]) digits[0].focus();
</script>
<script src="{{ asset('assets/js/form-validator.js') }}?v={{ time() }}"></script>
</body>
</html>
