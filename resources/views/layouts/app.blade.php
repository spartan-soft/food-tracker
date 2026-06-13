<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodTracker</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <!-- Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <style>
        /* ── Scrollbar oculta en sidebar ── */
        .sidebar-nav::-webkit-scrollbar { display: none; }
        .sidebar-nav { -ms-overflow-style: none; scrollbar-width: none; }

        /* ── Safe area para iPhones con notch ── */
        .safe-bottom { padding-bottom: env(safe-area-inset-bottom, 0px); }

        /* ── Transición suave del overlay ── */
        .overlay { transition: opacity 0.25s ease; }
    </style>
</head>

<body class="bg-gray-100"
      x-data="{
          sidebarOpen: false,
          isMobile() { return window.innerWidth < 1024; },
          init() {
              if (!this.isMobile()) { this.sidebarOpen = true; }
              window.addEventListener('resize', () => {
                  if (!this.isMobile()) {
                      this.sidebarOpen = true;
                  } else {
                      this.sidebarOpen = false;
                  }
              });
          }
      }"
      x-init="feather.replace()"
      @keydown.escape="if(isMobile()) sidebarOpen = false">

<!-- ════════════════════════════════════════════
     OVERLAY (solo mobile, al abrir sidebar)
═════════════════════════════════════════════ -->
<div x-show="sidebarOpen && isMobile()"
     x-transition:enter="overlay"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="overlay"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="sidebarOpen = false"
     class="fixed inset-0 bg-black bg-opacity-50 z-20 lg:hidden">
</div>

<!-- ════════════════════════════════════════════
     LAYOUT WRAPPER
