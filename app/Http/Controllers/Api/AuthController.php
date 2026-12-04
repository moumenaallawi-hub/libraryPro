<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
     public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:users,phone',
            'password' => 'required|string|min:8|confirmed',
            'address' => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name' => $validatedData['name'],
            'phone' => $validatedData['phone'],
            'password' => bcrypt($validatedData['password']),
            'role' => 'borrower', // Default role is 'borrower' if not provided
            $validatedData['address'] ?? null,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;//to generate token

        return response()->json(['message' => 'User registered successfully',
        'user' => $user ,
        'token'=> $token ,
        'status' => true,
        ],
        201);
    }



    public function login(Request $request)
    {
        $credentials = $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json([
            'status' => false,
            'message' => 'Invalid credentials(Phone Number or Password)'], 401);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json(['message' => 'Login successful',
        'user' => $user,
        'token' => $token, 
        'status'=> true,
        'token_type' => 'Bearer'], 200);
    }



    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();// شان إذا المستخدم فاتح من جهازين، ينعمل تسجيل خروج بس من الجهاز الحالي
        return response()->json([
        'message' => 'Logged out successfully',
        'status'=> true,
        ], 200);
    }
    




}
 

