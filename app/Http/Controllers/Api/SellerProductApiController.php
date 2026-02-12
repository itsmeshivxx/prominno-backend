<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SellerProductApiController extends Controller
{
    /**
     * STEP 5 + STEP 8 — Add Product with Brand Images
     */
    public function store(Request $request)
    {
        if ($request->user()->role !== 'seller') {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: Seller access only'
            ], 403);
        }

        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_description' => 'required|string',
            'brands' => 'required|array|min:1',
            'brands.*.brand_name' => 'required|string',
            'brands.*.brand_detail' => 'required|string',
            'brands.*.price' => 'required|numeric|min:0',
            'brands.*.image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        DB::beginTransaction();

        try {
            $product = Product::create([
                'seller_id' => $request->user()->id,
                'product_name' => $request->product_name,
                'product_description' => $request->product_description,
            ]);

            foreach ($request->brands as $brand) {

                $imagePath = null;

                if (isset($brand['image'])) {
                    $imagePath = $brand['image']->store('brands', 'public');
                }

                $product->brands()->create([
                    'brand_name'   => $brand['brand_name'],
                    'brand_detail' => $brand['brand_detail'],
                    'price'        => $brand['price'],
                    'brand_image'  => $imagePath,
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Product added successfully',
                'data' => [
                    'product_id' => $product->id
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Failed to create product',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * STEP 6 — Seller Product Listing
     */
    public function index(Request $request)
    {
        if ($request->user()->role !== 'seller') {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: Seller access only'
            ], 403);
        }

        $products = Product::with('brands')
            ->where('seller_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Product list fetched successfully',
            'data' => $products
        ], 200);
    }

    /**
     * STEP 7 — Seller Delete Product (Ownership Check)
     */
    public function destroy(Request $request, $id)
    {
        if ($request->user()->role !== 'seller') {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized: Seller access only'
            ], 403);
        }

        $product = Product::where('id', $id)
            ->where('seller_id', $request->user()->id)
            ->first();

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found or not authorized'
            ], 404);
        }

        DB::beginTransaction();

        try {
            $product->brands()->delete();
            $product->delete();

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Product deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Failed to delete product'
            ], 500);
        }
    }
}
