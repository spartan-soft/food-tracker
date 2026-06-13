<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date ?? now()->toDateString();

        $records = \App\Models\DailyRecord::with('variant.product')
            ->where('date', $date)
            ->get();

        $totalSold = 0;
        $totalMoney = 0;

        $byVariant = [];
        $labels = [];
        $data = [];

        foreach ($records as $r) {

            $sold = $r->sold;

            $totalSold += $sold;

            $money = $r->total;
            $totalMoney += $money;

            $byVariant[] = [
                'name' => $r->variant->name,
                'sold' => $sold,
                'total' => $money
            ];

            $labels[] = $r->variant->name;
            $data[] = $sold;
        }

        $topVariant = null;

        if (count($byVariant) > 0) {

            $topVariant = collect($byVariant)
                ->sortByDesc('sold')
                ->first();
        }

        // Fix #12: semanas relativas a la fecha filtrada, no siempre a hoy
        $refDate  = \Carbon\Carbon::parse($date);
        $weekNow  = $refDate->copy()->startOfWeek();
        $weekLast = $refDate->copy()->subWeek()->startOfWeek();

        $calcWeek = function ($start) {
            return \App\Models\DailyRecord::with('variant.product')
                ->whereBetween('date', [
                    $start,
                    $start->copy()->endOfWeek()
                ])
                ->get()
                ->sum(function ($r) {
                    $sold = $r->sold;
                    return $r->total;
                });
        };

        $currentWeek = $calcWeek($weekNow);
        $lastWeek = $calcWeek($weekLast);

        return view('dashboard.index', compact(
            'totalSold',
            'totalMoney',
            'byVariant',
            'labels',
            'data',
            'date',
            'currentWeek',
            'lastWeek',
            'topVariant',
            'weekNow',    // Fix #12: para mostrar rango real en el label
            'weekLast',
        ));
    }

    public function chartByDays(Request $request)
    {
        $start = $request->start ?? now()->subDays(7)->toDateString();
        $end = $request->end ?? now()->toDateString();

        $records = \App\Models\DailyRecord::with('variant.product')
            ->whereBetween('date', [$start, $end])
            ->get()
            ->groupBy('date');

        $labels = [];
        $data = [];

        foreach ($records as $date => $items) {

            $totalDay = 0;

            foreach ($items as $r) {
                $sold = $r->sold;
                $totalDay += $r->total;
            }

            $labels[] = $date;
            $data[] = $totalDay;
        }

        return view('dashboard.days', compact('labels', 'data', 'start', 'end'));
    }
    
    public function reportIndex()
    {
        return view('reports.index');
    }

    public function report(Request $request)
    {
        $mode = $request->mode ?? 'day';

        if ($mode === 'range') {

            $request->validate([
                'start' => 'required|date',
                'end'   => 'required|date|after_or_equal:start',
            ]);

            $start = $request->start;
            $end   = $request->end;

            $records = \App\Models\DailyRecord::with('variant.product')
                ->whereBetween('date', [$start, $end])
                ->orderBy('date')
                ->get()
                ->groupBy(fn ($r) => $r->date->toDateString());

            $filename = "reporte_{$start}_{$end}.pdf";

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                'reports.daily',
                compact('records', 'mode', 'start', 'end')
            );

        } else {

            $request->validate([
                'date' => 'required|date',
            ]);

            $date = $request->date;

            $records = \App\Models\DailyRecord::with('variant.product')
                ->where('date', $date)
                ->get();

            $filename = "reporte_{$date}.pdf";

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                'reports.daily',
                compact('records', 'mode', 'date')
            );
        }

        return $pdf->download($filename);
    }
}