<?php

namespace App\Http\Controllers\Admin;

use App\Events\StaffLoggedInEvent;
use App\Http\Controllers\Controller;
use App\Models\Business;
use App\Models\User;
use App\Services\Staff\AttendanceService;
use App\Services\Staff\LogoutGateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService,
        protected LogoutGateService $logoutGate
    ) {}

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

        $user = User::where('email', $loginInput)
            ->orWhere('personal_email', $loginInput)
            ->orWhere('phone', $loginInput)
            ->first();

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
