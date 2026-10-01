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
            padding: 16px 14px;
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
            overflow-y: auto;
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

        .login-card-wrap {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 430px;
            margin: auto 0;
        }

        .login-glass-card {
            background: rgba(13, 17, 28, 0.86);
            backdrop-filter: blur(28px);
            -webkit-backdrop-filter: blur(28px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            padding: 24px 26px 20px 26px;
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
                transform: scale(1.05);
                box-shadow: 0 0 30px rgba(236, 72, 153, 0.7), 0 0 50px rgba(217, 70, 239, 0.45);
                border-color: rgba(236, 72, 153, 0.85);
            }
            66% {
                transform: scale(1.02);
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
            width: 68px;
            height: 68px;
            border-radius: 16px;
            object-fit: cover;
            margin-bottom: 8px;
            border: 2px solid rgba(99, 102, 241, 0.6);
            background: #090D16;
            animation: logoBlinkGlow 2.8s ease-in-out infinite alternate;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            cursor: pointer;
        }

        .login-brand-logo:hover {
            transform: scale(1.08) rotate(2deg);
            animation-play-state: paused;
            box-shadow: 0 0 45px rgba(236, 72, 153, 0.9), 0 0 70px rgba(99, 102, 241, 0.7);
        }

        .login-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 19px;
            font-weight: 800;
            background: linear-gradient(135deg, #FFFFFF 40%, #C7D2FE 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0 0 2px 0;
            letter-spacing: -0.02em;
        }

        .login-subtitle {
            font-size: 12px;
            color: #94A3B8;
            margin: 0 0 16px 0;
        }

        .form-label-custom {
            color: #E2E8F0 !important;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 5px;
            display: block;
        }

        .form-control-custom {
            background: rgba(20, 26, 42, 0.8) !important;
            border: 1.5px solid rgba(255, 255, 255, 0.14) !important;
            color: #FFFFFF !important;
            border-radius: 11px;
            padding: 10px 14px 10px 38px !important;
            font-size: 13.5px;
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
            font-size: 14px;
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
            font-size: 13.5px;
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
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.25s ease;
        }

        .btn-form-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(99, 102, 241, 0.6) !important;
            background: linear-gradient(135deg, #4338CA 0%, #4F46E5 50%, #7C3AED 100%) !important;
        }

        .role-select-custom {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-color: rgba(20, 26, 42, 0.85) !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23818CF8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2.5' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 14px;
            padding-right: 36px !important;
            cursor: pointer;
            color: #CBD5E1 !important;
            font-weight: 500;
        }

        .role-select-custom:focus {
            color: #FFFFFF !important;
        }

        .role-select-custom option {
            background: #0B1120;
            color: #F8FAFC;
            padding: 8px 12px;
        }
    </style>
</head>
<body>
    <div class="login-mesh-bg"></div>

    <div class="login-card-wrap">
        <div class="login-glass-card">
            <!-- Brand Logo & Header -->
            <div style="text-align: center;">
                <img src="{{ asset('assets/images/apple-touch-icon.png') }}?v={{ time() }}" alt="Doxa Infotech" class="login-brand-logo">
                <h1 class="login-title">DOXA BUSINESS OS</h1>
                <p class="login-subtitle">Zero-Trust Multi-Business Operating System</p>
            </div>

            <!-- Toast Notifications Partial (Auto-hides in 3s) -->
            @include('admin.partials.toast-container')

            <!-- Login Form -->
            <form method="POST" action="{{ route('login.post') }}" style="display: flex; flex-direction: column; gap: 13px;">
                @csrf

                <!-- Email or Phone -->
                <div class="form-group-custom">
                    <label class="form-label-custom">Email or Phone Number <span class="required-star">*</span></label>
                    <div class="input-with-icon-wrap">
                        <i class="fa-regular fa-envelope input-icon-left"></i>
                        <input type="text" name="email_or_phone" id="loginField" class="form-control-custom"
                            placeholder="Enter your email or phone" value="{{ old('email_or_phone', old('login')) }}" required autofocus autocomplete="off">
                    </div>
                </div>

                <!-- Password -->
                <div class="form-group-custom">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                        <label class="form-label-custom" style="margin-bottom: 0;">Password <span class="required-star">*</span></label>
                        <a href="{{ route('password.forgot') }}" style="font-size: 11.5px; color: #818CF8; font-weight: 600; text-decoration: none; transition: color 0.2s ease;">
                            Forgot Password?
                        </a>
                    </div>
                    <div class="input-with-icon-wrap" style="position: relative;">
                        <i class="fa-solid fa-lock input-icon-left"></i>
                        <input type="password" name="password" id="passwordField" class="form-control-custom"
                            placeholder="Enter your password" required autocomplete="new-password" style="padding-right: 40px;">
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
                    <i class="fa-solid fa-right-to-bracket" style="margin-right: 6px;"></i> Sign In to Business OS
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
                            <option value="swethamary22022005@gmail.com|Admin123">👑 Super Admin</option>
                            <option value="head.marketing.867@doxaos.local|Admin123">📢 Marketing Admin</option>
                            <option value="developer@doxaos.local|Admin123">💻 Backend Dev Head</option>
                            <option value="frontend.head@doxaos.local|Admin123">🎨 Frontend Dev Head</option>
                            <option value="telecaller@doxaos.local|Admin123">📞 Telecalling Staff</option>
                            <option value="accounts@doxaos.local|Admin123">💰 Accounts Staff</option>
                            <option value="sales@doxaos.local|Admin123">💼 Sales Team</option>
                            <option value="testing@doxaos.local|Admin123">🧪 Testing Team</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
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
            if (parts.length === 2) {
                selectRole(parts[0], parts[1]);
            }
        }

        function selectRole(login, pass) {
            const loginField = document.getElementById('loginField');
            const passField = document.getElementById('passwordField');
            loginField.value = login;
            passField.value = pass;

            // Highlight fields briefly to give visual feedback
            loginField.style.borderColor = '#818CF8';
            passField.style.borderColor = '#818CF8';
            setTimeout(() => {
                loginField.style.borderColor = '';
                passField.style.borderColor = '';
            }, 1000);

            if (window.showToast) {
                window.showToast('Credentials loaded for: ' + login, 'info', 2500);
            }
        }

        // Auto-reload if page was restored from back/forward cache to prevent expired CSRF tokens
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
