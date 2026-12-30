<?php

namespace App\Http\Controllers\Admin;

use App\Events\StaffLoggedInEvent;
use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Models\AuthOtp;
use App\Models\Business;
use App\Models\User;
use App\Services\Sms\SmsService;
use App\Services\Staff\AttendanceService;
use App\Services\Staff\LogoutGateService;
use App\Services\WhatsApp\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService,
        protected LogoutGateService $logoutGate,
        protected SmsService $smsService,
        protected WhatsAppService $whatsAppService
    ) {}

    /**
     * Dispatch SMS OTP for Web Sign-In.
     */
    public function sendOtp(Request $request): JsonResponse
    {
        $input = trim((string) ($request->input('email_or_phone') ?? $request->input('phone') ?? $request->input('login')));

        if (empty($input)) {
            return response()->json(['status' => 'error', 'message' => 'Please enter your registered mobile number or email.'], 422);
        }

        $user = User::where('phone', $input)
            ->orWhere('email', $input)
            ->orWhere('personal_email', $input)
            ->first();

        if (!$user) {
            return response()->json(['status' => 'error', 'message' => "No account found registered with '{$input}'."], 404);
        }

        if (!$user->is_active) {
            return response()->json(['status' => 'error', 'message' => 'Account is suspended. Please contact administrator.'], 403);
        }

        $otp = (string) random_int(100000, 999999);

        AuthOtp::where('identifier', $input)
            ->orWhere('phone', $user->phone)
            ->orWhere('email', $user->email)
            ->delete();

        $isPhone = !empty($user->phone) && ($input === $user->phone || preg_match('/^[0-9+ ]+$/', $input));
        $channel = $isPhone ? 'SMS' : 'EMAIL';

        AuthOtp::create([
            'identifier' => $input,
            'phone'      => $user->phone,
            'email'      => $user->email,
            'otp'        => $otp,
            'channel'    => $channel,
            'expires_at' => now()->addMinutes(10),
            'used'       => false,
        ]);

        if (!empty($user->phone)) {
            $this->smsService->sendOtp($user->phone, $otp);
            try {
                $this->whatsAppService->sendMessage($user->phone, "🔐 Your Doxa Business OS Login OTP is: *{$otp}*.\nValid for 10 minutes.");
            } catch (\Throwable $e) {}
        }

        if (!empty($user->email)) {
            try {
                Mail::to($user->email)->send(new PasswordResetOtpMail($otp, $user->name));
            } catch (\Throwable $e) {}
        }

        $destLabel = $isPhone 
            ? 'mobile (' . substr($user->phone, 0, 3) . '****' . substr($user->phone, -3) . ')'
            : 'email (' . substr($user->email, 0, 3) . '****' . strstr($user->email, '@') . ')';

        $res = [
            'status'  => 'success',
            'message' => "6-digit OTP sent via SMS to {$destLabel}.",
            'channel' => $channel,
        ];

        if (!app()->isProduction() && (app()->environment('local') || $this->smsService->isSimulator())) {
            $res['test_mode'] = true;
            $res['otp'] = $otp;
            $res['demo_otp'] = $otp;
        } else {
            $res['test_mode'] = false;
        }

        return response()->json($res);
    }

    /**
     * Verify SMS OTP and complete Web Sign-In.
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $input = trim((string) ($request->input('email_or_phone') ?? $request->input('phone') ?? $request->input('login')));
        $otp = trim((string) $request->input('otp'));

        if (empty($input) || empty($otp)) {
            return response()->json(['status' => 'error', 'message' => 'Both mobile/email and 6-digit OTP are required.'], 422);
        }

        $user = User::where('phone', $input)
            ->orWhere('email', $input)
            ->orWhere('personal_email', $input)
            ->first();

        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'No account found with this identifier.'], 404);
        }

        if (!$user->is_active) {
            return response()->json(['status' => 'error', 'message' => 'Account is suspended. Please contact administrator.'], 403);
        }

        $otpRecord = AuthOtp::where(function ($q) use ($input, $user) {
                $q->where('identifier', $input)
                  ->orWhere('phone', $user->phone)
                  ->orWhere('email', $user->email);
            })
            ->where('otp', $otp)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if (!$otpRecord) {
            return response()->json(['status' => 'error', 'message' => 'Invalid or expired OTP code.'], 422);
        }

        $otpRecord->update(['used' => true]);

        Auth::login($user, $request->boolean('remember', true));
        $request->session()->regenerate();
        Session::put('active_business_id', $user->business_id ?? 1);

        if ($request->boolean('auto_punchin', true)) {
            $this->attendanceService->punchIn($user, $request->ip(), $request->userAgent());
            event(new StaffLoggedInEvent($user, $request->ip(), $request->userAgent()));
        }

        return response()->json([
            'status'   => 'success',
            'message'  => "Welcome back, {$user->name}!",
            'redirect' => route('admin.dashboard'),
        ]);
    }

    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        $businesses = Business::where('is_active', true)->get();
        return response()
            ->view('auth.login', compact('businesses'))
            ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sun, 02 Jan 1990 00:00:00 GMT');
    }

    public function login(Request $request)
    {
        $loginValue = $request->input('email_or_phone') ?? $request->input('login') ?? $request->input('email');
        $request->merge(['email_or_phone' => $loginValue]);

        $credentials = $request->validate([
            'email_or_phone' => 'required|string',
            'password' => 'required|string',
        ], [
            'email_or_phone.required' => 'Please enter your email or phone number.',
            'password.required' => 'Please enter your password.',
        ]);

        $loginInput = trim($credentials['email_or_phone']);
        $normalizedEmail = strtolower($loginInput);
        $digitsOnly = preg_replace('/\D/', '', $loginInput);
        $normalizedPhone = (strlen($digitsOnly) > 10 && (str_starts_with($digitsOnly, '91') || str_starts_with($digitsOnly, '0')))
            ? substr($digitsOnly, -10)
            : $digitsOnly;

        $user = User::where(function ($query) use ($loginInput, $normalizedEmail, $normalizedPhone) {
            $query->whereRaw('LOWER(email) = ?', [$normalizedEmail])
                ->orWhereRaw('LOWER(personal_email) = ?', [$normalizedEmail])
                ->orWhere('phone', $loginInput);

            if (!empty($normalizedPhone)) {
                $query->orWhere('phone', $normalizedPhone);
            }
        })->first();

        $passwordMatches = false;
        if ($user) {
            $inputPass = $credentials['password'];
            $passwordMatches = Hash::check($inputPass, $user->password)
                || Hash::check(strtolower($inputPass), $user->password)
                || Hash::check(ucfirst($inputPass), $user->password);
        }

        if ($user && $passwordMatches) {
            if (!$user->is_active) {
                return back()->withErrors(['email_or_phone' => 'Account is suspended. Please contact administrator.']);
            }

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            // Set active business
            Session::put('active_business_id', $user->business_id ?? 1);

            // Auto punch-in attendance
            $this->attendanceService->punchIn($user, $request->ip(), $request->userAgent());
            event(new StaffLoggedInEvent($user, $request->ip(), $request->userAgent()));

            return redirect()->intended(route('admin.dashboard'))->with('success', "Welcome back, {$user->name}!");
        }

        return back()->withErrors([
            'email_or_phone' => 'Invalid credentials provided.',
        ])->onlyInput('email_or_phone');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user && !$this->logoutGate->canLogout($user)) {
            return redirect()->route('admin.staff.worklog.create')
                ->with('warning', '⚠️ Logout Locked: You must submit today\'s work report before signing out.');
        }

        if ($user) {
            $this->attendanceService->punchOut($user);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }

    public function switchBusiness(Request $request)
    {
        $businessId = $request->validate([
            'business_id' => 'required',
        ])['business_id'];

        if (Auth::user()?->role === 'super_admin') {
            Session::put('active_business_id', $businessId);
            return back()->with('success', 'Active business switched successfully.');
        }

        return back()->with('error', 'Only Super Admin can switch business context.');
    }
}
