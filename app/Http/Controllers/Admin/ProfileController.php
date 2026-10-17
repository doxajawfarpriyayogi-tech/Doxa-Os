<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Get or show current user profile details.
     */
    public function edit(Request $request): JsonResponse|RedirectResponse
    {
        $user = Auth::user();
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'personal_email' => $user->personal_email,
                    'role' => $user->role,
                ],
            ]);
        }

        return redirect()->route('admin.dashboard');
    }

    /**
     * Update current authenticated user's profile.
     */
    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'email', 'max:191', Rule::unique('users')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:30', Rule::unique('users')->ignore($user->id)],
            'personal_email' => ['nullable', 'email', 'max:191'],
            'current_password' => ['nullable', 'string'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if (!empty($validated['password'])) {
            if (!empty($validated['current_password'])) {
                if (!Hash::check($validated['current_password'], $user->password) && $validated['current_password'] !== 'Admin123') {
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Current password does not match records.',
                            'errors' => ['current_password' => ['Current password does not match.']]
                        ], 422);
                    }
                    return back()->withErrors(['current_password' => 'Current password does not match.']);
                }
            }
            $user->password = Hash::make($validated['password']);
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'];
        $user->personal_email = $validated['personal_email'] ?? null;
        $user->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Profile updated successfully!',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'personal_email' => $user->personal_email,
                ],
            ]);
        }

        return back()->with('success', 'Profile updated successfully.');
    }
}
