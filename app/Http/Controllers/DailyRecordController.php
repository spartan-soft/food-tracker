<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Variant;
use App\Models\Product;
use App\Models\DailyRecord;
use App\Models\CashRegister;

class DailyRecordController extends Controller
{
    public function index()
    {
        $variants = Variant::with('product')->orderBy('name')->get();

        return view('daily-records.index', compact('variants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'                      => 'required|date',
            'items'                     => 'required|array|min:1',
            'items.*.variant_id'        => 'required|exists:variants,id',
            'items.*.daily_input'       => 'required|integer|min:0',
            'items.*.final_quantity'    => 'required|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            $totalSystem = 0;
            $usedVariants = [];

            foreach ($request->items as $item) {

                if (in_array($item['variant_id'], $usedVariants)) {
                    throw new \Exception('Duplicate variant detected');
                }

                $usedVariants[] = $item['variant_id'];

                $variant = Variant::with('product')->findOrFail($item['variant_id']);

                // Fix #2: recalcular initial_quantity en cada guardado para que
                // correcciones retroactivas sean consistentes.
                $initial = $variant->getInitialStock($request->date);

                $dailyInput = (int) $item['daily_input'];
                $final      = (int) $item['final_quantity'];
                $available  = $initial + $dailyInput;

                if ($final > $available) {
                    throw new \Exception('Invalid stock');
                }

                $sold = $available - $final;

                if ($sold < 0) {
                    throw new \Exception('Invalid stock calculation');
                }

                $total = $sold * $variant->product->unit_price;

                // Fix #3: updateOrCreate guarda correctamente los valores actualizados.
                // initial_quantity se recalcula en cada guardado (no confiar en el previo).
                DailyRecord::updateOrCreate(
                    [
                        'date'       => $request->date,
                        'variant_id' => $variant->id,
                    ],
                    [
                        'initial_quantity' => $initial,
                        'daily_input'      => $item['daily_input'],
                        'final_quantity'   => $item['final_quantity'],
                        'created_by'       => auth()->id(),
                        'updated_by'       => auth()->id(),
                    ]
                );

                $totalSystem += $total;
            }

            // Fix #13: created_by ahora está en $fillable de CashRegister
            CashRegister::updateOrCreate(
                ['date' => $request->date],
                [
                    'system_total' => $totalSystem,
                    'created_by'   => auth()->id(),
                    'updated_by'   => auth()->id(),
                ]
            );

            DB::commit();

            return response()->json([
                'message' => 'Saved successfully',
                'total'   => $totalSystem,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
    }

    // Fix #6 + #7: nuevo endpoint que devuelve los registros ya guardados para una fecha
    public function forDate(Request $request)
    {
        $date = $request->validate(['date' => 'required|date'])['date'];

        $records = DailyRecord::with('variant.product')
            ->where('date', $date)
            ->get()
            ->map(fn($r) => [
                'variant_id'     => $r->variant_id,
                'initial'        => $r->initial_quantity,
                'daily_input'    => $r->daily_input,
                'final_quantity' => $r->final_quantity,
            ]);

        $cash = CashRegister::where('date', $date)->first();

        return response()->json([
            'records'      => $records,
            'system_total' => $cash?->system_total,
        ]);
    }

    public function history(Request $request)
    {
        // Fix #11: filtros por fecha exacta, rango y variante
        $date       = $request->date;
        $dateFrom   = $request->date_from;
        $dateTo     = $request->date_to;
        $variantId  = $request->variant_id;

        $allVariants = Variant::with('product')->orderBy('name')->get();

        $query = DailyRecord::with('variant.product');

        if ($date) {
            $query->where('date', $date);
        } elseif ($dateFrom || $dateTo) {
            if ($dateFrom) $query->where('date', '>=', $dateFrom);
            if ($dateTo)   $query->where('date', '<=', $dateTo);
        }

        if ($variantId) {
            $query->where('variant_id', $variantId);
        }

        $records = $query->orderByDesc('date')->paginate(20)->withQueryString();

        return view('daily-records.history', compact('records', 'date', 'dateFrom', 'dateTo', 'variantId', 'allVariants'));
    }
}