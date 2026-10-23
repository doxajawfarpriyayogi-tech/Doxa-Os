<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\StaffLoggedInEvent;
use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Models\AuthOtp;
use App\Models\PasswordResetOtp;
use App\Models\User;
use App\Services\Sms\SmsService;
use App\Services\Staff\AttendanceService;
use App\Services\Staff\LogoutGateService;
use App\Services\WhatsApp\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthApiController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService,
        protected LogoutGateService $logoutGate,
        protected SmsService $smsService,
        protected WhatsAppService $whatsAppService
    ) {}

    /**
     * Step 1: Send Login OTP via SMS Gateway (Phone or Email).
     */
    public function sendOtp(Request $request): JsonResponse
    {
        $identifier = $request->input('phone') 
            ?? $request->input('login') 
            ?? $request->input('email') 
            ?? $request->input('identifier')
            ?? $request->input('username');

        if (!$identifier) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Please provide your registered mobile number or email.'
            ], 422);
        }

        $cleanIdentifier = trim((string) $identifier);

        $user = User::where('phone', $cleanIdentifier)
            ->orWhere('email', $cleanIdentifier)
            ->orWhere('personal_email', $cleanIdentifier)
            ->first();

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => "No registered account found with '{$cleanIdentifier}'."
            ], 404);
        }

        if (!$user->is_active) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Your account is suspended. Please contact administrator.'
            ], 403);
        }

        // Generate 6-digit OTP
        $otp = (string) random_int(100000, 999999);

        // Delete old pending OTPs for this user
        AuthOtp::where('identifier', $cleanIdentifier)
            ->orWhere('phone', $user->phone)
            ->orWhere('email', $user->email)
            ->delete();

        $isPhone = !empty($user->phone) && ($cleanIdentifier === $user->phone || preg_match('/^[0-9+ ]+$/', $cleanIdentifier));
        $channel = $isPhone ? 'SMS' : 'EMAIL';

        AuthOtp::create([
            'identifier' => $cleanIdentifier,
            'phone'      => $user->phone,
            'email'      => $user->email,
            'otp'        => $otp,
            'channel'    => $channel,
            'expires_at' => now()->addMinutes(10),
            'used'       => false,
        ]);

        // Send via SMS Gateway
        if (!empty($user->phone)) {
            $this->smsService->sendOtp($user->phone, $otp);
            // Also notify via WhatsApp if configured
            try {
                $this->whatsAppService->sendMessage(
                    $user->phone, 
                    "🔐 Your Doxa Business OS Login OTP is: *{$otp}*.\nValid for 10 minutes. Do not share this OTP."
                );
            } catch (\Throwable $e) {
                Log::warning("WhatsApp OTP notice: " . $e->getMessage());
            }
        }

        // Send via Email if applicable
        if (!empty($user->email)) {
            try {
                Mail::to($user->email)->send(new PasswordResetOtpMail($otp, $user->name));
            } catch (\Throwable $e) {
                Log::warning("Email OTP notice: " . $e->getMessage());
            }
        }

        $destLabel = $isPhone 
            ? 'mobile (' . substr($user->phone, 0, 3) . '****' . substr($user->phone, -3) . ')'
            : 'email (' . substr($user->email, 0, 3) . '****' . strstr($user->email, '@') . ')';

        $data = [
            'status'             => 'success',
            'message'            => "6-digit OTP has been sent via SMS to {$destLabel}.",
            'channel'            => $channel,
            'expires_in_minutes' => 10,
        ];

        // In Test / Simulator mode: Provide OTP directly in API response only in non-production local environments
        if (!app()->isProduction() && (app()->environment('local') || $this->smsService->isSimulator())) {
            $data['test_mode'] = true;
            $data['otp'] = $otp; // Direct test OTP for immediate testing
            $data['demo_otp'] = $otp;
            $data['note'] = "SMS Simulator Active. Use this OTP in 'Verify OTP & Login'. When real SMS Gateway is integrated in .env, SMS will arrive on your physical handset.";
        } else {
            $data['test_mode'] = false;
        }

        return response()->json($data);
    }

    /**
     * Step 2: Verify OTP & Directly Login (Generate Bearer Token & Punch In).
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone'       => 'nullable|string',
            'email'       => 'nullable|string',
            'identifier'  => 'nullable|string',
            'login'       => 'nullable|string',
            'otp'         => 'required|string|size:6',
            'device_name' => 'nullable|string',
            'fcm_token'   => 'nullable|string',
        ]);

        $identifier = $validated['phone']
            ?? $validated['identifier']
            ?? $validated['login']
            ?? $validated['email']
            ?? null;

        if (!$identifier) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Please provide your registered mobile number or email.'
            ], 422);
        }

        $cleanIdentifier = trim((string) $identifier);

        $user = User::where('phone', $cleanIdentifier)
            ->orWhere('email', $cleanIdentifier)
            ->orWhere('personal_email', $cleanIdentifier)
            ->first();

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'No account found with this phone number or email.'
            ], 404);
        }

        if (!$user->is_active) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Your account is suspended. Please contact administrator.'
            ], 403);
        }

        // Verify against AuthOtp
        $otpRecord = AuthOtp::where(function ($query) use ($cleanIdentifier, $user) {
                $query->where('identifier', $cleanIdentifier)
                    ->orWhere('phone', $user->phone)
                    ->orWhere('email', $user->email);
            })
            ->where('otp', $validated['otp'])
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if (!$otpRecord) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Invalid or expired OTP code. Please request a new OTP.'
            ], 422);
        }

        // Mark OTP as used
        $otpRecord->update(['used' => true]);

        if (!empty($validated['fcm_token'])) {
            $user->update(['fcm_token' => $validated['fcm_token']]);
        }

        $tokenName = $validated['device_name'] ?? 'doxaos_mobile_app_token';
        $token = $user->createToken($tokenName)->plainTextToken;

        $this->attendanceService->punchIn($user, $request->ip(), $tokenName);
        event(new StaffLoggedInEvent($user, $request->ip(), $tokenName));

        $permissions = $user->isSuperAdmin()
            ? \App\Models\Permission::pluck('slug')->toArray()
            : $user->getCachedPermissions();

        return response()->json([
            'status'      => 'success',
            'message'     => 'OTP verified successfully. Logged in to Doxa Business OS.',
            'token'       => $token,
            'user'        => [
                'id'          => $user->id,
                'name'        => $user->name,
                'phone'       => $user->phone,
                'email'       => $user->email,
                'role'        => $user->role,
                'business_id' => $user->business_id,
            ],
            'permissions' => $permissions,
        ]);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'login'       => 'nullable|string',
            'identifier'  => 'nullable|string',
            'username'    => 'nullable|string', // phone or email
            'phone'       => 'nullable|string',
            'email'       => 'nullable|string',
            'password'  => 'required|string',
            'device_name' => 'nullable|string',
            'fcm_token'   => 'nullable|string',
        ]);

        $identifier = $validated['login']
            ?? $validated['identifier']
            ?? $validated['username']
            ?? $validated['phone']
            ?? $validated['email']
            ?? null;

        if (!$identifier) {
            return response()->json(['status' => 'error', 'message' => 'Please provide phone or email.'], 422);
        }

        $user = User::where('phone', $identifier)
            ->orWhere('email', $identifier)
            ->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid credentials.'], 401);
        }

        if (!$user->is_active) {
            return response()->json(['status' => 'error', 'message' => 'Account is suspended.'], 403);
        }

        if (!empty($validated['fcm_token'])) {
            $user->update(['fcm_token' => $validated['fcm_token']]);
        }

        $tokenName = $validated['device_name'] ?? 'doxaos_mobile_app_token';
        $token = $user->createToken($tokenName)->plainTextToken;

        $this->attendanceService->punchIn($user, $request->ip(), $tokenName);
        event(new StaffLoggedInEvent($user, $request->ip(), $tokenName));

        $permissions = $user->isSuperAdmin()
            ? \App\Models\Permission::pluck('slug')->toArray()
            : $user->getCachedPermissions();

        return response()->json([
            'status' => 'success',
            'token'  => $token,
            'user'   => [
                'id'          => $user->id,
                'name'        => $user->name,
                'phone'       => $user->phone,
                'email'       => $user->email,
                'role'        => $user->role,
                'business_id' => $user->business_id,
            ],
            'permissions' => $permissions,
        ]);
    }

    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->load(['business', 'teams', 'staffProfile']);
        $permissions = $user->isSuperAdmin()
            ? \App\Models\Permission::pluck('slug')->toArray()
            : $user->getCachedPermissions();

        return response()->json([
            'status'      => 'success',
            'user'        => $user,
            'permissions' => $permissions,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$this->logoutGate->canLogout($user)) {
            return response()->json([
                'status'  => 'locked',
                'message' => 'Logout Locked: You must submit today\'s Daily Work Report before logging out.',
            ], 423);
        }

        $this->attendanceService->punchOut($user);
        $user->currentAccessToken()->delete();

        return response()->json(['status' => 'success', 'message' => 'Logged out successfully.']);
    }

    /**
     * Send 6-digit OTP for Forgot Password.
     */
    public function sendForgotPasswordOtp(Request $request): JsonResponse
    {
        $identifier = $request->input('email') ?? $request->input('identifier') ?? $request->input('phone') ?? $request->input('login');
        if (!$identifier) {
            return response()->json(['status' => 'error', 'message' => 'Please provide email or identifier.'], 422);
        }

        $user = User::where('email', $identifier)->orWhere('phone', $identifier)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'No account found with this identifier.'], 404);
        }

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        PasswordResetOtp::where('email', $user->email)->delete();

        PasswordResetOtp::create([
            'email'      => $user->email,
            'otp'        => $otp,
            'expires_at' => now()->addMinutes(10),
            'used'       => false,
        ]);

        try {
            Mail::to($user->email)->send(new PasswordResetOtpMail($otp, $user->name));
        } catch (\Throwable $e) {
            Log::warning("OTP mail failed, simulator mode active: " . $e->getMessage());
        }

        return response()->json([
            'status'  => 'success',
            'message' => '6-digit OTP sent to your registered email address.',
        ]);
    }

    /**
     * Verify OTP code.
     */
    public function verifyForgotPasswordOtp(Request $request): JsonResponse
    {
        $identifier = $request->input('email') ?? $request->input('identifier') ?? $request->input('phone');
        $otp = $request->input('otp');

        if (!$identifier || !$otp) {
            return response()->json(['status' => 'error', 'message' => 'Identifier and OTP are required.'], 422);
        }

        $user = User::where('email', $identifier)->orWhere('phone', $identifier)->first();
        $targetEmail = $user ? $user->email : $identifier;

        $record = PasswordResetOtp::where('email', $targetEmail)
            ->where('otp', $otp)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$record) {
            return response()->json(['status' => 'error', 'message' => 'Invalid or expired OTP code.'], 422);
        }

        $record->update(['used' => true]);

        // Generate temporary reset token
        $resetToken = Str::random(40);
        cache()->put("pwd_reset_{$resetToken}", $validated['email'], now()->addMinutes(15));

        return response()->json([
            'status'      => 'success',
            'message'     => 'OTP verified successfully.',
            'reset_token' => $resetToken,
        ]);
    }

    /**
     * Reset password using verified token.
     */
    public function resetPasswordWithOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reset_token' => 'required|string',
            'password'    => 'required|string|min:8|confirmed',
        ]);

        $email = cache()->get("pwd_reset_{$validated['reset_token']}");
        if (!$email) {
            return response()->json(['status' => 'error', 'message' => 'Reset session expired. Please request a new OTP.'], 422);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'User not found.'], 404);
        }

        $user->update(['password' => Hash::make($validated['password'])]);
        cache()->forget("pwd_reset_{$validated['reset_token']}");

        return response()->json([
            'status'  => 'success',
            'message' => 'Password reset successfully. You can now login with your new password.',
        ]);
    }
}
