<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSellerApiController extends Controller
{
    /**
     * STEP 3 — Create Seller (Admin Only)
     */
    public function store(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: Admin access only'
            ], 403);
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'mobile'   => 'required|string',
            'country'  => 'required|string',
            'state'    => 'required|string',
            'skills'   => 'required|array|min:1'
        ]);

        $seller = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'mobile'   => $request->mobile,
            'country'  => $request->country,
            'state'    => $request->state,
            'skills'   => $request->skills,
            'role'     => 'seller'
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Seller created successfully',
            'data' => $seller
        ], 201);
    }

    /**
     * STEP 4 — List Sellers with Pagination (Admin Only)
     */
    public function index(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: Admin access only'
            ], 403);
        }

        $sellers = User::where('role', 'seller')
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Seller list fetched successfully',
            'data' => $sellers
        ], 200);
    }
}
