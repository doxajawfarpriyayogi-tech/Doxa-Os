<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset OTP — Doxa Business OS</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #F1F5F9;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #334155;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }
        table {
            border-spacing: 0;
            border-collapse: collapse;
        }
        td {
            padding: 0;
        }
        img {
            border: 0;
            -ms-interpolation-mode: bicubic;
            display: block;
        }
        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #F1F5F9;
            padding: 30px 10px;
        }
        .main-card {
            background-color: #FFFFFF;
            margin: 0 auto;
            width: 100%;
            max-width: 540px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            border: 1px solid #E2E8F0;
        }
        /* Header Styling */
        .email-header {
            background: linear-gradient(135deg, #090D16 0%, #111827 50%, #1E1B4B 100%);
            background-color: #090D16;
            padding: 36px 30px 30px 30px;
            text-align: center;
            border-bottom: 3px solid #6366F1;
        }
        .logo-img {
            width: 72px;
            height: 72px;
            border-radius: 18px;
            margin: 0 auto 14px auto;
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
        }
        .brand-title {
            font-size: 18px;
            font-weight: 800;
            color: #FFFFFF;
            letter-spacing: 0.04em;
            margin: 0 0 4px 0;
            text-transform: uppercase;
        }
        .brand-subtitle {
            font-size: 11px;
            font-weight: 600;
            color: #818CF8;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin: 0;
        }
        /* Body Styling */
        .email-body {
            padding: 36px 32px;
        }
        .greeting {
            font-size: 16px;
            font-weight: 700;
            color: #0F172A;
            margin: 0 0 12px 0;
        }
        .description-text {
            font-size: 14px;
            line-height: 1.6;
            color: #64748B;
            margin: 0 0 28px 0;
        }
        /* OTP Box */
        .otp-container {
            background: linear-gradient(135deg, #F8FAFC 0%, #EEF2FF 100%);
            background-color: #EEF2FF;
            border: 2px dashed #818CF8;
            border-radius: 16px;
            padding: 24px 20px;
            text-align: center;
            margin: 0 0 26px 0;
        }
        .otp-label {
            font-size: 11px;
            font-weight: 800;
            color: #4F46E5;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin: 0 0 10px 0;
        }
        .otp-number {
            font-family: 'JetBrains Mono', 'Courier New', Courier, monospace;
            font-size: 40px;
            font-weight: 900;
            color: #1E1B4B;
            letter-spacing: 12px;
            margin: 0 0 10px 0;
            line-height: 1.1;
        }
        .otp-expiry-badge {
            display: inline-block;
            background: #E0E7FF;
            color: #3730A3;
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
        }
        /* Security Notice */
        .security-box {
            background-color: #FFFBEB;
            border: 1px solid #FDE68A;
            border-left: 4px solid #F59E0B;
            border-radius: 10px;
            padding: 14px 16px;
            margin: 0 0 24px 0;
        }
        .security-text {
            font-size: 12.5px;
            color: #92400E;
            line-height: 1.5;
            margin: 0;
        }
        /* Footer Styling */
        .email-footer {
            background-color: #0B0F19;
            padding: 28px 30px;
            text-align: center;
            border-top: 1px solid #1E293B;
        }
        .footer-company {
            font-size: 13px;
            font-weight: 800;
            color: #F8FAFC;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin: 0 0 4px 0;
        }
        .footer-tagline {
            font-size: 11px;
            color: #818CF8;
            font-weight: 600;
            margin: 0 0 14px 0;
        }
        .footer-disclaimer {
            font-size: 11px;
            color: #64748B;
            line-height: 1.5;
            margin: 0;
        }
    </style>
</head>
<body>
    <center class="wrapper">
        <table class="main-card" role="presentation" width="100%" cellpadding="0" cellspacing="0">
            <!-- Header Section (Dark Cosmic Header Color) -->
            <tr>
                <td class="email-header">
                    <center>
                        @php
                            $logoPath = public_path('assets/images/apple-touch-icon.png');
                            $logoSrc = (isset($message) && is_object($message) && file_exists($logoPath))
                                ? $message->embed($logoPath)
                                : asset('assets/images/apple-touch-icon.png');
                        @endphp
                        <img src="{{ $logoSrc }}" alt="Doxa Infotech Logo" class="logo-img" width="72" height="72">
                        <div class="brand-title">Doxa Business OS</div>
                        <div class="brand-subtitle">Zero-Trust Multi-Business System</div>
                    </center>
                </td>
            </tr>

            <!-- Body Section -->
            <tr>
                <td class="email-body">
                    <p class="greeting">Hello, {{ $userName ?? 'User' }}! 👋</p>
                    <p class="description-text">
                        We received a request to reset your password for <strong>Doxa Business OS</strong>. Use the 6-digit verification code below to complete your password reset:
                    </p>

                    <!-- OTP Box -->
                    <div class="otp-container">
                        <div class="otp-label">🔑 One-Time Password (OTP)</div>
                        <div class="otp-number">{{ $otp }}</div>
                        <div>
                            <span class="otp-expiry-badge">⏱ Valid for <strong>10 minutes</strong></span>
                        </div>
                    </div>

                    <!-- Security Alert -->
                    <div class="security-box">
                        <p class="security-text">
                            <strong>⚠️ Security Notice:</strong> Never share this code with anyone. Doxa OS administrators will never ask for your OTP. If you did not request a password reset, you can safely ignore this email.
                        </p>
                    </div>

                    <p style="font-size: 13px; color: #94A3B8; margin: 0; line-height: 1.5;">
                        Need assistance? Contact your Doxa OS workspace administrator.
                    </p>
                </td>
            </tr>

            <!-- Footer Section (Deep Midnight Footer Color) -->
            <tr>
                <td class="email-footer">
                    <div class="footer-company">Doxa Infotech Private Limited</div>
                    <div class="footer-tagline">The Unique Creators · Web · App · Software · Digital Marketing</div>
                    <p class="footer-disclaimer">
                        © {{ date('Y') }} Doxa Business OS. All rights reserved.<br>
                        This is an automated security notification. Please do not reply to this email.
                    </p>
                </td>
            </tr>
        </table>
    </center>
</body>
</html>
