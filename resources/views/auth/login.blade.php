<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodTracker – Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

<div class="bg-white rounded-2xl shadow-md w-full max-w-sm p-8">

    <!-- Logo / título -->
    <div class="text-center mb-6">
        <p class="text-3xl mb-2">🍽</p>
        <h1 class="text-xl font-bold text-gray-800">FoodTracker</h1>
        <p class="text-xs text-gray-400 mt-1">Control de ventas</p>
    </div>

    <!-- Error -->
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-600 text-sm
                    rounded-lg px-4 py-2.5 mb-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Formulario -->
    <form method="POST" action="/login" class="space-y-4"
          x-data="{ loading: false }" @submit="loading = true">
        @csrf

        <div>
            <label class="block text-xs text-gray-500 mb-1">Correo electrónico</label>
            <input type="email" name="email" placeholder="correo@ejemplo.com"
                   autocomplete="email" inputmode="email"
                   class="w-full border border-gray-300 rounded-lg p-3 text-sm
                          focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
        </div>

        <div>
            <label class="block text-xs text-gray-500 mb-1">Contraseña</label>
            <input type="password" name="password" placeholder="••••••"
                   autocomplete="current-password"
                   class="w-full border border-gray-300 rounded-lg p-3 text-sm
                          focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
        </div>

        <button :disabled="loading"
                :class="loading ? 'bg-blue-400 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700'"
                class="w-full text-white font-medium py-3 rounded-xl text-sm transition mt-2">
            <span x-show="!loading">Iniciar Sesión</span>
            <span x-show="loading">Ingresando...</span>
        </button>
    </form>

</div>

</body>
</html>