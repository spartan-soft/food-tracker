<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('name')->get();

        return view('products.index', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        $product = Product::create($data);


        return response()->json($product);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $data['updated_by'] = auth()->id();
        
        $product->update($data);

        return response()->json($product);
    }

    public function destroy(Product $product)
    {
        if ($product->variants()->exists()) {
            return response()->json([
                'message' => 'No puedes eliminar este producto porque tiene variantes asociadas'
            ], 422);
        }

        $product->delete();

        return response()->json(['ok' => true]);
    }
}