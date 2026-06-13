@extends('layouts.app')

@section('title', 'Historial')

@section('content')

<div class="max-w-6xl mx-auto space-y-4">

    <!-- Fix #11: Filtros expandidos — fecha exacta, rango y variante -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4"
         x-data="{ mode: '{{ ($dateFrom || $dateTo) ? 'range' : 'day' }}' }">

        <p class="text-xs text-gray-500 font-medium mb-3">Filtros</p>

        <!-- Selector de modo -->
        <div class="flex gap-2 mb-4">
            <button @click="mode = 'day'"
                    :class="mode === 'day' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600'"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition">
                Día específico
            </button>
            <button @click="mode = 'range'"
                    :class="mode === 'range' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600'"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition">
                Rango de fechas
            </button>
        </div>

        <form method="GET" class="space-y-3">

            <!-- Fecha exacta -->
            <div x-show="mode === 'day'" class="flex flex-wrap gap-2 items-end">
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Fecha</label>
                    <input type="date" name="date" value="{{ $date }}"
                           class="border border-gray-300 p-2 rounded-lg text-sm">
                </div>
                <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition">
                    Filtrar
                </button>
            </div>

            <!-- Rango de fechas -->
            <div x-show="mode === 'range'" class="flex flex-wrap gap-2 items-end">
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Desde</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}"
                           class="border border-gray-300 p-2 rounded-lg text-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-400 mb-1">Hasta</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}"
                           class="border border-gray-300 p-2 rounded-lg text-sm">
                </div>

                <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition">
                    Filtrar
                </button>
            </div>

        </form>

        <!-- Resumen de resultados -->
        @if($records->total() > 0)
        <div class="mt-3 pt-3 border-t border-gray-100 flex flex-wrap gap-4 text-xs text-gray-500">
            <span>{{ $records->total() }} registro(s) encontrado(s)</span>
            @php
                $sumSold  = $records->sum(fn($r) => $r->sold);
                $sumTotal = $records->sum(fn($r) => $r->total);
            @endphp
            <span>· Total vendido: <strong class="text-gray-700">{{ $sumSold }}</strong> unidades</span>
            <span>· Total ingresos: <strong class="text-green-700">{{ number_format($sumTotal, 2) }} Bs</strong></span>
        </div>
        @endif
    </div>

    <!-- ══ TABLA (desktop) ══ -->
    <div class="hidden sm:block bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                <tr>
                    <th class="p-3 text-left">Fecha</th>
                    <th class="p-3 text-left">Variante</th>
                    <th class="p-3 text-center">Restante</th>
                    <th class="p-3 text-center">Ingreso</th>
                    <th class="p-3 text-center">Saldo</th>
                    <th class="p-3 text-center">Vendido</th>
                    <th class="p-3 text-center">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $r)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="p-3 text-gray-500">{{ $r->date->format('d/m/Y') }}</td>
                    <td class="p-3 font-medium">{{ $r->variant->name }}</td>
                    <td class="p-3 text-center">{{ $r->initial_quantity }}</td>
                    <td class="p-3 text-center">{{ $r->daily_input }}</td>
                    <td class="p-3 text-center">{{ $r->final_quantity }}</td>
                    <td class="p-3 text-center font-semibold">{{ $r->sold }}</td>
                    <td class="p-3 text-center font-bold text-green-700">{{ number_format($r->total, 2) }} Bs</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-8 text-center text-gray-400">Sin registros para los filtros seleccionados.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">
            {{ $records->links() }}
        </div>
    </div>

    <!-- ══ CARDS (mobile) ══ -->
    <div class="sm:hidden space-y-3">

        @forelse($records as $r)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 space-y-3">

            <div class="flex items-start justify-between">
                <div>
                    <p class="font-semibold text-gray-800">{{ $r->variant->name }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $r->date->format('d/m/Y') }}</p>
                </div>
                <span class="bg-green-100 text-green-700 font-bold text-sm px-3 py-1 rounded-full">
                    {{ number_format($r->total, 2) }} Bs
                </span>
            </div>

            <div class="grid grid-cols-4 gap-2 text-center">
                <div class="bg-gray-50 rounded-lg p-2">
                    <p class="text-xs text-gray-400 leading-tight">Restante</p>
                    <p class="font-bold text-gray-700 text-sm">{{ $r->initial_quantity }}</p>
                </div>
                <div class="bg-blue-50 rounded-lg p-2">
                    <p class="text-xs text-blue-400 leading-tight">Ingreso</p>
                    <p class="font-bold text-blue-700 text-sm">{{ $r->daily_input }}</p>
                </div>
                <div class="bg-yellow-50 rounded-lg p-2">
                    <p class="text-xs text-yellow-500 leading-tight">Saldo</p>
                    <p class="font-bold text-yellow-700 text-sm">{{ $r->final_quantity }}</p>
                </div>
                <div class="bg-purple-50 rounded-lg p-2">
                    <p class="text-xs text-purple-400 leading-tight">Vendido</p>
                    <p class="font-bold text-purple-700 text-sm">{{ $r->sold }}</p>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl p-8 text-center text-gray-400">
            Sin registros para los filtros seleccionados.
        </div>
        @endforelse

        <div class="pt-2 pb-2 px-1 overflow-x-auto">
            {{ $records->links() }}
        </div>

    </div>

</div>

@endsection