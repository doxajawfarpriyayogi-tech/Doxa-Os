@extends('layouts.admin')

@section('title', 'System App Config & Smart Cache — Doxa OS')

@section('content')
<div class="content-container">

    <!-- Page Header with Breadcrumb & Quick Actions -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 14px;">
        <div>
            <div style="display: flex; align-items: center; gap: 8px; font-size: 13px; color: #64748B; margin-bottom: 4px;">
                <a href="{{ route('admin.dashboard') }}" style="color: #64748B; text-decoration: none;">Home</a>
                <i class="fa-solid fa-chevron-right" style="font-size: 10px;"></i>
                <span style="color: var(--text-primary); font-weight: 600;">System Settings &amp; Smart Cache</span>
            </div>
            <h1 style="font-family: 'Plus Jakarta Sans', sans-serif; font-size: 24px; font-weight: 800; color: var(--text-primary); margin: 0; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-sliders" style="color: #6366F1;"></i> App Config &amp; Smart Cache Center
            </h1>
        </div>

        <!-- 1-Click Header Quick Cache Clear Button -->
        <div style="display: flex; gap: 10px;">
            <button type="button" onclick="doxaClearCache('all')" class="btn-primary" style="background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%); border-radius: 12px; font-weight: 700; display: flex; align-items: center; gap: 8px; padding: 10px 18px; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.35);">
                <i class="fa-solid fa-bolt" id="btnHeaderBolt"></i>
                <span id="btnHeaderCacheText">⚡ Purge All Smart Cache</span>
            </button>
        </div>
    </div>

    <!-- Diagnostic Health Metric Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
        <div class="card-glass" style="padding: 16px 20px; display: flex; align-items: center; gap: 14px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(99, 102, 241, 0.15); display: flex; align-items: center; justify-content: center; color: #818CF8; font-size: 20px;">
                <i class="fa-brands fa-php"></i>
            </div>
            <div>
                <div style="font-size: 11.5px; color: #64748B; font-weight: 600; text-transform: uppercase;">PHP &amp; Framework</div>
                <div style="font-size: 15px; font-weight: 700; color: var(--text-primary);">v{{ $systemInfo['php_version'] }} · L{{ $systemInfo['laravel_version'] }}</div>
            </div>
        </div>

        <div class="card-glass" style="padding: 16px 20px; display: flex; align-items: center; gap: 14px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(16, 185, 129, 0.15); display: flex; align-items: center; justify-content: center; color: #34D399; font-size: 20px;">
                <i class="fa-solid fa-server"></i>
            </div>
            <div>
                <div style="font-size: 11.5px; color: #64748B; font-weight: 600; text-transform: uppercase;">Environment</div>
                <div style="font-size: 15px; font-weight: 700; color: #10B981;">{{ strtoupper($systemInfo['app_env']) }} (Debug: {{ $systemInfo['app_debug'] }})</div>
            </div>
        </div>

        <div class="card-glass" style="padding: 16px 20px; display: flex; align-items: center; gap: 14px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(245, 158, 11, 0.15); display: flex; align-items: center; justify-content: center; color: #FBBF24; font-size: 20px;">
                <i class="fa-solid fa-bolt-lightning"></i>
            </div>
            <div>
                <div style="font-size: 11.5px; color: #64748B; font-weight: 600; text-transform: uppercase;">Cached Views</div>
                <div style="font-size: 15px; font-weight: 700; color: var(--text-primary);" id="viewCountText">{{ $systemInfo['views_cached'] }} Files</div>
            </div>
        </div>

        <div class="card-glass" style="padding: 16px 20px; display: flex; align-items: center; gap: 14px;">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: rgba(6, 182, 212, 0.15); display: flex; align-items: center; justify-content: center; color: #22D3EE; font-size: 20px;">
                <i class="fa-solid fa-envelope"></i>
            </div>
            <div>
                <div style="font-size: 11.5px; color: #64748B; font-weight: 600; text-transform: uppercase;">SMTP Gateway</div>
                <div style="font-size: 15px; font-weight: 700; color: var(--text-primary);">{{ $systemInfo['mail_host'] }}:{{ $systemInfo['mail_port'] }}</div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <div class="config-tabs-nav">
        @php $activeTab = request('tab', 'cache'); @endphp
        <button type="button" class="config-tab-btn {{ $activeTab === 'cache' ? 'active' : '' }}" onclick="switchConfigTab('cache')">
            <i class="fa-solid fa-bolt"></i> ⚡ Smart Cache Engine
        </button>
        <button type="button" class="config-tab-btn {{ $activeTab === 'general' ? 'active' : '' }}" onclick="switchConfigTab('general')">
            <i class="fa-solid fa-gear"></i> General Settings
        </button>
        <button type="button" class="config-tab-btn {{ $activeTab === 'mail' ? 'active' : '' }}" onclick="switchConfigTab('mail')">
            <i class="fa-regular fa-envelope"></i> Mail &amp; SMTP
        </button>
        <button type="button" class="config-tab-btn {{ $activeTab === 'branding' ? 'active' : '' }}" onclick="switchConfigTab('branding')">
            <i class="fa-solid fa-palette"></i> Branding &amp; Logo
        </button>
        <button type="button" class="config-tab-btn {{ $activeTab === 'security' ? 'active' : '' }}" onclick="switchConfigTab('security')">
            <i class="fa-solid fa-shield-halved"></i> Security &amp; Sessions
        </button>
    </div>

    <!-- TAB 1: ⚡ SMART CACHE ENGINE -->
    <div id="tab-cache" class="config-tab-pane {{ $activeTab === 'cache' ? 'active' : '' }}">
        <div class="card-glass" style="padding: 28px; border-radius: 20px;">
            <div style="margin-bottom: 22px;">
                <h2 style="font-size: 18px; font-weight: 800; color: var(--text-primary); margin: 0 0 6px 0;">
                    ⚡ Smart Cache Clear &amp; High-Velocity Optimizer
                </h2>
                <p style="font-size: 13px; color: #64748B; margin: 0;">
                    Purge compiled templates, routes, application caches, and configuration trees with zero downtime.
                </p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin-bottom: 24px;">
                <!-- Full Purge Card -->
                <div class="cache-box" style="border-left: 4px solid #6366F1;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                        <div>
                            <h3 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0;">Purge All System Caches</h3>
                            <p style="font-size: 12.5px; color: #64748B; margin: 4px 0 0 0;">Clears views, config, routes, events &amp; data caches in one transaction.</p>
                        </div>
                        <i class="fa-solid fa-bolt" style="color: #818CF8; font-size: 20px;"></i>
                    </div>
                    <button type="button" onclick="doxaClearCache('all')" class="btn-cache-action btn-cache-all">
                        <i class="fa-solid fa-arrows-rotate"></i> ⚡ Clean &amp; Rebuild Everything
                    </button>
                </div>

                <!-- View Cache Card -->
                <div class="cache-box" style="border-left: 4px solid #10B981;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                        <div>
                            <h3 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0;">Blade Views &amp; HTML Cache</h3>
                            <p style="font-size: 12.5px; color: #64748B; margin: 4px 0 0 0;">Deletes all compiled Blade template views in storage/framework/views.</p>
                        </div>
                        <i class="fa-solid fa-file-code" style="color: #34D399; font-size: 20px;"></i>
                    </div>
                    <button type="button" onclick="doxaClearCache('views')" class="btn-cache-action">
                        <i class="fa-solid fa-trash-can"></i> Purge Compiled Views
                    </button>
                </div>

                <!-- Route Cache Card -->
                <div class="cache-box" style="border-left: 4px solid #F59E0B;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                        <div>
                            <h3 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0;">Route URL Cache</h3>
                            <p style="font-size: 12.5px; color: #64748B; margin: 4px 0 0 0;">Resets cached application routes and REST webhook registrations.</p>
                        </div>
                        <i class="fa-solid fa-route" style="color: #FBBF24; font-size: 20px;"></i>
                    </div>
                    <button type="button" onclick="doxaClearCache('routes')" class="btn-cache-action">
                        <i class="fa-solid fa-road"></i> Reset Route Cache
                    </button>
                </div>

                <!-- Config Cache Card -->
                <div class="cache-box" style="border-left: 4px solid #06B6D4;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                        <div>
                            <h3 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0;">Config &amp; Environment Cache</h3>
                            <p style="font-size: 12.5px; color: #64748B; margin: 4px 0 0 0;">Re-reads all values from .env and database configurations directly.</p>
                        </div>
                        <i class="fa-solid fa-sliders" style="color: #22D3EE; font-size: 20px;"></i>
                    </div>
                    <button type="button" onclick="doxaClearCache('config')" class="btn-cache-action">
                        <i class="fa-solid fa-arrows-rotate"></i> Reload Config Tree
                    </button>
                </div>
            </div>

            <!-- Last Action Audit Indicator -->
            <div style="background: rgba(99, 102, 241, 0.08); border: 1px solid rgba(99, 102, 241, 0.2); border-radius: 12px; padding: 14px 18px; display: flex; align-items: center; justify-content: space-between; font-size: 13px;">
                <div style="display: flex; align-items: center; gap: 10px; color: var(--text-primary);">
                    <i class="fa-solid fa-circle-check" style="color: #10B981; font-size: 16px;"></i>
                    <span>System cache engine is operating in <strong>Real-Time Fast Mode</strong>.</span>
                </div>
                <span id="cacheLastClearedTime" style="color: #64748B; font-size: 12px; font-weight: 600;">
                    Ready for Instant Purge
                </span>
            </div>
        </div>
    </div>

    <!-- TAB 2: ⚙️ GENERAL SETTINGS -->
    <div id="tab-general" class="config-tab-pane {{ $activeTab === 'general' ? 'active' : '' }}">
        <div class="card-glass" style="padding: 28px; border-radius: 20px;">
            <form method="POST" action="{{ route('admin.app-config.update') }}">
                @csrf
                <input type="hidden" name="config_group" value="general">

                <div style="margin-bottom: 22px;">
                    <h2 style="font-size: 18px; font-weight: 800; color: var(--text-primary); margin: 0 0 6px 0;">General System Settings</h2>
                    <p style="font-size: 13px; color: #64748B; margin: 0;">Configure your business legal name, platform branding and regional parameters.</p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; margin-bottom: 22px;">
                    <div>
                        <label class="form-label-styled">Application Name <span style="color:#EF4444;">*</span></label>
                        <input type="text" name="app_name" class="form-control-styled" value="{{ $configs['app_name']->value ?? 'Doxa Business OS' }}" required>
                    </div>

                    <div>
                        <label class="form-label-styled">Application Tagline</label>
                        <input type="text" name="app_tagline" class="form-control-styled" value="{{ $configs['app_tagline']->value ?? 'Zero-Trust Multi-Business Operating System' }}">
                    </div>

                    <div>
                        <label class="form-label-styled">Company Legal Name</label>
                        <input type="text" name="company_name" class="form-control-styled" value="{{ $configs['company_name']->value ?? 'Doxa Infotech Pvt Ltd' }}">
                    </div>

                    <div>
                        <label class="form-label-styled">Support Email Address</label>
                        <input type="email" name="support_email" class="form-control-styled" value="{{ $configs['support_email']->value ?? 'admin@doxainfoplus.com' }}">
                    </div>

                    <div>
                        <label class="form-label-styled">Support Phone / Hotline</label>
                        <input type="text" name="support_phone" class="form-control-styled" value="{{ $configs['support_phone']->value ?? '+91 98765 43210' }}">
                    </div>

                    <div>
                        <label class="form-label-styled">Default Currency Symbol</label>
                        <input type="text" name="default_currency" class="form-control-styled" value="{{ $configs['default_currency']->value ?? '₹' }}" style="max-width: 120px;">
                    </div>

                    <div>
                        <label class="form-label-styled">System Timezone</label>
                        <select name="timezone" class="form-control-styled">
                            <option value="Asia/Kolkata" {{ ($configs['timezone']->value ?? '') == 'Asia/Kolkata' ? 'selected' : '' }}>Asia/Kolkata (IST +5:30)</option>
                            <option value="UTC" {{ ($configs['timezone']->value ?? '') == 'UTC' ? 'selected' : '' }}>UTC (GMT +0:00)</option>
                            <option value="Asia/Dubai" {{ ($configs['timezone']->value ?? '') == 'Asia/Dubai' ? 'selected' : '' }}>Asia/Dubai (GST +4:00)</option>
                            <option value="America/New_York" {{ ($configs['timezone']->value ?? '') == 'America/New_York' ? 'selected' : '' }}>America/New_York (EST -5:00)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-primary" style="padding: 11px 24px; border-radius: 12px; font-weight: 700;">
                    <i class="fa-solid fa-floppy-disk" style="margin-right: 6px;"></i> Save General Settings
                </button>
            </form>
        </div>
    </div>

    <!-- TAB 3: 📧 EMAIL & SMTP GATEWAY -->
    <div id="tab-mail" class="config-tab-pane {{ $activeTab === 'mail' ? 'active' : '' }}">
        <div class="card-glass" style="padding: 28px; border-radius: 20px;">
            <div style="display: grid; grid-template-columns: 1fr 340px; gap: 28px;">
                <!-- Left: SMTP Config Form -->
                <form method="POST" action="{{ route('admin.app-config.update') }}">
                    @csrf
                    <input type="hidden" name="config_group" value="mail">

                    <div style="margin-bottom: 20px;">
                        <h2 style="font-size: 18px; font-weight: 800; color: var(--text-primary); margin: 0 0 6px 0;">SMTP Email Gateway Settings</h2>
                        <p style="font-size: 13px; color: #64748B; margin: 0;">Configure outbound mail server for OTPs, invoices and customer alerts.</p>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 20px;">
                        <div>
                            <label class="form-label-styled">SMTP Host Server</label>
                            <input type="text" name="mail_host" class="form-control-styled" value="{{ $configs['mail_host']->value ?? 'mail.doxainfoplus.com' }}">
                        </div>

                        <div>
                            <label class="form-label-styled">SMTP Port</label>
                            <input type="text" name="mail_port" class="form-control-styled" value="{{ $configs['mail_port']->value ?? '465' }}">
                        </div>

                        <div>
                            <label class="form-label-styled">SMTP Username</label>
                            <input type="text" name="mail_username" class="form-control-styled" value="{{ $configs['mail_username']->value ?? 'admin@doxainfoplus.com' }}">
                        </div>

                        <div>
                            <label class="form-label-styled">Encryption</label>
                            <select name="mail_encryption" class="form-control-styled">
                                <option value="ssl" {{ ($configs['mail_encryption']->value ?? '') == 'ssl' ? 'selected' : '' }}>SSL (Port 465)</option>
                                <option value="tls" {{ ($configs['mail_encryption']->value ?? '') == 'tls' ? 'selected' : '' }}>TLS / STARTTLS (Port 587)</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label-styled">Sender From Address</label>
                            <input type="email" name="mail_from_address" class="form-control-styled" value="{{ $configs['mail_from_address']->value ?? 'admin@doxainfoplus.com' }}">
                        </div>

                        <div>
                            <label class="form-label-styled">Sender From Name</label>
                            <input type="text" name="mail_from_name" class="form-control-styled" value="{{ $configs['mail_from_name']->value ?? 'Doxa Business OS' }}">
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" style="padding: 11px 24px; border-radius: 12px; font-weight: 700;">
                        <i class="fa-solid fa-floppy-disk" style="margin-right: 6px;"></i> Save SMTP Config
                    </button>
                </form>

                <!-- Right: Test Email Box -->
                <div style="background: rgba(22, 29, 48, 0.7); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 16px; padding: 22px;">
                    <h3 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin: 0 0 8px 0; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-paper-plane" style="color: #6366F1;"></i> Test SMTP Delivery
                    </h3>
                    <p style="font-size: 12.5px; color: #94A3B8; margin: 0 0 16px 0;">
                        Send an instant encrypted test email to verify your SMTP server delivery.
                    </p>

                    <div style="margin-bottom: 14px;">
                        <label class="form-label-styled">Recipient Email Address</label>
                        <input type="email" id="testEmailInput" class="form-control-styled" placeholder="your-email@gmail.com" value="{{ Auth::user()->email }}">
                    </div>

                    <button type="button" onclick="doxaSendTestMail()" id="btnSendTestMail" class="btn-primary" style="width: 100%; justify-content: center; background: linear-gradient(135deg, #10B981, #059669); border-radius: 12px; font-weight: 700; padding: 10px;">
                        <i class="fa-solid fa-paper-plane"></i> Send Test Email
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 4: 🎨 BRANDING & LOGO -->
    <div id="tab-branding" class="config-tab-pane {{ $activeTab === 'branding' ? 'active' : '' }}">
        <div class="card-glass" style="padding: 28px; border-radius: 20px;">
            <div style="display: grid; grid-template-columns: 240px 1fr; gap: 32px; align-items: flex-start;">
                <!-- Logo Preview Box -->
                <div style="text-align: center; background: rgba(13, 17, 28, 0.85); border: 1.5px solid rgba(255, 255, 255, 0.14); border-radius: 20px; padding: 24px;">
                    <img src="{{ asset('assets/images/apple-touch-icon.png') }}?v={{ time() }}" alt="Logo Preview" style="width: 110px; height: 110px; border-radius: 24px; border: 2px solid #6366F1; box-shadow: 0 0 35px rgba(99, 102, 241, 0.4); margin-bottom: 14px;">
                    <div style="font-size: 14px; font-weight: 700; color: #FFFFFF;">Doxa Master Emblem</div>
                    <div style="font-size: 12px; color: #34D399; margin-top: 4px;">● Multi-Res Favicon Active</div>
                </div>

                <!-- Branding Settings Form -->
                <form method="POST" action="{{ route('admin.app-config.update') }}">
                    @csrf
                    <input type="hidden" name="config_group" value="branding">

                    <div style="margin-bottom: 20px;">
                        <h2 style="font-size: 18px; font-weight: 800; color: var(--text-primary); margin: 0 0 6px 0;">Visual Branding &amp; Effects</h2>
                        <p style="font-size: 13px; color: #64748B; margin: 0;">Customize visual identity, theme preferences and neon pulse animations.</p>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 22px;">
                        <div>
                            <label class="form-label-styled">Default Theme Mode</label>
                            <select name="theme_default" class="form-control-styled">
                                <option value="dark" {{ ($configs['theme_default']->value ?? '') == 'dark' ? 'selected' : '' }}>Cosmic Dark (Recommended)</option>
                                <option value="light" {{ ($configs['theme_default']->value ?? '') == 'light' ? 'selected' : '' }}>Pearlescent Light</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label-styled">Brand Glow Accent Color</label>
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <input type="color" name="accent_color" class="form-control-styled" value="{{ $configs['accent_color']->value ?? '#6366F1' }}" style="width: 50px; padding: 4px; height: 42px;">
                                <span style="font-family: monospace; font-size: 13px; color: #94A3B8;">{{ $configs['accent_color']->value ?? '#6366F1' }}</span>
                            </div>
                        </div>

                        <div>
                            <label class="form-label-styled">Logo Blinking / Breathing Animation</label>
                            <select name="logo_pulse_effect" class="form-control-styled">
                                <option value="1" {{ ($configs['logo_pulse_effect']->value ?? '1') == '1' ? 'selected' : '' }}>Enabled (Neon Breathing Glow)</option>
                                <option value="0" {{ ($configs['logo_pulse_effect']->value ?? '1') == '0' ? 'selected' : '' }}>Disabled (Static Logo)</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary" style="padding: 11px 24px; border-radius: 12px; font-weight: 700;">
                        <i class="fa-solid fa-floppy-disk" style="margin-right: 6px;"></i> Save Branding Settings
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- TAB 5: 🛡️ SECURITY & SESSIONS -->
    <div id="tab-security" class="config-tab-pane {{ $activeTab === 'security' ? 'active' : '' }}">
        <div class="card-glass" style="padding: 28px; border-radius: 20px;">
            <form method="POST" action="{{ route('admin.app-config.update') }}">
                @csrf
                <input type="hidden" name="config_group" value="security">

                <div style="margin-bottom: 22px;">
                    <h2 style="font-size: 18px; font-weight: 800; color: var(--text-primary); margin: 0 0 6px 0;">Zero-Trust Security &amp; Sessions</h2>
                    <p style="font-size: 13px; color: #64748B; margin: 0;">Configure session timeouts, attendance gate rules and maintenance locks.</p>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 18px; margin-bottom: 22px;">
                    <div>
                        <label class="form-label-styled">Session Inactivity Timeout (Minutes)</label>
                        <input type="number" name="session_lifetime" class="form-control-styled" value="{{ $configs['session_lifetime']->value ?? '120' }}" min="15" max="1440">
                    </div>

                    <div>
                        <label class="form-label-styled">Auto Punch-in on Login Default</label>
                        <select name="auto_punchin_default" class="form-control-styled">
                            <option value="1" {{ ($configs['auto_punchin_default']->value ?? '1') == '1' ? 'selected' : '' }}>Enabled (Checked by default)</option>
                            <option value="0" {{ ($configs['auto_punchin_default']->value ?? '1') == '0' ? 'selected' : '' }}>Disabled (Manual opt-in)</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label-styled">Maintenance Mode Gate</label>
                        <select name="maintenance_mode" class="form-control-styled">
                            <option value="0" {{ ($configs['maintenance_mode']->value ?? '0') == '0' ? 'selected' : '' }}>🟢 Live &amp; Online (Normal Operations)</option>
                            <option value="1" {{ ($configs['maintenance_mode']->value ?? '0') == '1' ? 'selected' : '' }}>🔴 Maintenance Mode (Super Admin Only)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn-primary" style="padding: 11px 24px; border-radius: 12px; font-weight: 700;">
                    <i class="fa-solid fa-shield-halved" style="margin-right: 6px;"></i> Save Security Settings
                </button>
            </form>
        </div>
    </div>

