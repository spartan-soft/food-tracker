@extends('layouts.app')

@section('title','Variantes')

@section('content')

<div x-data="variantCrud()"
     x-init="$nextTick(() => feather.replace())"
     class="max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold text-gray-800">Variantes</h1>
        <button
            @click="products.length ? openCreate() : toastr.error('Crea un producto primero')"
            :disabled="products.length === 0"
            :class="products.length ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-300 cursor-not-allowed'"
            class="flex items-center gap-1 text-white px-4 py-2 rounded-lg text-sm transition">
            <i data-feather="plus" class="w-4 h-4"></i>
            Nueva
        </button>
    </div>

    <!-- ══ TABLA desktop ══ -->
    <div class="hidden sm:block bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
                <tr>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-left">Producto</th>
                    <th class="p-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($variants as $v)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="p-3 font-medium">{{ $v->name }}</td>
                    <td class="p-3 text-gray-500">{{ $v->product->name }}</td>
                    <td class="p-3 flex justify-end gap-3">
                        <button @click="openEdit({{ $v }})"
                                class="text-blue-600 hover:text-blue-800 transition">
                            <i data-feather="edit" class="w-4 h-4"></i>
                        </button>
                        <button @click="deleteItem({{ $v->id }})"
                                class="text-red-500 hover:text-red-700 transition">
                            <i data-feather="trash-2" class="w-4 h-4"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="p-8 text-center text-gray-400 text-sm">
                        <p>Sin variantes registradas</p>
                        <p class="text-xs mt-1">Haz clic en "Nueva" para agregar una.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ══ CARDS mobile ══ -->
    <div class="sm:hidden space-y-2">
        @forelse($variants as $v)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 px-4 py-3
                    flex items-center justify-between">
            <div>
                <p class="font-semibold text-gray-800">{{ $v->name }}</p>
                <span class="inline-block mt-0.5 text-xs bg-gray-100 text-gray-500
                             px-2 py-0.5 rounded-full">
                    {{ $v->product->name }}
                </span>
            </div>
            <div class="flex gap-4">
                <button @click="openEdit({{ $v }})"
                        class="text-blue-500 hover:text-blue-700 transition p-1">
                    <i data-feather="edit" class="w-5 h-5"></i>
                </button>
                <button @click="deleteItem({{ $v->id }})"
                        class="text-red-400 hover:text-red-600 transition p-1">
                    <i data-feather="trash-2" class="w-5 h-5"></i>
                </button>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 px-4 py-8 text-center text-gray-400 text-sm">
            <p>Sin variantes registradas</p>
            <p class="text-xs mt-1">Haz clic en &quot;Nueva&quot; para agregar una.</p>
        </div>
        @endforelse
    </div>

    <!-- ══ MODAL ══ -->
    <div x-show="modal" x-transition
         x-init="$watch('modal', val => { if(val) $nextTick(() => feather.replace()) })"
         class="fixed inset-0 bg-black bg-opacity-50 flex items-end sm:items-center justify-center z-50 p-4">

        <div class="bg-white w-full sm:w-96 p-6 rounded-t-2xl sm:rounded-xl">

            <h2 class="text-lg font-bold mb-4"
                x-text="editMode ? 'Editar Variante' : 'Nueva Variante'"></h2>

            <label class="block text-xs text-gray-500 mb-1">Nombre</label>
            <input x-model="form.name" placeholder="Nombre de la variante"
                   :class="form.name.length > 0 && form.name.trim().length < 3
                       ? 'border-red-400' : 'border-gray-300'"
                   class="w-full border p-2.5 rounded-lg mb-1 text-sm">
            <p x-show="form.name.length > 0 && form.name.trim().length < 3"
               class="text-red-500 text-xs mb-2">Mínimo 3 caracteres</p>

            <label class="block text-xs text-gray-500 mb-1 mt-2">Producto</label>
            <select x-model="form.product_id"
                    :class="!form.product_id ? 'border-red-400' : 'border-gray-300'"
                    class="w-full border p-2.5 rounded-lg text-sm">
                <option value="">— Seleccionar producto —</option>
                @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>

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
function variantCrud() {
    return {
        modal: false,
        editMode: false,
        currentId: null,
        products: @json($products),
        form: { name: '', product_id: '' },

        get isValid() {
            return this.form.name.trim().length >= 3 && this.form.product_id !== '';
        },

        openCreate() {
            this.modal = true;
            this.editMode = false;
            this.form = { name: '', product_id: '' };
        },

        openEdit(variant) {
            this.modal = true;
            this.editMode = true;
            this.currentId = variant.id;
            this.form = { name: variant.name, product_id: variant.product_id };
        },

        async save() {
            const url    = this.editMode ? `/variants/${this.currentId}` : `/variants`;
            const method = this.editMode ? 'PUT' : 'POST';
            const res = await fetch(url, {
                method,
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify(this.form)
            });
            const data = await res.json();
            if (!res.ok) { toastr.error(data.message || 'Error al guardar'); return; }
            toastr.success(this.editMode ? 'Variante actualizada' : 'Variante creada');
            setTimeout(() => location.reload(), 800);
        },

        async deleteItem(id) {
            if (!confirm('¿Eliminar esta variante?')) return;
            const res  = await fetch(`/variants/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            const data = await res.json();
            if (!res.ok) { toastr.error(data.message); return; }
            toastr.success(data.message || 'Variante eliminada');
            setTimeout(() => location.reload(), 800);
        }
    }
}
</script>

@endsection