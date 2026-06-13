@extends('layouts.app')

@section('title','Registro Diario')

@section('content')

<div x-data="dailyCrud()"
     x-init="$nextTick(() => { feather.replace(); loadForDate(); })"
     class="max-w-5xl mx-auto">

    <!-- HEADER ROW: fecha + total -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <input type="date" x-model="date"
               @change="loadForDate()"
               class="border border-gray-300 p-2 rounded-lg text-sm w-full sm:w-auto">

        <div class="bg-green-50 border border-green-200 px-4 py-2 rounded-lg text-right">
            <p class="text-xs text-gray-500">Total del día</p>
            <p class="text-lg font-bold text-green-600">
                <span x-text="totalMoney"></span> Bs
            </p>
        </div>
    </div>

    <!-- Fix #7: Banner "ya guardado hoy" -->
    <div x-show="alreadySaved"
         x-transition
         class="mb-4 bg-green-50 border border-green-300 text-green-800 text-sm
                rounded-lg px-4 py-3 flex flex-col sm:flex-row sm:items-center
                justify-between gap-2">
        <div class="flex items-center gap-2">
            <i data-feather="check-circle" class="w-4 h-4 text-green-600"></i>
            <span>
                ✅ Ya existe un registro guardado para esta fecha.
                Los datos se han cargado — puedes corregirlos y volver a guardar.
            </span>
        </div>
        {{-- Fix #8: link directo a caja --}}
        <a href="/cash" class="shrink-0 bg-green-600 hover:bg-green-700 text-white
                               text-xs font-medium px-3 py-1.5 rounded-lg transition">
            Ir a Caja →
        </a>
    </div>

    <!-- ══════════════════════════════════════
         VISTA DESKTOP: tabla clásica
    ═══════════════════════════════════════ -->
    <div class="hidden sm:block bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wide">
                <tr>
                    <th class="p-3 text-left">Variante</th>
                    <th class="p-3 text-center">Restante</th>
                    <th class="p-3 text-center">Ingreso</th>
                    <th class="p-3 text-center">Saldo</th>
                    <th class="p-3 text-center">Vendido</th>
                    <th class="p-3 text-center">Total Bs</th>
                </tr>
            </thead>

            <tbody>
                <template x-for="(item, index) in items" :key="index">
                    <tr class="border-b hover:bg-gray-50 transition">

                        <td class="p-2">
                            <select x-model="item.variant_id"
                                    @change="loadInitial(item)"
                                    class="border border-gray-300 p-1.5 rounded-lg w-full text-sm">
                                <option value="">Seleccionar</option>
                                <template x-for="variant in availableVariants(item)" :key="variant.id">
                                    <option :value="variant.id" x-text="variant.name"></option>
                                </template>
                            </select>
                        </td>

                        <td class="p-2 text-center font-medium" x-text="item.initial"></td>

                        <td class="p-2">
                            <input type="number" x-model="item.daily_input"
                                   @input="normalize(item)" min="0" step="1"
                                   class="border border-gray-300 p-1.5 rounded-lg w-20 text-center text-sm">
                        </td>

                        <td class="p-2">
                            <input type="number" x-model="item.final_quantity"
                                   @input="normalize(item)" min="0" step="1"
                                   class="border border-gray-300 p-1.5 rounded-lg w-20 text-center text-sm">
                        </td>

                        <td class="p-2 text-center">
                            <span class="font-semibold" x-text="sold(item)"></span>
                            <p x-show="!isRowValid(item)"
                               class="text-red-500 text-xs leading-tight">Stock inválido</p>
                        </td>

                        <td class="p-2 text-center font-semibold text-green-700"
                            x-text="rowTotal(item) + ' Bs'"></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>

    <!-- ══════════════════════════════════════
         VISTA MOBILE: cards por fila
    ═══════════════════════════════════════ -->
    <div class="sm:hidden space-y-3">
        <template x-for="(item, index) in items" :key="index" x-effect="$nextTick(() => feather.replace())">

            <div class="bg-white rounded-xl shadow p-4 space-y-3"
                 :class="!isRowValid(item) ? 'border border-red-300' : 'border border-transparent'">

                <select x-model="item.variant_id"
                        @change="loadInitial(item)"
                        class="w-full border border-gray-300 p-2 rounded-lg text-sm">
                    <option value="">— Seleccionar variante —</option>
                    <template x-for="variant in availableVariants(item)" :key="variant.id">
                        <option :value="variant.id" x-text="variant.name"></option>
                    </template>
                </select>

                <div class="grid grid-cols-2 gap-3">

                    <div class="bg-gray-50 rounded-lg p-2 text-center">
                        <p class="text-xs text-gray-400 mb-0.5">Restante</p>
                        <p class="font-bold text-gray-700" x-text="item.initial"></p>
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 mb-1">Ingreso</p>
                        <input type="number" x-model="item.daily_input"
                               @input="normalize(item)" min="0" step="1"
                               class="w-full border border-gray-300 rounded-lg p-2 text-center text-sm">
                    </div>

                    <div>
                        <p class="text-xs text-gray-500 mb-1">Saldo final</p>
                        <input type="number" x-model="item.final_quantity"
                               @input="normalize(item)" min="0" step="1"
                               :class="!isRowValid(item) ? 'border-red-400' : 'border-gray-300'"
                               class="w-full border rounded-lg p-2 text-center text-sm">
                    </div>

                    <div class="bg-blue-50 rounded-lg p-2 text-center">
                        <p class="text-xs text-blue-400 mb-0.5">Vendido</p>
                        <p class="font-bold text-blue-700" x-text="sold(item)"></p>
                    </div>

                </div>

                <div class="flex items-center justify-between">
                    <p x-show="!isRowValid(item)"
                       class="text-red-500 text-xs">⚠ Stock inválido</p>
                    <div class="flex items-center gap-2 ml-auto">
                        <button @click="removeRow(index)"
                                x-show="items.length > 1"
                                class="text-red-400 hover:text-red-600 transition p-1 rounded-lg">
                            <i data-feather="trash-2" class="w-4 h-4"></i>
                        </button>
                        <div class="bg-green-100 text-green-700 font-bold
                                    text-sm px-3 py-1 rounded-full"
                             x-text="rowTotal(item) + ' Bs'">
                        </div>
                    </div>
                </div>

            </div>
        </template>
    </div>

    <!-- ACTIONS -->
    <div class="mt-4 flex flex-wrap gap-2">

        <button @click="addRow()"
                class="flex items-center gap-1 bg-blue-500 hover:bg-blue-600
                       text-white px-4 py-2 rounded-lg text-sm transition">
            <i data-feather="plus" class="w-4 h-4"></i>
            Añadir fila
        </button>

        <button @click="removeLastRow()"
                :disabled="items.length === 1"
                class="flex items-center gap-1 bg-red-500 hover:bg-red-600
                       text-white px-4 py-2 rounded-lg text-sm transition
                       disabled:opacity-40 disabled:cursor-not-allowed">
            <i data-feather="minus" class="w-4 h-4"></i>
            Remover última
        </button>

        <button @click="save()"
                :disabled="!isValid"
                :class="isValid
                    ? 'bg-green-600 hover:bg-green-700'
                    : 'bg-gray-300 cursor-not-allowed'"
                class="flex items-center gap-1 text-white px-4 py-2
                       rounded-lg text-sm transition ml-auto">
            <i data-feather="save" class="w-4 h-4"></i>
            <span x-text="alreadySaved ? 'Actualizar' : 'Guardar'"></span>
        </button>

    </div>

</div>

<script>
function dailyCrud() {
    return {
        date: new Date().toISOString().slice(0,10),
        allVariants: @json($variants),
        items: [
            { variant_id:'', initial:0, daily_input:0, final_quantity:0 }
        ],
        alreadySaved: false,

        addRow() {
            this.items.push({ variant_id:'', initial:0, daily_input:0, final_quantity:0 });
            this.$nextTick(() => feather.replace());
        },

        removeLastRow() {
            if (this.items.length > 1) this.items.pop();
        },

        removeRow(index) {
            if (this.items.length > 1) this.items.splice(index, 1);
        },

        rowTotal(item) {
            if (!item.variant_id) return 0;
            const variant = this.allVariants.find(v => v.id == item.variant_id);
            if (!variant) return 0;
            return this.sold(item) * variant.product.unit_price;
        },

        get totalMoney() {
            return this.items.reduce((sum, item) => sum + this.rowTotal(item), 0).toFixed(2);
        },

        availableVariants(currentItem) {
            return this.allVariants.filter(v =>
                !this.items.some(item => item.variant_id == v.id && item !== currentItem)
            );
        },

        isRowValid(item) {
            const available = item.initial + Number(item.daily_input);
            return Number(item.final_quantity) <= available;
        },

        normalize(item) {
            item.daily_input    = parseInt(item.daily_input)    || 0;
            item.final_quantity = parseInt(item.final_quantity) || 0;
        },

        sold(item) {
            return (item.initial + Number(item.daily_input)) - Number(item.final_quantity);
        },

        get isValid() {
            return this.items.every(item => {
                const available = item.initial + Number(item.daily_input);
                return item.variant_id && Number(item.final_quantity) <= available;
            });
        },

        async loadInitial(item) {
            if (!item.variant_id) return;
            const res  = await fetch(`/variants/${item.variant_id}/stock?date=${this.date}`);
            const data = await res.json();
            item.initial = data.initial;
        },

        // Fix #3 + #6 + #7: carga los registros ya guardados para la fecha seleccionada
        async loadForDate() {
            const res  = await fetch(`/daily/for-date?date=${this.date}`);
            const data = await res.json();

            if (data.records && data.records.length > 0) {
                this.alreadySaved = true;
                this.items = data.records.map(r => ({
                    variant_id:     r.variant_id,
                    initial:        r.initial,
                    daily_input:    r.daily_input,
                    final_quantity: r.final_quantity,
                }));
            } else {
                this.alreadySaved = false;
                // Si no hay registros, limpiar y cargar stock inicial para las filas actuales
                this.items = [{ variant_id:'', initial:0, daily_input:0, final_quantity:0 }];
            }

            this.$nextTick(() => feather.replace());
        },

        async save() {
            const res = await fetch('/daily', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ date: this.date, items: this.items })
            });
            const data = await res.json();
            if (!res.ok) {
                const msgs = {
                    'Duplicate variant detected': 'Hay variantes duplicadas en el formulario',
                    'Invalid stock': 'El saldo final supera el stock disponible',
                    'Invalid stock calculation': 'Error en el cálculo de stock',
                };
                toastr.error(msgs[data.message] || data.message);
                return;
            }
            toastr.success(this.alreadySaved ? 'Registro actualizado correctamente' : 'Guardado correctamente');
            // Fix #8: ofrecer ir a caja después de guardar
            this.alreadySaved = true;
        }
    }
}
</script>

@endsection