</div>

<!-- Styles for Tabs & Cache Boxes -->
<style>
.config-tabs-nav {
    display: flex;
    gap: 8px;
    border-bottom: 1.5px solid rgba(255, 255, 255, 0.1);
    margin-bottom: 22px;
    overflow-x: auto;
    padding-bottom: 4px;
}
.config-tab-btn {
    background: transparent;
    border: none;
    padding: 10px 18px;
    font-size: 13.5px;
    font-weight: 700;
    color: #64748B;
    border-radius: 10px 10px 0 0;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    border-bottom: 2px solid transparent;
    white-space: nowrap;
    font-family: 'Plus Jakarta Sans', sans-serif;
}
.config-tab-btn:hover {
    color: var(--text-primary);
    background: rgba(99, 102, 241, 0.08);
}
.config-tab-btn.active {
    color: #818CF8;
    background: rgba(99, 102, 241, 0.14);
    border-bottom: 2px solid #818CF8;
}

.config-tab-pane {
    display: none;
    animation: fadeInPane 0.3s ease-out;
}
.config-tab-pane.active {
    display: block;
}

@keyframes fadeInPane {
    from { opacity: 0; transform: translateY(6px); }
    to { opacity: 1; transform: translateY(0); }
}

.cache-box {
    background: rgba(22, 29, 48, 0.65);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 16px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 16px;
}

