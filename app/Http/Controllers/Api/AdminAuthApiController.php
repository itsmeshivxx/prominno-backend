<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminAuthApiController extends Controller
{
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email'    => 'required|email',
                'password' => 'required|string',
            ]);

            $admin = User::where('email', $request->email)
                ->where('role', 'admin')
                ->first();

            if (!$admin || !Hash::check($request->password, $admin->password)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Invalid admin credentials'
                ], 401);
            }

            return response()->json([
                'status' => true,
                'message' => 'Admin login successful',
                'data' => [
                    'token' => $admin->createToken('admin-token')->plainTextToken,
                    'role'  => 'admin'
                ]
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation error',
                'errors'  => $e->errors()
            ], 422);
        }
    }
}
