@extends('layouts.app')

@section('title','Productos')

@section('content')

<div x-data="productCrud()"
     x-init="$nextTick(() => feather.replace())"
     class="max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold text-gray-800">Productos</h1>
        <button @click="openCreate()"
                class="flex items-center gap-1 bg-blue-600 hover:bg-blue-700
                       text-white px-4 py-2 rounded-lg text-sm transition">
            <i data-feather="plus" class="w-4 h-4"></i>
            Nuevo
        </button>
    </div>

    <!-- ══ TABLA desktop ══ -->
    <div class="hidden sm:block bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                <tr>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-center">Precio (Bs)</th>
                    <th class="p-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="p-3 font-medium">{{ $p->name }}</td>
                    <td class="p-3 text-center">{{ number_format($p->unit_price, 2) }} Bs</td>
                    <td class="p-3 flex justify-end gap-3">
                        <button @click="openEdit({{ $p }})"
                                class="text-blue-600 hover:text-blue-800 transition">
                            <i data-feather="edit" class="w-4 h-4"></i>
                        </button>
                        <button @click="deleteItem({{ $p->id }})"
                                class="text-red-500 hover:text-red-700 transition">
                            <i data-feather="trash-2" class="w-4 h-4"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="p-8 text-center text-gray-400 text-sm">
                        <p>Sin productos registrados</p>
                        <p class="text-xs mt-1">Haz clic en "Nuevo" para agregar uno.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ══ CARDS mobile ══ -->
    <div class="sm:hidden space-y-2">
        @forelse($products as $p)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 px-4 py-3
                    flex items-center justify-between">
            <div>
                <p class="font-semibold text-gray-800">{{ $p->name }}</p>
                <p class="text-sm text-green-700 font-bold mt-0.5">{{ number_format($p->unit_price, 2) }} Bs</p>
            </div>
            <div class="flex gap-4">
                <button @click="openEdit({{ $p }})"
                        class="text-blue-500 hover:text-blue-700 transition p-1">
                    <i data-feather="edit" class="w-5 h-5"></i>
                </button>
                <button @click="deleteItem({{ $p->id }})"
                        class="text-red-400 hover:text-red-600 transition p-1">
                    <i data-feather="trash-2" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 px-4 py-8 text-center text-gray-400 text-sm">
            <p>Sin productos registrados</p>
            <p class="text-xs mt-1">Haz clic en &quot;Nuevo&quot; para agregar uno.</p>
        </div>
        @endforelse
    </div>

    <!-- ══ MODAL ══ -->
    <div x-show="modal" x-transition
         x-init="$watch('modal', val => { if(val) $nextTick(() => feather.replace()) })"
         class="fixed inset-0 bg-black bg-opacity-50 flex items-end sm:items-center justify-center z-50 p-4">

        <!-- En mobile sube desde abajo como sheet -->
        <div class="bg-white w-full sm:w-96 p-6 rounded-t-2xl sm:rounded-xl">

            <h2 class="text-lg font-bold mb-4"
                x-text="editMode ? 'Editar Producto' : 'Nuevo Producto'"></h2>

            <label class="block text-xs text-gray-500 mb-1">Nombre</label>
            <input x-model="form.name" placeholder="Nombre del producto"
                   :class="form.name.length > 0 && form.name.trim().length < 3
                       ? 'border-red-400' : 'border-gray-300'"
                   class="w-full border p-2.5 rounded-lg mb-1 text-sm">
            <p x-show="form.name.length > 0 && form.name.trim().length < 3"
               class="text-red-500 text-xs mb-2">Mínimo 3 caracteres</p>

            <label class="block text-xs text-gray-500 mb-1 mt-2">Precio (Bs)</label>
            <input x-model="form.unit_price" type="number" placeholder="0.00"
                   min="0" step="0.01"
                   :class="form.unit_price === '' || form.unit_price < 0
                       ? 'border-red-400' : 'border-gray-300'"
                   class="w-full border p-2.5 rounded-lg mb-1 text-sm">
            <p x-show="form.unit_price === ''"
               class="text-red-500 text-xs mb-1">Precio requerido</p>
            <p x-show="form.unit_price !== '' && form.unit_price < 0"
               class="text-red-500 text-xs mb-1">Debe ser mayor que 0</p>

            <div class="flex gap-2 mt-4">
                <button @click="modal = false"
                        class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium">
                    Cancelar
                </button>
                <button @click="save()"
                        :disabled="!isValid"
                        :class="isValid ? 'bg-green-600 hover:bg-green-700' : 'bg-gray-300 cursor-not-allowed'"
                        class="flex-1 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition">
                    Guardar
                </button>
            </div>

        </div>
    </div>

</div>

<script>
function productCrud() {
    return {
        modal: false,
        editMode: false,
        currentId: null,
        form: { name: '', unit_price: '' },

        get isValid() {
            return this.form.name.trim().length >= 3 &&
                   this.form.unit_price !== '' &&
                   parseFloat(this.form.unit_price) >= 0;
        },

        openCreate() {
            this.modal = true;
            this.editMode = false;
            this.form = { name: '', unit_price: '' };
        },

        openEdit(product) {
            this.modal = true;
            this.editMode = true;
            this.currentId = product.id;
            this.form = { name: product.name, unit_price: product.unit_price };
        },

        async save() {
            const url    = this.editMode ? `/products/${this.currentId}` : `/products`;
            const method = this.editMode ? 'PUT' : 'POST';
            const res = await fetch(url, {
                method,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify(this.form)
            });
            const data = await res.json();
            if (!res.ok) { toastr.error(data.message || 'Error al guardar'); return; }
            toastr.success(this.editMode ? 'Producto actualizado' : 'Producto creado');
            setTimeout(() => location.reload(), 800);
        },

        async deleteItem(id) {
            if (!confirm('¿Eliminar este producto?')) return;
            const res  = await fetch(`/products/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            const data = await res.json();
            if (!res.ok) { toastr.error(data.message || 'Error al eliminar'); return; }
            toastr.success('Producto eliminado');
            setTimeout(() => location.reload(), 800);
        }
    }
}
</script>

@endsection