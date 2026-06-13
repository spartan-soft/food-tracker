<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CashRegister;
use App\Models\DailyRecord;

class CashRegisterController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date ?? now()->toDateString();

        $registers = CashRegister::orderByDesc('date')->paginate(15);

        $cash = CashRegister::where('date', $date)->first();

        $records = DailyRecord::with('variant.product')
            ->where('date', $date)
            ->get();

        $byVariant = $records->map(fn($r) => [
            'name'  => $r->variant->name,
            'sold'  => $r->sold,
            'total' => $r->total,
        ]);

        return view('cash.index', compact('registers', 'cash', 'date', 'byVariant'));
    }

    public function update(Request $request, $date)
    {
        $request->validate([
            'real_total' => 'required|numeric|min:0',
        ]);

        $cash = CashRegister::where('date', $date)->firstOrFail();

        // Fix #10: no permitir modificar una caja cerrada
        if ($cash->is_closed) {
            return response()->json([
                'message' => 'Esta caja ya fue cerrada y no puede modificarse.'
            ], 422);
        }

        $difference = $request->real_total - $cash->system_total;

        $cash->update([
            'real_total' => $request->real_total,
            'difference' => $difference,
            'updated_by' => auth()->id(),
        ]);

        return response()->json([
            'message'    => 'Caja actualizada',
            'difference' => $difference,
        ]);
    }

    // Fix #10: nuevo endpoint para cerrar la caja
    public function close($date)
    {
        $cash = CashRegister::where('date', $date)->firstOrFail();

        if ($cash->is_closed) {
            return response()->json(['message' => 'La caja ya estaba cerrada.'], 422);
        }

        if ($cash->real_total === null) {
            return response()->json(['message' => 'Debes ingresar el total real antes de cerrar.'], 422);
        }

        $cash->update([
            'is_closed' => true,
            'closed_at' => now(),
            'closed_by' => auth()->id(),
        ]);

        return response()->json(['message' => 'Caja cerrada correctamente.']);
    }

    public function show($date)
    {
        $cash = CashRegister::where('date', $date)->first();

        if (!$cash) {
            return response()->json(['message' => 'No hay registro de caja para esta fecha'], 404);
        }

        return response()->json($cash);
    }
}