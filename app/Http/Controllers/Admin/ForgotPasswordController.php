<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Models\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    // =========================================================================
    // STEP 1: Show "Forgot Password" — Enter Email Only
    // =========================================================================
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // =========================================================================
    // STEP 1 POST: Generate & Send 6-Digit OTP via Email
    // =========================================================================
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Please enter your registered email address.',
            'email.email'    => 'Please enter a valid email address format.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'No account found with this email address in Doxa OS.'
            ])->withInput();
        }

        // Generate secure 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Invalidate previous OTPs for this email
        PasswordResetOtp::where('email', $request->email)->delete();

        // Create new OTP record (valid for 10 minutes)
        PasswordResetOtp::create([
            'email'      => $request->email,
            'otp'        => $otp,
            'expires_at' => now()->addMinutes(10),
            'used'       => false,
        ]);

        // Send OTP email with error handling
        try {
            Mail::to($request->email)->send(new PasswordResetOtpMail($otp, $user->name));
        } catch (\Throwable $e) {
            Log::error('OTP Mail sending failed: ' . $e->getMessage());
            return back()->withErrors([
                'email' => 'Failed to send OTP email: ' . $e->getMessage() . '. Please verify your SMTP settings in .env.'
            ])->withInput();
        }

        // Save email in session for Step 2
        session(['otp_email' => $request->email]);

        return redirect()->route('password.otp.form')
            ->with('otp_email', $request->email)
            ->with('success', "6-digit OTP sent to {$request->email}. Please check your inbox or spam folder.");
    }

    // =========================================================================
    // STEP 2: Show Dedicated OTP Verification Page
    // =========================================================================
    public function showOtpForm(Request $request)
    {
        $email = session('otp_email') ?? $request->query('email');

        if (!$email) {
            return redirect()->route('password.forgot')
                ->withErrors(['email' => 'Please enter your email to receive an OTP first.']);
        }

        return view('auth.verify-otp', compact('email'));
    }

    // =========================================================================
    // STEP 2 POST: Verify 6-Digit OTP Code Only
    // =========================================================================
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|string|size:6',
        ], [
            'otp.required' => 'Please enter the 6-digit OTP sent to your email.',
            'otp.size'     => 'OTP must be exactly 6 digits.',
        ]);

        $otpRecord = PasswordResetOtp::where('email', $request->email)
            ->where('used', false)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp' => 'No active OTP found. Please request a new OTP code.'])->withInput();
        }

        if ($otpRecord->isExpired()) {
            return back()->withErrors(['otp' => 'OTP has expired (10 min limit). Please click Resend OTP.'])->withInput();
        }

        if ($otpRecord->otp !== $request->otp) {
            return back()->withErrors(['otp' => 'Invalid OTP code. Please check your email and try again.'])->withInput();
        }

        // OTP verified successfully! Grant session token for Step 3
        session([
            'password_reset_verified_email' => $request->email,
            'password_reset_otp_id'         => $otpRecord->id,
        ]);

        return redirect()->route('password.reset.form')
            ->with('success', 'OTP verified successfully! Now please create your new password.');
    }

    // =========================================================================
    // STEP 3: Show Dedicated New Password Page
    // =========================================================================
    public function showResetForm()
    {
        $verifiedEmail = session('password_reset_verified_email');

        if (!$verifiedEmail) {
            return redirect()->route('password.forgot')
                ->withErrors(['email' => 'Session expired or OTP not verified. Please request a new OTP.']);
        }

        return view('auth.reset-password', ['email' => $verifiedEmail]);
    }

    // =========================================================================
    // STEP 3 POST: Save New Password & Finalize Reset
    // =========================================================================
    public function resetPassword(Request $request)
    {
        $verifiedEmail = session('password_reset_verified_email');

        if (!$verifiedEmail || $verifiedEmail !== $request->email) {
            return redirect()->route('password.forgot')
                ->withErrors(['email' => 'Unauthorized reset attempt. Please verify your OTP again.']);
        }

        $request->validate([
            'email'                 => 'required|email',
            'password'              => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required|string',
        ], [
            'password.required'  => 'Please enter a new password.',
            'password.min'       => 'Password must be at least 6 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $user = User::where('email', $verifiedEmail)->first();

        if (!$user) {
            return redirect()->route('password.forgot')->withErrors(['email' => 'User account not found.']);
        }

        // Update password with secure bcrypt hash
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Mark OTP as used
        $otpId = session('password_reset_otp_id');
        if ($otpId) {
            PasswordResetOtp::where('id', $otpId)->update(['used' => true]);
        } else {
            PasswordResetOtp::where('email', $verifiedEmail)->update(['used' => true]);
        }

        // Clear reset session variables
        session()->forget(['otp_email', 'password_reset_verified_email', 'password_reset_otp_id']);

        return redirect()->route('login')
            ->with('success', '🎉 Password reset successful! You can now log in with your new password.');
    }
}