═════════════════════════════════════════════ -->
<div class="flex h-screen overflow-hidden">

    <!-- ══════════════════════════════════════
         SIDEBAR
    ═══════════════════════════════════════ -->
    <aside :class="[
               sidebarOpen ? 'translate-x-0' : '-translate-x-full',
               'fixed lg:relative lg:translate-x-0',
               'w-64 h-full z-30',
               'bg-gray-900 text-white flex flex-col',
               'transition-transform duration-300 ease-in-out'
           ]">

        <!-- Logo + cierre mobile -->
        <div class="flex items-center justify-between p-4 border-b border-gray-700">
            <span class="text-lg font-bold tracking-tight">🍽 FoodTracker</span>

            <!-- Botón cerrar (solo mobile) -->
            <button @click="sidebarOpen = false"
                    class="lg:hidden text-gray-400 hover:text-white p-1 rounded">
                <i data-feather="x" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- NAV -->
        <nav class="sidebar-nav flex-1 overflow-y-auto p-3 space-y-1">

            @auth

                {{-- 🔐 ADMIN --}}
                @if(auth()->user()->isAdmin())

                    <p class="text-xs text-gray-500 uppercase tracking-widest px-3 pt-2 pb-1">Admin</p>

                    <a href="{{ route('dashboard.index') }}"
                       @click="if(isMobile()) sidebarOpen = false"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                              hover:bg-gray-700 transition
                              {{ request()->routeIs('dashboard.index') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                        <i data-feather="bar-chart-2" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('dashboard.days') }}"
                       @click="if(isMobile()) sidebarOpen = false"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                              hover:bg-gray-700 transition
                              {{ request()->routeIs('dashboard.days') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                        <i data-feather="trending-up" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Ventas por Días</span>
                    </a>

                    <a href="{{ route('cash.index') }}"
                       @click="if(isMobile()) sidebarOpen = false"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                              hover:bg-gray-700 transition
                              {{ request()->routeIs('cash.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                        <i data-feather="dollar-sign" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Caja</span>
                    </a>

                    <a href="{{ route('products.index') }}"
                       @click="if(isMobile()) sidebarOpen = false"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                              hover:bg-gray-700 transition
                              {{ request()->routeIs('products.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                        <i data-feather="box" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Productos</span>
                    </a>

                    <a href="{{ route('variants.index') }}"
                       @click="if(isMobile()) sidebarOpen = false"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                              hover:bg-gray-700 transition
                              {{ request()->routeIs('variants.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                        <i data-feather="layers" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Variantes</span>
                    </a>

                    <div class="border-t border-gray-700 my-2"></div>
                @endif

                {{-- 👥 ADMIN + CAJERO --}}
                <p class="text-xs text-gray-500 uppercase tracking-widest px-3 pt-1 pb-1">Operaciones</p>

                <a href="{{ route('daily.index') }}"
                   @click="if(isMobile()) sidebarOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                          hover:bg-gray-700 transition
                          {{ request()->routeIs('daily.index') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                    <i data-feather="clipboard" class="w-4 h-4 flex-shrink-0"></i>
                    <span>Registros Diarios</span>
                </a>

                <a href="{{ route('daily.history') }}"
                   @click="if(isMobile()) sidebarOpen = false"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                          hover:bg-gray-700 transition
                          {{ request()->routeIs('daily.history') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                    <i data-feather="clock" class="w-4 h-4 flex-shrink-0"></i>
                    <span>Historial</span>
                </a>

                @if(auth()->user()->isAdmin())
                    <div class="border-t border-gray-700 my-2"></div>
                    <p class="text-xs text-gray-500 uppercase tracking-widest px-3 pt-1 pb-1">Reportes</p>

                    <a href="{{ route('report.create') }}"
                       @click="if(isMobile()) sidebarOpen = false"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                              hover:bg-gray-700 transition
                              {{ request()->routeIs('report*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                        <i data-feather="file-text" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Reporte PDF</span>
                    </a>

                    <a href="{{ route('users.index') }}"
                       @click="if(isMobile()) sidebarOpen = false"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium
                              hover:bg-gray-700 transition
                              {{ request()->routeIs('users.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                        <i data-feather="users" class="w-4 h-4 flex-shrink-0"></i>
                        <span>Usuarios</span>
                    </a>
                @endif

            @endauth
        </nav>

        <!-- Footer sidebar -->
        <div class="p-4 border-t border-gray-700 text-xs text-gray-500">
            FoodTracker v1.0
        </div>
    </aside>


    <!-- ══════════════════════════════════════
         MAIN COLUMN
    ═══════════════════════════════════════ -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <!-- TOPBAR -->
        <header class="bg-white shadow-sm px-4 py-3 flex items-center justify-between flex-shrink-0 z-10">

            <!-- Izquierda: hamburguesa + título -->
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = !sidebarOpen"
                        class="text-gray-600 hover:text-gray-900 p-1 rounded-lg hover:bg-gray-100 transition">
                    <i data-feather="menu" class="w-5 h-5"></i>
                </button>

                <h1 class="font-semibold text-base text-gray-800 truncate"
                    title="@yield('title', 'Dashboard')">
                    @yield('title', 'Dashboard')
                </h1>
            </div>

            <!-- Derecha: fecha + usuario -->
            <div class="flex items-center gap-2 sm:gap-4">

                <!-- Fecha (oculta en pantallas muy pequeñas) -->
                <span class="hidden sm:block text-xs text-gray-400">
                    {{ now()->format('d/m/Y') }}
                </span>

                <!-- Avatar + info -->
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center flex-shrink-0">
                        <i data-feather="user" class="w-4 h-4 text-gray-600"></i>
                    </div>

                    <!-- Nombre + rol (oculto en móvil pequeño) -->
                    <div class="hidden sm:block text-right leading-tight">
                        <p class="text-xs font-semibold text-gray-700">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-gray-400 capitalize">
                            {{ auth()->user()->role }}
                        </p>
                    </div>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button title="Cerrar sesión"
                                class="text-red-500 hover:text-red-700 transition p-1 rounded">
                            <i data-feather="log-out" class="w-4 h-4"></i>
                        </button>
                    </form>
                </div>
            </div>

        </header>

        <!-- CONTENT -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6">
            @yield('content')
        </main>

        <!-- ══════════════════════════════
             BOTTOM NAV (solo mobile, solo cashier)
             Visible bajo lg para cajeros que solo
             necesitan Registros + Historial
        ═══════════════════════════════ -->
        @auth
            @if(!auth()->user()->isAdmin())
            <nav class="lg:hidden bg-white border-t border-gray-200 safe-bottom flex-shrink-0">
                <div class="flex">
                    <a href="{{ route('daily.index') }}"
                       class="flex-1 flex flex-col items-center py-3 text-xs gap-1 relative
                              {{ request()->routeIs('daily.index') ? 'text-blue-600' : 'text-gray-500' }}">
                        @if(request()->routeIs('daily.index'))
                            <span class="absolute top-0 left-1/4 right-1/4 h-0.5 bg-blue-600 rounded-b"></span>
                        @endif
                        <i data-feather="clipboard" class="w-5 h-5"></i>
                        <span>Registros</span>
                    </a>
                    <a href="{{ route('daily.history') }}"
                       class="flex-1 flex flex-col items-center py-3 text-xs gap-1 relative
                              {{ request()->routeIs('daily.history') ? 'text-blue-600' : 'text-gray-500' }}">
                        @if(request()->routeIs('daily.history'))
                            <span class="absolute top-0 left-1/4 right-1/4 h-0.5 bg-blue-600 rounded-b"></span>
                        @endif
                        <i data-feather="clock" class="w-5 h-5"></i>
                        <span>Historial</span>
                    </a>
                </div>
            </nav>
            @endif
        @endauth

    </div><!-- /main column -->
</div><!-- /layout wrapper -->


<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Toastr -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: "2500"
    };
});
</script>

</body>
</html>