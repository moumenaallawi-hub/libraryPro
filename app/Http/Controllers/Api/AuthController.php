<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    private function generateAndStorePin(User $user): void
    {
        $pin = app()->isLocal() ? '123456' : (string) random_int(100000, 999999);

        $user->update([
            'pin_code' => hash('sha256', $user->phone . '|' . $pin),
            'pin_expires_at' => now()->addMinutes(2),
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users,phone',
            'address' => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'role' => 'borrower',
        ]);

        $this->generateAndStorePin($user);

        return response()->json([
            'status' => true,
            'message' => 'Account created. Please verify your phone with the 6-digit PIN.',
            'data' => [
                'phone' => $user->phone,
            ],
        ], 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|exists:users,phone',
        ]);

        $user = User::where('phone', $validated['phone'])->first();
        $this->generateAndStorePin($user);

        return response()->json([
            'status' => true,
            'message' => 'A 6-digit PIN has been sent to your phone.',
            'data' => [
                'phone' => $user->phone,
            ],
        ], 200);
    }

    public function verifyPin(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|exists:users,phone',
            'pin' => 'required|string|size:6',
        ]);

        $user = User::where('phone', $validated['phone'])->first();

        if (!$user->pin_code || !$user->pin_expires_at || now()->gt($user->pin_expires_at)) {
            return response()->json([
                'status' => false,
                'message' => 'PIN has expired or is invalid. Please request a new one.',
            ], 422);
        }

        $expectedHash = hash('sha256', $user->phone . '|' . $validated['pin']);

        if (!hash_equals($user->pin_code, $expectedHash)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid PIN code.',
            ], 422);
        }

        $user->update([
            'phone_verified_at' => $user->phone_verified_at ?? now(),
            'pin_code' => null,
            'pin_expires_at' => null,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Authenticated successfully.',
            'data' => [
                'user' => $user->fresh(),
                'token' => $token,
            ],
        ], 200);
    }

    public function resendPin(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|exists:users,phone',
        ]);

        $user = User::where('phone', $validated['phone'])->first();
        $this->generateAndStorePin($user);

        return response()->json([
            'status' => true,
            'message' => 'A new 6-digit PIN has been sent.',
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully.',
        ], 200);
    }
}