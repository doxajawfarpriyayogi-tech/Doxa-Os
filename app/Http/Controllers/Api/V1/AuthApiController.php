<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\StaffLoggedInEvent;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Staff\AttendanceService;
use App\Services\Staff\LogoutGateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    public function __construct(
        protected AttendanceService $attendanceService,
        protected LogoutGateService $logoutGate
    ) {}

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string',
            'fcm_token' => 'nullable|string',
        ]);

        $user = User::where('phone', $validated['phone'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid mobile or password.'], 401);
        }

        if (!$user->is_active) {
            return response()->json(['status' => 'error', 'message' => 'Account is suspended.'], 403);
        }

        if (!empty($validated['fcm_token'])) {
            $user->update(['fcm_token' => $validated['fcm_token']]);
        }

        $token = $user->createToken('flutter_staff_token')->plainTextToken;

        $this->attendanceService->punchIn($user, $request->ip(), 'Flutter App Client');
        event(new StaffLoggedInEvent($user, $request->ip(), 'Flutter App Client'));

        return response()->json([
            'status' => 'success',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'role' => $user->role,
                'business_id' => $user->business_id,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$this->logoutGate->canLogout($user)) {
            return response()->json([
                'status' => 'locked',
                'message' => 'Logout Locked: You must submit today\'s Daily Work Report before logging out.',
            ], 423);
        }

        $this->attendanceService->punchOut($user);
        $user->currentAccessToken()->delete();

        return response()->json(['status' => 'success', 'message' => 'Logged out successfully.']);
    }
}
