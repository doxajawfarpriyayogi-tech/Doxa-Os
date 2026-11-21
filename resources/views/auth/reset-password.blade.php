<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password (Step 3 of 3) — Doxa Business OS</title>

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
                <span class="step-progress-badge"><i class="fa-solid fa-circle-check"></i> Step 3 of 3 · Set Password</span>
            </div>
            <h1 class="login-title">Create New Password</h1>
            <p class="login-subtitle">Your OTP is verified. Please choose a new secure password.</p>
        </div>

        <!-- Toast Notifications Partial (Auto-hides in 3s) -->
        @include('admin.partials.toast-container')

        <!-- Verified Account Info -->
        <div class="verified-user-badge">
            <i class="fa-solid fa-user-check" style="font-size: 16px;"></i>
            <span style="font-size: 12.5px;">
                Resetting password for: <strong>{{ $email }}</strong>
            </span>
        </div>

        <!-- Dedicated Password Reset Form -->
        <form method="POST" action="{{ route('password.reset') }}" id="resetForm" style="display: flex; flex-direction: column; gap: 18px;">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">

            <!-- New Password -->
            <div class="form-group-custom">
                <label class="form-label-custom">New Password <span class="required-star">*</span></label>
                <div class="input-with-icon-wrap" style="position: relative;">
                    <i class="fa-solid fa-lock input-icon-left"></i>
                    <input type="password" name="password" id="newPass" class="form-control-custom"
                        placeholder="Enter minimum 6 characters" required autofocus minlength="6"
                        style="padding-right: 40px;">
                    <button type="button" class="password-toggle-btn" onclick="togglePass('newPass', 'eye1')" tabindex="-1">
                        <i class="fa-regular fa-eye" id="eye1"></i>
                    </button>
                </div>
            </div>

            <!-- Confirm New Password -->
            <div class="form-group-custom">
                <label class="form-label-custom">Confirm New Password <span class="required-star">*</span></label>
                <div class="input-with-icon-wrap" style="position: relative;">
                    <i class="fa-solid fa-shield-check input-icon-left" style="font-size: 13px;"></i>
                    <input type="password" name="password_confirmation" id="confPass" class="form-control-custom"
                        placeholder="Re-enter your new password" required minlength="6"
                        style="padding-right: 40px;">
                    <button type="button" class="password-toggle-btn" onclick="togglePass('confPass', 'eye2')" tabindex="-1">
                        <i class="fa-regular fa-eye" id="eye2"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-form-submit" style="width: 100%; justify-content: center; padding: 13px 20px; font-size: 14.5px;">
                <i class="fa-solid fa-key" style="margin-right: 6px;"></i> Update Password & Sign In
            </button>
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
function togglePass(fieldId, iconId) {
    const f = document.getElementById(fieldId);
    const ico = document.getElementById(iconId);
    if (f.type === 'password') {
        f.type = 'text';
        ico.className = 'fa-regular fa-eye-slash';
    } else {
        f.type = 'password';
        ico.className = 'fa-regular fa-eye';
    }
}
</script>
<script src="{{ asset('assets/js/form-validator.js') }}?v={{ time() }}"></script>
</body>
</html>