.btn-cache-action {
    width: 100%;
    background: rgba(30, 41, 59, 0.85);
    border: 1px solid rgba(255, 255, 255, 0.14);
    color: #F8FAFC;
    padding: 9px 14px;
    border-radius: 10px;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s ease;
    font-family: 'Plus Jakarta Sans', sans-serif;
}
.btn-cache-action:hover {
    background: rgba(99, 102, 241, 0.3);
    border-color: #818CF8;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(99, 102, 241, 0.25);
}
.btn-cache-action.btn-cache-all {
    background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 100%);
    box-shadow: 0 4px 15px rgba(79, 70, 229, 0.35);
}
.btn-cache-action.btn-cache-all:hover {
    box-shadow: 0 6px 20px rgba(99, 102, 241, 0.5);
    transform: translateY(-2px);
}

.form-label-styled {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 6px;
}

.form-control-styled {
    width: 100%;
    background: rgba(13, 17, 28, 0.85) !important;
    border: 1.5px solid rgba(255, 255, 255, 0.14) !important;
    border-radius: 12px;
    padding: 10px 14px;
    font-size: 13.5px;
    color: #FFFFFF !important;
    transition: all 0.2s ease;
    box-sizing: border-box;
}
.form-control-styled:focus {
    border-color: #818CF8 !important;
    background: rgba(20, 26, 44, 0.95) !important;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25) !important;
    outline: none;
}
</style>

