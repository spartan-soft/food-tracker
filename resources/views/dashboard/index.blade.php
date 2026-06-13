@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="max-w-6xl mx-auto space-y-5">

    <!-- ══ ACCESOS RÁPIDOS ══ -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">

        <a href="{{ route('dashboard.days') }}"
           class="flex items-center gap-3 bg-white border border-gray-200 px-4 py-3
                  rounded-xl shadow-sm hover:shadow-md hover:bg-gray-50 transition text-sm">
            <span class="text-2xl">📈</span>
            <span class="font-medium text-gray-700">Ventas por días</span>
        </a>

        <a href="{{ route('report.create') }}"
           class="flex items-center gap-3 bg-white border border-gray-200 px-4 py-3
                  rounded-xl shadow-sm hover:shadow-md hover:bg-gray-50 transition text-sm">
            <span class="text-2xl">📄</span>
            <span class="font-medium text-gray-700">Descargar reporte PDF</span>
        </a>

        <a href="{{ route('daily.history') }}"
           class="flex items-center gap-3 bg-white border border-gray-200 px-4 py-3
                  rounded-xl shadow-sm hover:shadow-md hover:bg-gray-50 transition text-sm">
            <span class="text-2xl">🕐</span>
            <span class="font-medium text-gray-700">Ver historial</span>
        </a>

        <a href="{{ route('cash.index') }}"
           class="flex items-center gap-3 bg-white border border-gray-200 px-4 py-3
                  rounded-xl shadow-sm hover:shadow-md hover:bg-gray-50 transition text-sm">
            <span class="text-2xl">💰</span>
            <span class="font-medium text-gray-700">Arqueo de caja</span>
        </a>

    </div>

    <!-- ══ FILTRO FECHA ══ -->
    <form method="GET" class="flex gap-2 items-center">
        <input type="date" name="date" value="{{ $date }}"
               class="border border-gray-300 p-2 rounded-lg text-sm flex-1 sm:flex-none">
        <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition">
            Filtrar
        </button>
    </form>

    <!-- ══ SEMANAS (Fix #12: relativas a la fecha filtrada) ══ -->
    <div class="grid grid-cols-2 gap-3">

        <div class="bg-green-50 border border-green-200 p-4 rounded-xl shadow-sm">
            <p class="text-xs text-gray-500 mb-1">
                Semana del {{ \Carbon\Carbon::parse($weekNow)->format('d/m') }}
                @if($date !== now()->toDateString())
                    <span class="ml-1 text-gray-400">(semana del día filtrado)</span>
                @endif
            </p>
            <h2 class="text-xl sm:text-2xl font-bold text-green-600">{{ number_format($currentWeek, 2) }} Bs</h2>
        </div>

        <div class="bg-blue-50 border border-blue-200 p-4 rounded-xl shadow-sm">
            <p class="text-xs text-gray-500 mb-1">
                Semana del {{ \Carbon\Carbon::parse($weekLast)->format('d/m') }}
                <span class="text-gray-400">(anterior)</span>
            </p>
            <h2 class="text-xl sm:text-2xl font-bold text-blue-600">{{ number_format($lastWeek, 2) }} Bs</h2>
        </div>

    </div>

    <!-- ══ KPI CARDS ══ -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Total Vendido</p>
            <h2 class="text-2xl font-bold text-gray-800">{{ $totalSold }}</h2>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Total Ingresos</p>
            <h2 class="text-2xl font-bold text-gray-800">{{ number_format($totalMoney, 2) }} Bs</h2>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Más Vendido</p>
            @if($topVariant)
                <h2 class="text-xl font-bold text-gray-800 truncate">{{ $topVariant['name'] }}</h2>
                <p class="text-xs text-gray-400 mt-0.5">{{ $topVariant['sold'] }} vendidos</p>
            @else
                <h2 class="text-gray-400 text-lg">Sin datos</h2>
            @endif
        </div>

    </div>

    <!-- ══ GRÁFICO ══ -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <h2 class="font-bold text-gray-700 mb-3 text-sm">Ventas por variante</h2>
        <div style="position: relative; height: 280px;">
            <canvas id="salesChart"></canvas>
        </div>
    </div>

    <!-- ══ TABLA DESKTOP / CARDS MOBILE ══ -->

    <!-- Desktop -->
    <div class="hidden sm:block bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <h2 class="font-bold text-gray-700 mb-3 text-sm">Detalle por variante</h2>
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b text-gray-500 text-xs uppercase">
                    <th class="text-left pb-2">Variante</th>
                    <th class="pb-2">Vendido</th>
                    <th class="pb-2">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($byVariant as $v)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="py-2 font-medium">{{ $v['name'] }}</td>
                    <td class="py-2 text-center text-gray-600">{{ $v['sold'] }}</td>
                    <td class="py-2 text-center font-semibold text-green-700">{{ number_format($v['total'], 2) }} Bs</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Mobile: lista de items -->
    <div class="sm:hidden space-y-2">
        <h2 class="font-bold text-gray-700 text-sm px-1">Detalle por variante</h2>
        @foreach($byVariant as $v)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 px-4 py-3
                    flex items-center justify-between">
            <span class="font-medium text-gray-800 text-sm">{{ $v['name'] }}</span>
            <div class="text-right">
                <p class="text-xs text-gray-400">{{ $v['sold'] }} vendidos</p>
                <p class="font-bold text-green-700 text-sm">{{ number_format($v['total'], 2) }} Bs</p>
            </div>
        </div>
        @endforeach
    </div>

</div>

<script>
const ctx = document.getElementById('salesChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($labels),
        datasets: [{
            label: 'Vendido',
            data: @json($data),
            backgroundColor: 'rgba(59,130,246,0.6)',
            borderColor: 'rgba(59,130,246,1)',
            borderWidth: 1,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { font: { size: 11 } } },
            x: { ticks: { font: { size: 11 } } }
        }
    }
});
</script>

@endsection