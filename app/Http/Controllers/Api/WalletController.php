<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
class WalletController extends Controller
{
    public function deposit(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        if($user->role !== 'borrower') {
            return response()->json([
                'status' => false,
                'message' => 'You can only deposit to borrower accounts',
            ], 422);
        }

        $user->increment('wallet_balance', $validatedData['amount']);

        return response()->json([
            'status' => true,
            'message' => 'Deposit successful',
            'data' => [
                'user_id' => $user->id,
                'new_wallet_balance' =>$user->fresh()->wallet_balance,
            ],
        ], 200);
    }
}
