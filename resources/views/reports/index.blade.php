@extends('layouts.app')

@section('title', 'Generar Reporte')

@section('content')

<div class="max-w-lg mx-auto" x-data="{ mode: 'day', loading: false }">

    <!-- SELECTOR MODO -->
    <div class="flex gap-2 mb-5">
        <button @click="mode = 'day'"
                :class="mode === 'day' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-gray-600 border border-gray-200'"
                class="flex-1 py-2.5 rounded-xl text-sm font-medium transition">
            📅 Día específico
        </button>
        <button @click="mode = 'range'"
                :class="mode === 'range' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-gray-600 border border-gray-200'"
                class="flex-1 py-2.5 rounded-xl text-sm font-medium transition">
            📆 Rango de fechas
        </button>
    </div>

    <!-- Un solo form con mode reactivo (evita envío del form oculto incorrecto) -->
    <form action="{{ route('report') }}" method="GET" target="_blank"
          @submit="loading = true; setTimeout(() => loading = false, 4000)"
          class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 space-y-4">

        <input type="hidden" name="mode" :value="mode">

        <!-- Campo fecha (solo modo día) -->
        <div x-show="mode === 'day'">
            <label class="block text-xs text-gray-500 mb-1">Fecha</label>
            <input type="date" name="date" value="{{ now()->toDateString() }}"
                   class="w-full border border-gray-300 p-2.5 rounded-lg text-sm">
        </div>

        <!-- Campos rango (solo modo rango) -->
        <div x-show="mode === 'range'" class="space-y-4">
            <div>
                <label class="block text-xs text-gray-500 mb-1">Desde</label>
                <input type="date" name="start" value="{{ now()->startOfWeek()->toDateString() }}"
                       class="w-full border border-gray-300 p-2.5 rounded-lg text-sm">
            </div>
            <div>
                <label class="block text-xs text-gray-500 mb-1">Hasta</label>
                <input type="date" name="end" value="{{ now()->toDateString() }}"
                       class="w-full border border-gray-300 p-2.5 rounded-lg text-sm">
            </div>
        </div>

        <button :disabled="loading"
                :class="loading ? 'bg-red-400 cursor-not-allowed' : 'bg-red-600 hover:bg-red-700'"
                class="w-full flex items-center justify-center gap-2
                       text-white py-3 rounded-xl font-medium text-sm transition">
            <template x-if="!loading">
                <i data-feather="download" class="w-4 h-4"></i>
            </template>
            <span x-text="loading ? 'Generando PDF...' : 'Descargar PDF'"></span>
        </button>
    </form>

</div>

@endsection