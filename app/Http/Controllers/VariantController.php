<?php

namespace App\Http\Controllers;

use App\Models\Variant;
use App\Models\Product;
use Illuminate\Http\Request;

class VariantController extends Controller
{
    public function index()
    {
        $variants = Variant::with('product')->orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('variants.index', compact('variants', 'products'));
    }

    public function store(Request $request)
    {
        if (Product::count() === 0) {
            return response()->json([
                'message' => 'Deber crear un producto primero'
            ], 422);
        }

        $data = $request->validate([
            'name' => 'required|string|min:3',
            'product_id' => 'required|exists:products,id',
        ]);

        $data['created_by'] = auth()->id();

        $variant = Variant::create($data);

        return response()->json($variant);
    }

    public function update(Request $request, Variant $variant)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'product_id' => 'required|exists:products,id',
        ]);

        $data['updated_by'] = auth()->id();

        $variant->update($data);

        return response()->json($variant);
    }

    public function stock($id)
    {
        $variant = \App\Models\Variant::findOrFail($id);

        $date = request('date') ?? now()->toDateString();

        return response()->json([
            'initial' => $variant->getInitialStock($date)
        ]);
    }

    public function destroy(Variant $variant)
    {
        // 🚫 verificar si tiene historial
        $hasRecords = $variant->dailyRecords()->exists();

        if ($hasRecords) {
            return response()->json([
                'message' => 'No puedes eliminar esta variante porque tiene ventas registradas'
            ], 422);
        }

        $variant->delete();

        return response()->json([
            'message' => 'Variante eliminada correctamente'
        ]);
    }
}