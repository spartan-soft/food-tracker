@extends('layouts.app')

@section('title','Usuarios')

@section('content')

<div x-data="userCrud()" class="max-w-4xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold text-gray-800">Usuarios</h1>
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
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Rol</th>
                    <th class="p-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="p-3 font-medium">{{ $u->name }}</td>
                    <td class="p-3 text-gray-500">{{ $u->email }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $u->role === 'admin'
                                ? 'bg-green-100 text-green-700'
                                : 'bg-blue-100 text-blue-700' }}">
                            {{ $u->role }}
                        </span>
                    </td>
                    <td class="p-3 flex justify-end gap-3">
                        <button @click='openPassword(@json($u))'
                                title="Cambiar contraseña"
                                class="text-yellow-500 hover:text-yellow-600 transition">
                            <i data-feather="lock" class="w-4 h-4"></i>
                        </button>
                        <button
                            {{ $u->id === auth()->id() ? 'disabled' : '' }}
                            @click="remove({{ $u->id }})"
                            class="transition
                                {{ $u->id === auth()->id()
                                    ? 'text-gray-300 cursor-not-allowed'
                                    : 'text-red-500 hover:text-red-700' }}">
                            <i data-feather="trash-2" class="w-4 h-4"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- ══ CARDS mobile ══ -->
    <div class="sm:hidden space-y-2">
        @foreach($users as $u)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 px-4 py-3">
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-semibold text-gray-800">{{ $u->name }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $u->email }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs px-2 py-1 rounded-full
                        {{ $u->role === 'admin'
                            ? 'bg-green-100 text-green-700'
                            : 'bg-blue-100 text-blue-700' }}">
                        {{ $u->role }}
                    </span>
                    <button @click='openPassword(@json($u))'
                            class="text-yellow-500 hover:text-yellow-600 transition p-1">
                        <i data-feather="lock" class="w-5 h-5"></i>
                    </button>
                    @if($u->id !== auth()->id())
                    <button @click="remove({{ $u->id }})"
                            class="text-red-400 hover:text-red-600 transition p-1">
                        <i data-feather="trash-2" class="w-5 h-5"></i>
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- ══ MODAL: Cambiar contraseña ══ -->
    <div x-show="showPassword" x-transition
         class="fixed inset-0 bg-black bg-opacity-50 flex items-end sm:items-center justify-center z-50 p-4">
        <div class="bg-white w-full sm:w-80 p-6 rounded-t-2xl sm:rounded-xl">

            <h2 class="text-lg font-bold mb-4">Cambiar contraseña</h2>

            <label class="block text-xs text-gray-500 mb-1">Nueva contraseña</label>
            <input type="password" x-model="form.password" placeholder="••••••"
                   class="w-full border border-gray-300 p-2.5 rounded-lg mb-3 text-sm">

            <label class="block text-xs text-gray-500 mb-1">Confirmar contraseña</label>
            <input type="password" x-model="form.password_confirmation" placeholder="••••••"
                   class="w-full border border-gray-300 p-2.5 rounded-lg mb-4 text-sm">

            <div class="flex gap-2">
                <button @click="showPassword = false"
                        class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg text-sm">
                    Cancelar
                </button>
                <button @click="savePassword()"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white
                               px-4 py-2.5 rounded-lg text-sm transition">
                    Guardar
                </button>
            </div>

        </div>
    </div>

    <!-- ══ MODAL: Nuevo usuario ══ -->
    <div x-show="showCreate" x-transition
         class="fixed inset-0 bg-black bg-opacity-50 flex items-end sm:items-center justify-center z-50 p-4">
        <div class="bg-white w-full sm:w-96 p-6 rounded-t-2xl sm:rounded-xl">

            <h2 class="text-lg font-bold mb-4">Nuevo Usuario</h2>

            <label class="block text-xs text-gray-500 mb-1">Nombre</label>
            <input x-model="form.name" placeholder="Nombre completo"
                   class="w-full border border-gray-300 p-2.5 rounded-lg mb-3 text-sm">

            <label class="block text-xs text-gray-500 mb-1">Email</label>
            <input x-model="form.email" type="email" placeholder="correo@ejemplo.com"
                   :class="form.email && !/^[^@]+@[^@]+\.[^@]+$/.test(form.email) ? 'border-red-400' : 'border-gray-300'"
                   class="w-full border p-2.5 rounded-lg mb-1 text-sm">
            <p x-show="form.email && !/^[^@]+@[^@]+\.[^@]+$/.test(form.email)"
               class="text-red-500 text-xs mb-2">Email inválido</p>

            <label class="block text-xs text-gray-500 mb-1">Contraseña</label>
            <input x-model="form.password" type="password" placeholder="••••••"
                   class="w-full border border-gray-300 p-2.5 rounded-lg mb-3 text-sm">

            <label class="block text-xs text-gray-500 mb-1">Confirmar contraseña</label>
            <input x-model="form.password_confirmation" type="password" placeholder="••••••"
                   class="w-full border border-gray-300 p-2.5 rounded-lg mb-3 text-sm">

            <label class="block text-xs text-gray-500 mb-1">Rol</label>
            <select x-model="form.role"
                    class="w-full border border-gray-300 p-2.5 rounded-lg mb-4 text-sm">
                <option value="cashier">Cajera</option>
                <option value="admin">Admin</option>
            </select>

            <div class="flex gap-2">
                <button @click="showCreate = false"
                        class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg text-sm">
                    Cancelar
                </button>
                <button @click="saveUser()"
                        class="flex-1 bg-green-600 hover:bg-green-700 text-white
                               px-4 py-2.5 rounded-lg text-sm transition">
                    Crear
                </button>
            </div>

        </div>
    </div>

</div>

<script>
function userCrud() {
    return {
        form: {},
        showPassword: false,
        showCreate: false,

        async remove(id) {
            if (!confirm('¿Eliminar este usuario?')) return;
            const res = await fetch(`/users/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (!res.ok) { toastr.error(data.message || 'Error al eliminar'); return; }
            toastr.success('Usuario eliminado');
            setTimeout(() => location.reload(), 800);
        },

        openCreate() {
            this.form = { name: '', email: '', password: '', password_confirmation: '', role: 'cashier' };
            this.showCreate = true;
        },

        openPassword(user) {
            this.form = { id: user.id, password: '', password_confirmation: '' };
            this.showPassword = true;
        },

        async savePassword() {
            if (!this.form.password || this.form.password.length < 8) {
                toastr.error('Contraseña muy corta');
                return;
            }
            const res  = await fetch(`/users/${this.form.id}/password`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(this.form)
            });
            const data = await res.json();
            if (!res.ok) { toastr.error(data.message || 'Error'); return; }
            toastr.success('Contraseña actualizada');
            this.showPassword = false;
        },

        async saveUser() {
            if (!this.form.name || this.form.name.length < 3) {
                toastr.error('Nombre muy corto');
                return;
            }
            if (!this.form.email || !/^[^@]+@[^@]+\.[^@]+$/.test(this.form.email)) {
                toastr.error('Email inválido');
                return;
            }
            const res  = await fetch('/users', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(this.form)
            });
            const data = await res.json();
            if (!res.ok) { toastr.error(data.message || 'Error al crear usuario'); return; }
            toastr.success('Usuario creado');
            location.reload();
        },
    }
}
</script>

@endsection