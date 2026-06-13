@extends('layouts.app')

@section('title', 'Caja')

@section('content')

<div x-data="cajaCrud()" class="max-w-5xl mx-auto space-y-5">

    <!-- ══ FILTRO FECHA ══ -->
    <form method="GET" class="flex gap-2 items-center">
        <input type="date" name="date" value="{{ $date }}"
               class="border border-gray-300 p-2 rounded-lg text-sm flex-1 sm:flex-none">
        <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm transition">
            Ver día
        </button>
    </form>

    <!-- ══ PANEL DEL DÍA ══ -->
    @if($cash)
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">

        <div class="flex items-center justify-between">
            <h2 class="font-bold text-gray-700 text-sm">
                Caja del {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
            </h2>
            <div class="flex items-center gap-2">
                {{-- Fix #10: badge de estado cerrado --}}
                @if($cash->is_closed)
                    <span class="text-xs bg-gray-200 text-gray-600 px-3 py-1 rounded-full font-medium">
                        🔒 Cerrada · {{ \Carbon\Carbon::parse($cash->closed_at)->format('d/m H:i') }}
                    </span>
                @elseif($cash->real_total !== null)
                    @if($cash->difference == 0)
                        <span class="text-xs bg-green-100 text-green-700 px-3 py-1 rounded-full font-medium">✓ Cuadra</span>
                    @elseif($cash->difference > 0)
                        <span class="text-xs bg-blue-100 text-blue-700 px-3 py-1 rounded-full font-medium">↑ Sobrante</span>
                    @else
                        <span class="text-xs bg-red-100 text-red-700 px-3 py-1 rounded-full font-medium">↓ Faltante</span>
                    @endif
                @else
                    <span class="text-xs bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full font-medium">Pendiente</span>
                @endif
            </div>
        </div>

        <!-- KPIs -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">

            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
                <p class="text-xs text-gray-500 mb-1">Total Sistema</p>
                <p class="text-2xl font-bold text-blue-700">{{ number_format($cash->system_total, 2) }} Bs</p>
                <p class="text-xs text-gray-400 mt-1">Calculado de registros</p>
            </div>

            <div class="bg-green-50 border border-green-100 rounded-xl p-4">
                <p class="text-xs text-gray-500 mb-1">Total Real</p>
                @if($cash->real_total !== null)
                    <p class="text-2xl font-bold text-green-700">{{ number_format($cash->real_total, 2) }} Bs</p>
                    <p class="text-xs text-gray-400 mt-1">Ingresado manualmente</p>
                @else
                    <p class="text-2xl font-bold text-gray-300">—</p>
                    <p class="text-xs text-gray-400 mt-1">Sin ingresar</p>
                @endif
            </div>

            <div class="{{ $cash->difference === null ? 'bg-gray-50 border-gray-100' : ($cash->difference >= 0 ? 'bg-emerald-50 border-emerald-100' : 'bg-red-50 border-red-100') }} border rounded-xl p-4">
                <p class="text-xs text-gray-500 mb-1">Diferencia</p>
                @if($cash->difference !== null)
                    <p class="text-2xl font-bold {{ $cash->difference >= 0 ? 'text-emerald-700' : 'text-red-700' }}">
                        {{ $cash->difference >= 0 ? '+' : '' }}{{ number_format($cash->difference, 2) }} Bs
                    </p>
                    <p class="text-xs text-gray-400 mt-1">Real − Sistema</p>
                @else
                    <p class="text-2xl font-bold text-gray-300">—</p>
                    <p class="text-xs text-gray-400 mt-1">Pendiente</p>
                @endif
            </div>

        </div>

        {{-- Fix #10: si está cerrada, mostrar escudo; si no, mostrar inputs --}}
        @if($cash->is_closed)
        <div class="border-t border-gray-100 pt-4">
            <div class="bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm text-gray-500 flex items-center gap-2">
                🔒 Esta caja fue cerrada el {{ \Carbon\Carbon::parse($cash->closed_at)->format('d/m/Y \a \l\a\s H:i') }}
                @if($cash->closer)
                    por <strong class="ml-1">{{ $cash->closer->name }}</strong>.
                @endif
                No puede modificarse.
            </div>
        </div>
        @else
        <div class="border-t border-gray-100 pt-4 space-y-3">
            <p class="text-xs text-gray-500 font-medium">Ingresar total real contado</p>
            <div class="flex gap-2 items-center">
                <input type="number" x-model="realTotal" step="0.01" min="0"
                       placeholder="{{ $cash->real_total !== null ? number_format($cash->real_total, 2) : '0.00' }}"
                       class="border border-gray-300 p-2.5 rounded-lg text-sm w-40 text-right">
                <span class="text-sm text-gray-500">Bs</span>
                <button @click="saveCash('{{ $date }}')"
                        :disabled="realTotal === ''"
                        :class="realTotal !== '' ? 'bg-green-600 hover:bg-green-700' : 'bg-gray-200 cursor-not-allowed text-gray-400'"
                        class="px-4 py-2.5 rounded-lg text-sm font-medium text-white transition">
                    Guardar
                </button>
            </div>

            {{-- Fix #10: botón cerrar caja (solo cuando ya tiene real_total) --}}
            @if($cash->real_total !== null)
            <div class="flex items-center gap-3 pt-1">
                <button @click="closeCash('{{ $date }}')"
                        class="flex items-center gap-1.5 bg-gray-700 hover:bg-gray-800 text-white
                               text-xs font-medium px-3 py-2 rounded-lg transition">
                    🔒 Cerrar caja (no editable)
                </button>
                <p class="text-xs text-gray-400">Una vez cerrada, no podrá modificarse.</p>
            </div>
            @endif
        </div>
        @endif

        <!-- Desglose por variante -->
        @if($byVariant->count() > 0)
        <div class="border-t border-gray-100 pt-4">
            <p class="text-xs text-gray-500 font-medium mb-3">Desglose del día</p>

            <div class="hidden sm:block">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-xs text-gray-400 uppercase border-b">
                            <th class="text-left pb-2">Variante</th>
                            <th class="text-center pb-2">Vendido</th>
                            <th class="text-right pb-2">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($byVariant as $v)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="py-2 font-medium text-gray-800">{{ $v['name'] }}</td>
                            <td class="py-2 text-center text-gray-500">{{ $v['sold'] }}</td>
                            <td class="py-2 text-right font-semibold text-green-700">{{ number_format($v['total'], 2) }} Bs</td>
                        </tr>
                        @endforeach
                        <tr class="bg-gray-50">
                            <td class="py-2 font-bold text-gray-700" colspan="2">Total</td>
                            <td class="py-2 text-right font-bold text-blue-700">{{ number_format($cash->system_total, 2) }} Bs</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="sm:hidden space-y-2">
                @foreach($byVariant as $v)
                <div class="flex items-center justify-between bg-gray-50 rounded-lg px-3 py-2">
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $v['name'] }}</p>
                        <p class="text-xs text-gray-400">{{ $v['sold'] }} vendidos</p>
                    </div>
                    <p class="font-bold text-green-700 text-sm">{{ number_format($v['total'], 2) }} Bs</p>
                </div>
                @endforeach
                <div class="flex items-center justify-between bg-blue-50 rounded-lg px-3 py-2">
                    <p class="text-sm font-bold text-gray-700">Total</p>
                    <p class="font-bold text-blue-700 text-sm">{{ number_format($cash->system_total, 2) }} Bs</p>
                </div>
            </div>

        </div>
        @else
        <div class="border-t border-gray-100 pt-4 text-center text-gray-400 text-sm py-4">
            No hay registros de ventas para este día.
        </div>
        @endif

    </div>

    @else
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center text-gray-400">
        <p class="text-3xl mb-2">💰</p>
        <p class="font-medium text-gray-500">No hay caja registrada para este día</p>
        <p class="text-xs mt-1">La caja se crea automáticamente al guardar un registro diario.</p>
    </div>
    @endif

    <!-- ══ HISTORIAL DE CAJAS ══ -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <h2 class="font-bold text-gray-700 text-sm mb-3">Historial de cierres</h2>

        <div class="hidden sm:block">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-xs text-gray-400 uppercase">
                        <th class="text-left pb-2">Fecha</th>
                        <th class="pb-2 text-right">Sistema</th>
                        <th class="pb-2 text-right">Real</th>
                        <th class="pb-2 text-right">Diferencia</th>
                        <th class="pb-2 text-center">Estado</th>
                        <th class="pb-2"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registers as $r)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-2 text-gray-600">{{ \Carbon\Carbon::parse($r->date)->format('d/m/Y') }}</td>
                        <td class="py-2 text-right font-medium">{{ number_format($r->system_total, 2) }} Bs</td>
                        <td class="py-2 text-right">
                            @if($r->real_total !== null)
                                {{ number_format($r->real_total, 2) }} Bs
                            @else
                                <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="py-2 text-right font-semibold">
                            @if($r->difference !== null)
                                <span class="{{ $r->difference >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                    {{ $r->difference >= 0 ? '+' : '' }}{{ number_format($r->difference, 2) }} Bs
                                </span>
                            @else
                                <span class="text-gray-300">—</span>
                            @endif
                        </td>
                        <td class="py-2 text-center">
                            @if($r->is_closed)
                                <span class="text-xs bg-gray-200 text-gray-600 px-2 py-0.5 rounded-full">🔒 Cerrada</span>
                            @elseif($r->real_total === null)
                                <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full">Pendiente</span>
                            @elseif($r->difference == 0)
                                <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Cuadra</span>
                            @elseif($r->difference > 0)
                                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">Sobrante</span>
                            @else
                                <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full">Faltante</span>
                            @endif
                        </td>
                        <td class="py-2 text-right">
                            <a href="{{ route('cash.index', ['date' => $r->date->toDateString()]) }}"
                               class="text-blue-500 hover:text-blue-700 text-xs transition">Ver →</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-gray-400 text-sm">Sin registros de caja</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="sm:hidden space-y-2">
            @forelse($registers as $r)
            <a href="{{ route('cash.index', ['date' => $r->date->toDateString()]) }}"
               class="block bg-gray-50 rounded-xl px-4 py-3 hover:bg-gray-100 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">{{ \Carbon\Carbon::parse($r->date)->format('d/m/Y') }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">Sistema: {{ number_format($r->system_total, 2) }} Bs</p>
                    </div>
                    <div class="text-right">
                        @if($r->is_closed)
                            <span class="text-xs bg-gray-200 text-gray-600 px-2 py-0.5 rounded-full">🔒 Cerrada</span>
                        @elseif($r->real_total === null)
                            <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full">Pendiente</span>
                        @elseif($r->difference == 0)
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Cuadra</span>
                        @elseif($r->difference > 0)
                            <span class="text-xs bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">+{{ number_format($r->difference, 2) }} Bs</span>
                        @else
                            <span class="text-xs bg-red-100 text-red-700 px-2 py-0.5 rounded-full">{{ number_format($r->difference, 2) }} Bs</span>
                        @endif
                    </div>
                </div>
            </a>
            @empty
            <div class="text-center text-gray-400 text-sm py-6">Sin registros de caja</div>
            @endforelse
        </div>

        @if($registers->hasPages())
        <div class="pt-4 pb-1 overflow-x-auto">
            {{ $registers->links() }}
        </div>
        @endif

    </div>

</div>

<script>
function cajaCrud() {
    return {
        realTotal: '',

        async saveCash(date) {
            if (this.realTotal === '' || this.realTotal < 0) {
                toastr.error('Ingresa un monto válido');
                return;
            }
            const res = await fetch(`/cash/${date}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ real_total: parseFloat(this.realTotal) })
            });
            const data = await res.json();
            if (!res.ok) {
                toastr.error(data.message || 'Error al guardar');
                return;
            }
            const diff = data.difference;
            if (diff === 0) {
                toastr.success('¡Caja cuadra! Diferencia: 0.00 Bs');
            } else if (diff > 0) {
                toastr.info(`Sobrante: +${parseFloat(diff).toFixed(2)} Bs`);
            } else {
                toastr.warning(`Faltante: ${parseFloat(diff).toFixed(2)} Bs`);
            }
            setTimeout(() => location.reload(), 1200);
        },

        // Fix #10: cerrar caja
        async closeCash(date) {
            if (!confirm('¿Cerrar la caja? Ya no podrás modificarla.')) return;
            const res = await fetch(`/cash/${date}/close`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            if (!res.ok) {
                toastr.error(data.message || 'Error al cerrar');
                return;
            }
            toastr.success('Caja cerrada correctamente');
            setTimeout(() => location.reload(), 1000);
        }
    }
}
</script>

@endsection