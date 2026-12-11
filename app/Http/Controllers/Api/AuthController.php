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
            'phone' => [
                'required',
                'string',
                'max:20',
                'unique:users,phone',
                'regex:/^\+9639\d{8}$/',
            ],
            'password' => 'required|string|min:8|confirmed',
            'address' => 'nullable|string|max:255',
        ]);

        $otp=(string) config('services.otp.default_code');

        $user = User::create([
            'name' => $validatedData['name'],
            'phone' => $validatedData['phone'],
            'password' => bcrypt($validatedData['password']),
            'role' => 'borrower', // Default role is 'borrower' if not provided
            'address' => $validatedData['address'] ?? null,
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(2),
            'phone_verified_at' => null,
        ]);


        return response()->json([
        'message' => 'User registered successfully, you have to send verification code',
        'user' => $user ,
        'expires_in_seconds' => 120,
        'status' => true,
        ],
        201);
    }

    public function verifyOtp(Request $request)
    {
        $validatedData=$request->validate([
            'phone'=>['required','string','regex:/^\+9639\d{8}$/'],
            'otp_code'=>['required','string','size:6'],
        ]);

        $user=User::where('phone', $validatedData['phone'])->first();

        if(!$user){
            return response()->json([
                'message' => 'user not found',
                'status' => false,
            ],404);
        }elseif($user->phone_verified_at !== null){
             return response()->json([
                'message' => 'you have already activated your account',
                'status' => false,
            ],400);
        }elseif(is_null($user->otp_code) || $user->otp_code!==$validatedData['otp_code'])
        {
             return response()->json([
                'message' => 'Invalid verification code',
                'status' => false,
            ],422);
        }elseif(!$user->otp_expires_at || $user->otp_expires_at->isPast())
        {
            return response()->json([
                'message' => 'your verification code has expired, please request a new one',
                'status' => false,
            ],422);
        }

        $user->update([
            'phone_verified_at' => now(),
            'otp_code' => null,
            'otp_expires_at' => null,
            ]);

            
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'your account has been activated successfully',
            'user' => $user->fresh(),
            'token' => $token, 
            'status' => true,
            'token_type' => 'Bearer'
        ],200);

    }


    public function resendOtp(Request $request)
    {
        $validatedData = $request->validate([
            'phone' => [
                'required',
                'string',
                'regex:/^\+9639\d{8}$/'],
        ]);

        $user = User::where('phone', $validatedData['phone'])->first();

        if (!$user) {
            return response()->json([
                'message' => 'User not found',
                'status' => false,
            ], 404);
        } elseif ($user->phone_verified_at !== null) {
            return response()->json([
                'message' => 'You have already activated your account',
                'status' => false,
            ], 400);
        }

        $otp = (string) config('services.otp.default_code');
        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => now()->addMinutes(2),
        ]);

        return response()->json([
            'message' => 'A new verification code has been sent to your phone',
            'expires_in_seconds' => 120,
            'status' => true,
        ], 200);
    }



    public function login(Request $request)
    {
        $credentials = $request->validate([
            'phone' => [
            'required',
            'string',
            'regex:/^\+9639\d{8}$/'
            ],
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($credentials)) {
            return response()->json([
            'status' => false,
            'message' => 'Invalid credentials(Phone Number or Password)'], 401);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();


        if(is_null($user->phone_verified_at)){

        return response()->json([
            'message' => 'Please verify your phone number first',
            'status' => false,
            ],403);

        }else{

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json(['message' => 'Login successful',
        'user' => $user,
        'token' => $token, 
        'status'=> true,
        'token_type' => 'Bearer'], 200);
    }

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
 

