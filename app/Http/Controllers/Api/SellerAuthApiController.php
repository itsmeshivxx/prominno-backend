<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SellerAuthApiController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $seller = User::where('email', $request->email)
            ->where('role', 'seller')
            ->first();

        if (!$seller || !Hash::check($request->password, $seller->password)) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid seller credentials'
            ], 401);
        }

        return response()->json([
            'status' => true,
            'message' => 'Seller login successful',
            'data' => [
                'token' => $seller->createToken('seller-token')->plainTextToken,
                'role'  => 'seller'
            ]
        ], 200);
    }
}
