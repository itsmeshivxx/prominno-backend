<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Http\Request;

class AdminProductOverviewController extends Controller
{
    public function index()
    {
        $products = Product::with(['seller', 'brands'])
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $sellers = User::where('role', 'seller')->get();
        return view('admin.products.create', compact('sellers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'seller_id' => 'required|exists:users,id',
            'product_name' => 'required|string',
            'product_description' => 'required|string',
            'brands.*.brand_name' => 'required|string',
            'brands.*.brand_detail' => 'required|string',
            'brands.*.price' => 'required|numeric|min:0',
        ]);

        $product = Product::create([
            'seller_id' => $request->seller_id,
            'product_name' => $request->product_name,
            'product_description' => $request->product_description,
        ]);

        foreach ($request->brands as $brand) {
            Brand::create([
                'product_id'   => $product->id,
                'brand_name'   => $brand['brand_name'],
                'brand_detail' => $brand['brand_detail'],
                'price'        => $brand['price'],
            ]);
        }

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product added successfully');
    }

    public function viewPdf($id)
    {
        $product = Product::with('brands')->findOrFail($id);
        $totalPrice = $product->brands->sum('price');

        $pdf = \PDF::loadView('admin.products.pdf', compact('product', 'totalPrice'));
        return $pdf->stream('product_'.$product->id.'.pdf');
    }

    public function edit($id)
    {
        $product = Product::with('brands')->findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'product_name' => 'required|string',
            'product_description' => 'required|string',
        ]);

        Product::findOrFail($id)->update(
            $request->only('product_name', 'product_description')
        );

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->brands()->delete();
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully');
    }
}
