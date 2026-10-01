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
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}?v={{ time() }}">
</head>
<body class="auth-body">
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
