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

    <style>
        body {
            margin: 0;
            padding: 20px 16px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: 
                radial-gradient(circle at 12% 15%, rgba(236, 72, 153, 0.22) 0%, transparent 45%),
                radial-gradient(circle at 88% 12%, rgba(34, 197, 94, 0.20) 0%, transparent 42%),
                radial-gradient(circle at 50% 50%, rgba(99, 102, 241, 0.20) 0%, transparent 58%),
                radial-gradient(circle at 85% 85%, rgba(6, 182, 212, 0.22) 0%, transparent 48%),
                radial-gradient(circle at 15% 88%, rgba(139, 92, 246, 0.26) 0%, transparent 52%),
                #070A12;
            font-family: 'Inter', sans-serif;
            position: relative;
            overflow-x: hidden;
            box-sizing: border-box;
        }

        .login-mesh-bg {
            position: fixed;
            inset: 0;
            background-image: 
                radial-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px),
                radial-gradient(rgba(99, 102, 241, 0.18) 1.5px, transparent 1.5px);
            background-size: 28px 28px, 84px 84px;
            opacity: 0.65;
            pointer-events: none;
            z-index: 1;
        }

        .card-wrap {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 460px;
        }

        .glass-card {
            background: rgba(13, 17, 28, 0.84);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 24px;
            padding: 38px 34px;
            box-shadow: 
                0 25px 60px -15px rgba(0, 0, 0, 0.7),
                0 0 45px rgba(99, 102, 241, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.15);
            animation: fadeIn 0.4s ease-out;
        }

        @keyframes logoBlinkGlow {
            0% {
                transform: scale(1);
                box-shadow: 0 0 20px rgba(99, 102, 241, 0.4), 0 0 35px rgba(236, 72, 153, 0.25);
                border-color: rgba(99, 102, 241, 0.6);
            }
            33% {
                transform: scale(1.06);
                box-shadow: 0 0 30px rgba(236, 72, 153, 0.7), 0 0 50px rgba(217, 70, 239, 0.45);
                border-color: rgba(236, 72, 153, 0.85);
            }
            66% {
                transform: scale(1.03);
                box-shadow: 0 0 30px rgba(16, 185, 129, 0.7), 0 0 50px rgba(6, 182, 212, 0.45);
                border-color: rgba(16, 185, 129, 0.85);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 0 20px rgba(99, 102, 241, 0.4), 0 0 35px rgba(236, 72, 153, 0.25);
                border-color: rgba(99, 102, 241, 0.6);
            }
        }

        .login-brand-logo {
            width: 96px;
            height: 96px;
            border-radius: 22px;
            object-fit: cover;
            margin-bottom: 12px;
            border: 2px solid rgba(99, 102, 241, 0.6);
            background: #090D16;
            animation: logoBlinkGlow 2.8s ease-in-out infinite alternate;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
        }

        .login-brand-logo:hover {
            transform: scale(1.12) rotate(3deg);
            animation-play-state: paused;
            box-shadow: 0 0 45px rgba(236, 72, 153, 0.9), 0 0 70px rgba(99, 102, 241, 0.7);
        }

        .step-progress-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(99, 102, 241, 0.18);
            border: 1px solid rgba(99, 102, 241, 0.35);
            color: #A5B4FC;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .login-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 22px;
            font-weight: 800;
            background: linear-gradient(135deg, #FFFFFF 40%, #C7D2FE 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0 0 4px 0;
            letter-spacing: -0.02em;
        }

        .login-subtitle {
            font-size: 13px;
            color: #94A3B8;
            margin: 0 0 20px 0;
        }

        .email-sent-badge {
            background: rgba(22, 29, 48, 0.75);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 13px;
            color: #94A3B8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .email-sent-badge strong {
            color: #F8FAFC;
            word-break: break-all;
        }

        .otp-inputs {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 10px;
            margin: 16px 0 10px 0;
        }
        .otp-digit {
            width: 100%;
            height: 56px;
            text-align: center;
            font-family: 'JetBrains Mono', 'Plus Jakarta Sans', monospace;
            font-size: 24px;
            font-weight: 800;
            color: #FFFFFF;
            background: rgba(20, 26, 44, 0.9);
            border: 2px solid rgba(255, 255, 255, 0.14);
            border-radius: 14px;
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }
        .otp-digit:focus {
            border-color: #818CF8;
            background: rgba(30, 39, 66, 0.95);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.25), 0 0 15px rgba(99, 102, 241, 0.3);
            transform: translateY(-2px);
        }
        .otp-digit.filled {
            border-color: #10B981;
            background: rgba(16, 185, 129, 0.15);
            color: #34D399;
        }

        .btn-form-submit {
            background: linear-gradient(135deg, #4F46E5 0%, #6366F1 50%, #8B5CF6 100%) !important;
            color: #FFFFFF !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            box-shadow: 0 8px 24px rgba(79, 70, 229, 0.45) !important;
            border-radius: 14px;
            font-weight: 700;
            transition: all 0.25s ease;
        }

        .btn-form-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(99, 102, 241, 0.6) !important;
            background: linear-gradient(135deg, #4338CA 0%, #4F46E5 50%, #7C3AED 100%) !important;
        }
    </style>
</head>
<body>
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
</body>
</html>
