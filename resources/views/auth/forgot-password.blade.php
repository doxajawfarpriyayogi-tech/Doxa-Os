<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password (Step 1 of 3) — Doxa Business OS</title>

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

    <div class="login-card-wrap">
        <div class="login-glass-card">
            <!-- Header -->
            <div style="text-align: center;">
                <img src="{{ asset('assets/images/apple-touch-icon.png') }}?v={{ time() }}" alt="Doxa Infotech" class="login-brand-logo">
                <div>
                    <span class="step-progress-badge"><i class="fa-solid fa-paper-plane"></i> Step 1 of 3 · Email Verification</span>
                </div>
                <h1 class="login-title">Forgot Password?</h1>
                <p class="login-subtitle">Enter your registered email — we'll send you a 6-digit OTP.</p>
            </div>

            <!-- Toast Notifications Partial (Auto-hides in 3s) -->
            @include('admin.partials.toast-container')

            <!-- Form -->
            <form method="POST" action="{{ route('password.send-otp') }}" style="display: flex; flex-direction: column; gap: 18px;">
                @csrf
                <div class="form-group-custom">
                    <label class="form-label-custom">Email Address <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-envelope input-icon-left"></i>
                        <input type="email" name="email" class="form-control-custom" placeholder="Enter your registered email address" value="{{ old('email') }}" required autofocus autocomplete="off">
                    </div>
                </div>

                <button type="submit" class="btn-form-submit" style="width: 100%; justify-content: center; padding: 13px 20px; font-size: 14.5px;">
                    <i class="fa-solid fa-paper-plane" style="margin-right: 6px;"></i> Send 6-Digit OTP
                </button>
            </form>

            <!-- Back to Login -->
            <div style="margin-top: 22px; text-align: center; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 16px;">
                <a href="{{ route('login') }}" style="font-size: 13px; color: #818CF8; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-arrow-left" style="font-size: 11px;"></i> Back to Sign In
                </a>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/js/form-validator.js') }}?v={{ time() }}"></script>
</body>
</html>
