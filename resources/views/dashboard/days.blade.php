@extends('layouts.app')

@section('title', 'Ventas por Días')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="max-w-5xl mx-auto space-y-5">

    <!-- FILTRO -->
    <form method="GET"
          class="bg-white rounded-xl shadow-sm border border-gray-100 p-4
                 flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">

        <div class="flex-1">
            <label class="block text-xs text-gray-500 mb-1">Desde</label>
            <input type="date" name="start" value="{{ $start }}"
                   class="w-full border border-gray-300 p-2.5 rounded-lg text-sm">
        </div>

        <div class="flex-1">
            <label class="block text-xs text-gray-500 mb-1">Hasta</label>
            <input type="date" name="end" value="{{ $end }}"
                   class="w-full border border-gray-300 p-2.5 rounded-lg text-sm">
        </div>

        <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5
                       rounded-lg text-sm font-medium transition">
            Filtrar
        </button>
    </form>

    <!-- GRÁFICO -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
        <h2 class="font-bold text-gray-700 text-sm mb-3">Ingresos diarios (Bs)</h2>
        <div style="position: relative; height: 320px;">
            <canvas id="daysChart"></canvas>
        </div>
    </div>

</div>

<script>
new Chart(document.getElementById('daysChart'), {
    type: 'line',
    data: {
        labels: @json($labels),
        datasets: [{
            label: 'Ingresos Bs',
            data: @json($data),
            tension: 0.4,
            fill: true,
            backgroundColor: 'rgba(59,130,246,0.1)',
            borderColor: 'rgba(59,130,246,0.9)',
            pointBackgroundColor: 'rgba(59,130,246,1)',
            pointRadius: 4,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true, ticks: { font: { size: 11 } } },
            x: { ticks: { font: { size: 11 } } }
        }
    }
});
</script>

@endsection