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
            background: rgba(16, 185, 129, 0.18);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #6EE7B7;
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

        .verified-user-badge {
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.25);
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 13px;
            color: #6EE7B7;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .form-label-custom {
            color: #E2E8F0 !important;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
        }

        .form-control-custom {
            background: rgba(20, 26, 42, 0.8) !important;
            border: 1.5px solid rgba(255, 255, 255, 0.14) !important;
            color: #FFFFFF !important;
            border-radius: 12px;
            padding: 12px 14px 12px 40px !important;
            font-size: 14px;
            transition: all 0.2s ease;
            box-sizing: border-box;
            width: 100%;
        }

        .form-control-custom::placeholder {
            color: #64748B !important;
        }

        .form-control-custom:focus {
            background: rgba(27, 35, 58, 0.95) !important;
            border-color: #818CF8 !important;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.25), 0 0 15px rgba(99, 102, 241, 0.2) !important;
            color: #FFFFFF !important;
        }

        .input-icon-left {
            color: #818CF8 !important;
            font-size: 15px;
        }

        .password-toggle-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #64748B;
            cursor: pointer;
            padding: 4px 6px;
            font-size: 14px;
            transition: color 0.2s ease;
        }

        .password-toggle-btn:hover {
            color: #A5B4FC;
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
</body>
</html>
