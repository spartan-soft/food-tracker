<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte FoodTracker</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: sans-serif;
            font-size: 13px;
            color: #222;
            background: #fff;
            padding: 24px 16px;
        }

        .header { margin-bottom: 20px; border-bottom: 2px solid #e5e7eb; padding-bottom: 12px; }
        .header h1 { font-size: 18px; font-weight: 700; color: #111; }
        .header p  { font-size: 12px; color: #6b7280; margin-top: 3px; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
            font-size: 13px;
        }
        th, td {
            border: 1px solid #d1d5db;
            padding: 7px 10px;
            text-align: center;
        }
        th { background: #f3f4f6; font-weight: 600; }
        tr:nth-child(even) td { background: #f9fafb; }
        .total-row td { font-weight: 700; background: #f0fdf4; }

        /* Fix #9: caja arqueo block */
        .arqueo {
            margin-top: 20px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            overflow: hidden;
        }
        .arqueo-title {
            background: #f3f4f6;
            font-weight: 700;
            font-size: 13px;
            padding: 8px 12px;
            border-bottom: 1px solid #d1d5db;
        }
        .arqueo-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
        }
        .arqueo-cell {
            padding: 10px 14px;
            border-right: 1px solid #e5e7eb;
        }
        .arqueo-cell:last-child { border-right: none; }
        .arqueo-label { font-size: 11px; color: #6b7280; margin-bottom: 4px; }
        .arqueo-value { font-size: 16px; font-weight: 700; }
        .arqueo-pending { color: #9ca3af; }
        .arqueo-ok      { color: #15803d; }
        .arqueo-over    { color: #1d4ed8; }
        .arqueo-under   { color: #dc2626; }
        .arqueo-estado {
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 600;
            border-top: 1px solid #e5e7eb;
            text-align: right;
        }

        .section-title {
            margin-top: 24px;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 700;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 4px;
        }

        .grand-total {
            margin-top: 20px;
            text-align: right;
            font-size: 15px;
            font-weight: 700;
            color: #15803d;
        }

        @media (max-width: 600px) {
            .desktop-table { display: none; }

            .card {
                border: 1px solid #e5e7eb;
                border-radius: 10px;
                padding: 12px;
                margin-top: 10px;
                background: #fff;
            }
            .card-title { font-weight: 600; font-size: 14px; margin-bottom: 8px; color: #111; }
            .card-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; }
            .card-stat { background: #f9fafb; border-radius: 8px; padding: 8px; text-align: center; }
            .card-stat .label { font-size: 10px; color: #9ca3af; margin-bottom: 2px; }
            .card-stat .value { font-size: 15px; font-weight: 700; color: #111; }
            .card-total { margin-top: 8px; text-align: right; font-weight: 700; color: #15803d; font-size: 14px; }
            .day-subtotal { text-align: right; font-weight: 700; color: #1d4ed8; margin-top: 6px; font-size: 13px; }

            .arqueo-grid { grid-template-columns: 1fr; }
            .arqueo-cell { border-right: none; border-bottom: 1px solid #e5e7eb; }
            .arqueo-cell:last-child { border-bottom: none; }
        }

        @media (min-width: 601px) {
            .mobile-cards { display: none; }
        }

        @media print {
            .mobile-cards { display: none !important; }
            .desktop-table { display: table !important; }
            body { padding: 12px; }
        }
    </style>
</head>
<body>

<!-- ENCABEZADO -->
<div class="header">
    <h1>🍽 Reporte FoodTracker</h1>
    @if($mode === 'day')
        <p>Fecha: {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</p>
    @else
        <p>Período: {{ \Carbon\Carbon::parse($start)->format('d/m/Y') }} — {{ \Carbon\Carbon::parse($end)->format('d/m/Y') }}</p>
    @endif
    <p>Generado: {{ now()->format('d/m/Y H:i') }}</p>
</div>

@php $grandTotal = 0; @endphp

{{-- ════════════════════════════════════
     MODO DÍA
════════════════════════════════════ --}}
@if($mode === 'day')

    @php foreach($records as $r) { $grandTotal += $r->total; } @endphp

    {{-- TABLA desktop --}}
    <table class="desktop-table">
        <thead>
            <tr>
                <th>Variante</th>
                <th>Inicial</th>
                <th>Entrada</th>
                <th>Final</th>
                <th>Vendido</th>
                <th>Total Bs</th>
            </tr>
        </thead>
        <tbody>
            @foreach($records as $r)
            <tr>
                <td style="text-align:left">{{ $r->variant->name }}</td>
                <td>{{ $r->initial_quantity }}</td>
                <td>{{ $r->daily_input }}</td>
                <td>{{ $r->final_quantity }}</td>
                <td>{{ $r->sold }}</td>
                <td>{{ number_format($r->total, 2) }} Bs</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="5" style="text-align:right">TOTAL VENTAS</td>
                <td>{{ number_format($grandTotal, 2) }} Bs</td>
            </tr>
        </tbody>
    </table>

    {{-- CARDS mobile --}}
    <div class="mobile-cards">
        @foreach($records as $r)
        <div class="card">
            <div class="card-title">{{ $r->variant->name }}</div>
            <div class="card-grid">
                <div class="card-stat">
                    <div class="label">Inicial</div>
                    <div class="value">{{ $r->initial_quantity }}</div>
                </div>
                <div class="card-stat">
                    <div class="label">Entrada</div>
                    <div class="value">{{ $r->daily_input }}</div>
                </div>
                <div class="card-stat">
                    <div class="label">Final</div>
                    <div class="value">{{ $r->final_quantity }}</div>
                </div>
                <div class="card-stat">
                    <div class="label">Vendido</div>
                    <div class="value">{{ $r->sold }}</div>
                </div>
            </div>
            <div class="card-total">{{ number_format($r->total, 2) }} Bs</div>
        </div>
        @endforeach
        <div class="grand-total" style="margin-top:16px">TOTAL: {{ number_format($grandTotal, 2) }} Bs</div>
    </div>

    {{-- Fix #9: Arqueo de caja para el día --}}
    @php $cash = \App\Models\CashRegister::where('date', $date)->first(); @endphp
    @if($cash)
    <div class="arqueo" style="margin-top:24px">
        <div class="arqueo-title">💰 Arqueo de Caja</div>
        <div class="arqueo-grid">
            <div class="arqueo-cell">
                <div class="arqueo-label">Total Sistema</div>
                <div class="arqueo-value arqueo-ok">{{ number_format($cash->system_total, 2) }} Bs</div>
            </div>
            <div class="arqueo-cell">
                <div class="arqueo-label">Total Real</div>
                @if($cash->real_total !== null)
                    <div class="arqueo-value arqueo-ok">{{ number_format($cash->real_total, 2) }} Bs</div>
                @else
                    <div class="arqueo-value arqueo-pending">Sin ingresar</div>
                @endif
            </div>
            <div class="arqueo-cell">
                <div class="arqueo-label">Diferencia</div>
                @if($cash->difference !== null)
                    @php $diffClass = $cash->difference == 0 ? 'arqueo-ok' : ($cash->difference > 0 ? 'arqueo-over' : 'arqueo-under'); @endphp
                    <div class="arqueo-value {{ $diffClass }}">
                        {{ $cash->difference >= 0 ? '+' : '' }}{{ number_format($cash->difference, 2) }} Bs
                    </div>
                @else
                    <div class="arqueo-value arqueo-pending">—</div>
                @endif
            </div>
        </div>
        <div class="arqueo-estado">
            @if($cash->real_total === null)
                Estado: <strong>Pendiente de cierre</strong>
            @elseif($cash->difference == 0)
                Estado: <strong style="color:#15803d">✓ Cuadra</strong>
            @elseif($cash->difference > 0)
                Estado: <strong style="color:#1d4ed8">↑ Sobrante</strong>
            @else
                Estado: <strong style="color:#dc2626">↓ Faltante</strong>
            @endif
        </div>
    </div>
    @endif

{{-- ════════════════════════════════════
     MODO RANGO
════════════════════════════════════ --}}
@else

    @php $cashByDate = \App\Models\CashRegister::whereBetween('date', [$start, $end])->get()->keyBy(fn($c) => $c->date->toDateString()); @endphp
    @php $grandCashSystem = 0; $grandCashReal = 0; $hasAnyReal = false; @endphp

    @foreach($records as $date => $dayRecords)
    @php
        $dayTotal = 0;
        foreach($dayRecords as $r) { $dayTotal += $r->total; $grandTotal += $r->total; }
        $dayCash = $cashByDate[$date] ?? null;
        if($dayCash && $dayCash->real_total !== null) {
            $grandCashReal += $dayCash->real_total;
            $hasAnyReal = true;
        }
        $grandCashSystem += $dayTotal;
    @endphp

    <div class="section-title">
        {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
        @if($dayCash)
            &nbsp;—&nbsp;
            @if($dayCash->real_total !== null)
                Arqueo: Sistema {{ number_format($dayCash->system_total,2) }} / Real {{ number_format($dayCash->real_total,2) }} / Dif {{ ($dayCash->difference >= 0 ? '+' : '') }}{{ number_format($dayCash->difference,2) }} Bs
            @else
                <span style="color:#9ca3af">Caja pendiente</span>
            @endif
        @endif
    </div>

    <table class="desktop-table">
        <thead>
            <tr>
                <th>Variante</th>
                <th>Vendido</th>
                <th>Total Bs</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dayRecords as $r)
            <tr>
                <td style="text-align:left">{{ $r->variant->name }}</td>
                <td>{{ $r->sold }}</td>
                <td>{{ number_format($r->total, 2) }} Bs</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2" style="text-align:right">Subtotal</td>
                <td>{{ number_format($dayTotal, 2) }} Bs</td>
            </tr>
        </tbody>
    </table>

    <div class="mobile-cards">
        @foreach($dayRecords as $r)
        <div class="card">
            <div class="card-title">{{ $r->variant->name }}</div>
            <div class="card-grid">
                <div class="card-stat">
                    <div class="label">Vendido</div>
                    <div class="value">{{ $r->sold }}</div>
                </div>
                <div class="card-stat">
                    <div class="label">Total</div>
                    <div class="value" style="color:#15803d">{{ number_format($r->total, 2) }}</div>
                </div>
            </div>
        </div>
        @endforeach
        <div class="day-subtotal">Subtotal: {{ number_format($dayTotal, 2) }} Bs</div>
    </div>

    @endforeach

    <div class="grand-total">TOTAL PERÍODO: {{ number_format($grandTotal, 2) }} Bs</div>

    {{-- Fix #9: Resumen de arqueo para el rango --}}
    @if($hasAnyReal)
    <div class="arqueo" style="margin-top:24px">
        <div class="arqueo-title">💰 Resumen de Caja del Período</div>
        <div class="arqueo-grid">
            <div class="arqueo-cell">
                <div class="arqueo-label">Total Sistema</div>
                <div class="arqueo-value arqueo-ok">{{ number_format($grandCashSystem, 2) }} Bs</div>
            </div>
            <div class="arqueo-cell">
                <div class="arqueo-label">Total Real</div>
                <div class="arqueo-value arqueo-ok">{{ number_format($grandCashReal, 2) }} Bs</div>
            </div>
            <div class="arqueo-cell">
                <div class="arqueo-label">Diferencia Acumulada</div>
                @php $totalDiff = $grandCashReal - $grandCashSystem; @endphp
                @php $diffClass = $totalDiff == 0 ? 'arqueo-ok' : ($totalDiff > 0 ? 'arqueo-over' : 'arqueo-under'); @endphp
                <div class="arqueo-value {{ $diffClass }}">
                    {{ $totalDiff >= 0 ? '+' : '' }}{{ number_format($totalDiff, 2) }} Bs
                </div>
            </div>
        </div>
    </div>
    @endif

@endif

</body>
</html>