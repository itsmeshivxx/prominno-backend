<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use PDF;

class SellerProductManagementController extends Controller
{
    public function index()
    {
        $products = Product::where('seller_id', auth()->id())
            ->with('brands')
            ->latest()
            ->paginate(10);

        return view('seller.products.index', compact('products'));
    }

    public function create()
    {
        return view('seller.products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'product_description' => 'required|string',
            'brand_name.*' => 'required|string|max:255',
            'brand_detail.*' => 'required|string',
            'price.*' => 'required|numeric|min:0',
            'brand_image.*' => 'required|image|mimes:jpg,jpeg,png',
        ]);

        $product = Product::create([
            'seller_id' => auth()->id(),
            'product_name' => $request->product_name,
            'product_description' => $request->product_description,
        ]);

        foreach ($request->brand_name as $index => $name) {
            $imagePath = $request->brand_image[$index]->store('brands', 'public');

            $product->brands()->create([
                'brand_name' => $name,
                'brand_detail' => $request->brand_detail[$index],
                'price' => $request->price[$index],
                'brand_image' => $imagePath,
            ]);
        }

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Product added successfully');
    }

    /**
     * View product PDF
     */
    public function viewPdf($id)
    {
        $product = Product::with('brands')
            ->where('id', $id)
            ->where('seller_id', auth()->id())
            ->firstOrFail();

        $totalPrice = $product->brands->sum('price');

        $pdf = PDF::loadView('seller.products.pdf', compact('product', 'totalPrice'));

        return $pdf->stream('product_' . $product->id . '.pdf');
    }

    /**
     * Delete product
     */
    public function destroy($id)
    {
        $product = Product::where('id', $id)
            ->where('seller_id', auth()->id())
            ->firstOrFail();

        $product->delete();

        return redirect()
            ->route('seller.products.index')
            ->with('success', 'Product deleted successfully');
    }
}