<script>
function switchConfigTab(tabId) {
    document.querySelectorAll('.config-tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.config-tab-pane').forEach(pane => pane.classList.remove('active'));

    const btn = event.currentTarget;
    if (btn) btn.classList.add('active');

    const targetPane = document.getElementById('tab-' + tabId);
    if (targetPane) targetPane.classList.add('active');
}

// ⚡ AJAX 1-Click Smart Cache Clear Action
function doxaClearCache(type = 'all') {
    const btnBolt = document.getElementById('btnHeaderBolt');
    if (btnBolt) btnBolt.className = 'fa-solid fa-spinner fa-spin';

    fetch('{{ route('admin.smart-cache.clear') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ cache_type: type })
    })
    .then(res => res.json())
    .then(data => {
        if (btnBolt) btnBolt.className = 'fa-solid fa-bolt';
        
        if (data.success) {
            if (window.showToast) {
                window.showToast(data.message, 'success', 3000);
            }
            const timeEl = document.getElementById('cacheLastClearedTime');
            if (timeEl) timeEl.textContent = 'Last Purged: ' + (data.timestamp || 'Just Now');
            const viewCount = document.getElementById('viewCountText');
            if (viewCount) viewCount.textContent = '0 Files (Purged)';
        } else {
            if (window.showToast) {
                window.showToast(data.message || 'Cache clearing failed', 'error', 4000);
            }
        }
    })
    .catch(err => {
        if (btnBolt) btnBolt.className = 'fa-solid fa-bolt';
        if (window.showToast) {
            window.showToast('Failed to connect to cache engine: ' + err.message, 'error', 4000);
        }
    });
}

// 📧 AJAX Send Test Email Action
function doxaSendTestMail() {
    const email = document.getElementById('testEmailInput').value;
    const btn = document.getElementById('btnSendTestMail');
    
    if (!email) {
        if (window.showToast) window.showToast('Please enter an email address for testing.', 'error', 3000);
        return;
    }

    const origHtml = btn.innerHTML;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Connecting to SMTP...';
    btn.disabled = true;

    fetch('{{ route('admin.app-config.test-mail') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ test_email: email })
    })
    .then(res => res.json())
    .then(data => {
        btn.innerHTML = origHtml;
        btn.disabled = false;
        if (data.success) {
            if (window.showToast) window.showToast(data.message, 'success', 3500);
        } else {
            if (window.showToast) window.showToast(data.message, 'error', 4000);
        }
    })
    .catch(err => {
        btn.innerHTML = origHtml;
        btn.disabled = false;
        if (window.showToast) window.showToast('SMTP Test Error: ' + err.message, 'error', 4000);
    });
}
</script>
@endsection
