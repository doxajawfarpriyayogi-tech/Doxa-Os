<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\StaffLoggedInEvent;
use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Models\PasswordResetOtp;
use App\Models\User;
use App\Services\Staff\AttendanceService;
use App\Services\Staff\LogoutGateService;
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
        protected LogoutGateService $logoutGate
    ) {}

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'username'  => 'nullable|string', // phone or email
            'phone'     => 'nullable|string',
            'email'     => 'nullable|email',
            'password'  => 'required|string',
            'fcm_token' => 'nullable|string',
        ]);

        $identifier = $validated['username'] ?? $validated['phone'] ?? $validated['email'] ?? null;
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

        $token = $user->createToken('doxaos_mobile_app_token')->plainTextToken;

        $this->attendanceService->punchIn($user, $request->ip(), 'DoxaOS Mobile/Desktop App');
        event(new StaffLoggedInEvent($user, $request->ip(), 'DoxaOS Mobile/Desktop App'));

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
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'No account found with this email.'], 404);
        }

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        PasswordResetOtp::where('email', $request->email)->delete();

        PasswordResetOtp::create([
            'email'      => $request->email,
            'otp'        => $otp,
            'expires_at' => now()->addMinutes(10),
            'used'       => false,
        ]);

        try {
            Mail::to($request->email)->send(new PasswordResetOtpMail($otp, $user->name));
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
        $validated = $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|string|size:6',
        ]);

        $record = PasswordResetOtp::where('email', $validated['email'])
            ->where('otp', $validated['otp'])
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
