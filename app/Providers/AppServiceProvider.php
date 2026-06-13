<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        // Estilos Tailwind para paginación (mobile-friendly)
        // Si los links no se ven bien, ejecutar: php artisan vendor:publish --tag=laravel-pagination
        Paginator::useTailwind();
    }
}