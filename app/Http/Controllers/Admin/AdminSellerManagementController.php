<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSellerManagementController extends Controller
{
    /**
     * List all sellers
     */
    public function index()
    {
        $sellers = User::where('role', 'seller')->paginate(10);
        return view('admin.sellers.index', compact('sellers'));
    }

    /**
     * Show create seller form
     */
    public function create()
    {
        return view('admin.sellers.create');
    }

    /**
     * Store new seller
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'mobile'   => 'required',
            'country'  => 'required|string',
            'state'    => 'required|string',
            'skills'   => 'required|string',
            'password' => 'required|min:6|confirmed',
        ]);

        // Convert comma-separated skills into array
        $skillsArray = array_map('trim', explode(',', $request->skills));

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'mobile'   => $request->mobile,
            'country'  => $request->country,
            'state'    => $request->state,
            'skills'   => $skillsArray,
            'password' => Hash::make($request->password),
            'role'     => 'seller',
        ]);

        return redirect()
            ->route('admin.sellers.index')
            ->with('success', 'Seller created successfully');
    }

    /**
     * Show edit seller form
     */
    public function edit($id)
    {
        $seller = User::where('id', $id)
            ->where('role', 'seller')
            ->firstOrFail();

        return view('admin.sellers.edit', compact('seller'));
    }

    /**
     * Update seller
     */
    public function update(Request $request, $id)
    {
        $seller = User::where('id', $id)
            ->where('role', 'seller')
            ->firstOrFail();

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $seller->id,
            'mobile'  => 'required',
            'country' => 'required|string',
            'state'   => 'required|string',
            'skills'  => 'required|string',
        ]);

        // Convert comma-separated skills into array
        $skillsArray = array_map('trim', explode(',', $request->skills));

        $seller->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'mobile'  => $request->mobile,
            'country' => $request->country,
            'state'   => $request->state,
            'skills'  => $skillsArray,
        ]);

        return redirect()
            ->route('admin.sellers.index')
            ->with('success', 'Seller updated successfully');
    }

    /**
     * Delete seller
     */
    public function destroy($id)
    {
        $seller = User::where('id', $id)
            ->where('role', 'seller')
            ->firstOrFail();

        $seller->delete();

        return redirect()
            ->route('admin.sellers.index')
            ->with('success', 'Seller deleted successfully');
    }
}
